<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Inclusion des fichiers nécessaires
require_once('./model/token.class.php');
include_once('framework/view.fw.php');
include_once('model/game.class.php');
include_once('model/monument.class.php');
include_once('model/gamemode.class.php');
include_once('model/gamemodeName.enum.php');
include_once('model/difficultyName.enum.php');
include_once('model/difficulty.enum.php');
include_once('./model/departementName.enum.php');
include_once('./model/geometryHelper.class.php'); 
include_once('./model/departementPolygons.class.php'); 


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données JSON envoyées
    $data = json_decode(file_get_contents('php://input'), true);

    // Vérifier si la requête vient du JS ou du contrôleur précédent
    if (isset($data['isJs']) && $data['isJs'] == true) {
        // Vérifier si la requête POST vient de la fin de partie ou pour enregistrer la manche
        if (isset($data['isFound']) && isset($data['distance']) && isset($data['score']) && isset($data['remainingTime'])) {

            // Initialiser le tableau dans la session si ce n'est pas déjà fait
            if (!isset($_SESSION['gameData'])) {
                $_SESSION['gameData'] = [];
            }

            // Ajouter les données du tour actuel dans le tableau de session
            $currentData = [
                'isFound' => $data['isFound'],
                'distance' => $data['distance'],
                'score' => $data['score'],
                'remainingTime' => $data['remainingTime'],
                'totalTime' => $data['totalTime'],
            ];

            $_SESSION['gameData'][] = $currentData;

            echo json_encode('OK');
            exit; 
        } else {
            echo json_encode(['error' => 'Une erreur est survenue...']);
            exit;
        }
    } else {
        // Cas où le POST a été envoyé par le contrôleur précédent
        // Récupérer les paramètres de difficulté
        $nomDifficulte = $_POST['difficulty'] ?? DifficultyName::easy->value;
        $nbLieux = $_POST['nbLieux'] ?? DifficultyPoint::easy->value;
        $temps = $_POST['temps'] ?? DifficultyTimer::easy->value;
        $tailleCarteATrouver = $_POST['size'] ?? DifficultyDetail::easy->value;
        $departementNameSelected = $_POST['location'] ?? DepartementName::auvergneRhoneAlpes->value; // Numéro de département par défaut

        $departementNumeroSelected = Monument::getDepartementCode($departementNameSelected);

        $gamemodeName = GamemodeName::challenge->value;

        // Création du mode de jeu
        $gamemode = new Gamemode($gamemodeName, $nomDifficulte);

        // Set la difficulté et les paramètres personnalisés dans le cas où on est en custom game sinon inutile car mis par défaut
        if ($nomDifficulte == DifficultyName::custom->value) {
            $gamemode->setDifficulty($gamemodeName, $nomDifficulte, $temps, $tailleCarteATrouver, $nbLieux, 'departement');
        }

        $_SESSION['gamemodeName'] = $gamemodeName;
        $_SESSION['difficultyName'] = $nomDifficulte;
        $_SESSION['nbPoints'] = $nbLieux;
        $_SESSION['temps'] = $temps;
        $_SESSION['details'] = $tailleCarteATrouver;
        $_SESSION['departementNumero'] = $departementNumeroSelected;
        $_SESSION['departementName'] = $departementNameSelected;

        // Initialisation des monuments si non existants dans la session
        if (!isset($_SESSION['monuments']) && isset($_SESSION['nbPoints'])) {
            $game = new Game();
            if ($departementNumeroSelected === 0) {
                // Cas où le département est 0 : sélection des x monuments définis par nbPoints
                $game->selectMonuments((int)$_SESSION['nbPoints']);
                $monumentIdArray = $game->getMonuments();
            } else {
                // Cas où un département spécifique est sélectionné
                $game->selectAllMonuments(); // Charger tous les monuments
                $allMonumentIds = $game->getMonuments();

                if (is_array($allMonumentIds) && !empty($allMonumentIds)) {
                    // Charger les coordonnées des monuments
                    $monumentsCoordinates = Monument::getMonumentsCoordinates($allMonumentIds);

                    // Charger les coordonnées du polygone du département
                    $polygonCoordinates = DepartementPolygons::getPolygonForDepartement($departementNumeroSelected);

                    // Filtrer les monuments à l'intérieur du polygone
                    $filteredMonuments = GeometryHelper::filterMonumentsInPolygon($monumentsCoordinates, $polygonCoordinates);

                    // Ajuster le nombre de points à récupérer si nbPoints est plus grand que le nombre de monuments disponibles
                    $nbLieux = min($_SESSION['nbPoints'], count($filteredMonuments));
                    $_SESSION['nbPoints'] = $nbLieux;

                    // Sélectionner nbPoints monuments aléatoires
                    $selectedMonuments = array_rand($filteredMonuments, $nbLieux);
                    $monumentIdArray = array_map(function ($key) use ($filteredMonuments) {
                        return $filteredMonuments[$key]['id'];
                    }, (array)$selectedMonuments);
                }
            }

            // Charger les monuments sélectionnés
            $monuments = [];
            foreach ($monumentIdArray as $monumentId) {
                $monument = new Monument($monumentId);
                $monument->setMonumentById();
                $monuments[] = [
                    'latitude' => $monument->getLatitude(),
                    'longitude' => $monument->getLongitude(),
                    'id' => $monumentId
                ];
            }

            // Stocker les monuments dans la session
            $_SESSION['monuments'] = $monuments;
        }
    }
}

// Initialisation ou incrémentation du tour actuel
if (isset($_SESSION['tourActuel'])) {
    $_SESSION['tourActuel'] += 1; 
} else {
    $_SESSION['tourActuel'] = 1; 
}

// Récupération des données pour la vue
$monuments = $_SESSION['monuments'];
$tourActuel = $_SESSION['tourActuel'];

// Récupération de tous les paramètres de jeu
$gamemodeName = $_SESSION['gamemodeName'];
$nomDifficulte = $_SESSION['difficultyName'];
$nbLieux = $_SESSION['nbPoints'];
$temps = $_SESSION['temps'];
$tailleCarteATrouver = $_SESSION['details'];
$departementNumeroSelected = $_SESSION['departementNumero'];

$tempsMax = DifficultyTimer::maxTimer->value;
$tempsMin = DifficultyTimer::minTimer->value;

// Affichage de la vue
$view = new View();
$view->assign('monuments', $monuments);
$view->assign('tourActuel', $tourActuel);
$view->assign('gamemodeName', $gamemodeName);
$view->assign('isChallenge', 1);
$view->assign('difficultyName', $nomDifficulte);
$view->assign('tailleCarteATrouver', $tailleCarteATrouver);
$view->assign('temps', $temps);
$view->assign('tempsMax', $tempsMax);
$view->assign('tempsMin', $tempsMin);
$view->assign('departementNumeroSelected', $departementNumeroSelected);
$view->display('game');
