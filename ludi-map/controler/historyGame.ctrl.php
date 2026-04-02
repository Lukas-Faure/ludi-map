<?php
// Inclusion du framework de gestion des vues, et des classes game et monument du modèle
include_once('framework/view.fw.php');
include_once('model/game.class.php');
include_once('model/monument.class.php');
include_once('model/gamemodeName.enum.php');
include_once('model/difficultyName.enum.php');
include_once('./model/geometryHelper.class.php'); 
include_once('./model/departementPolygons.class.php'); 


// Création d'une instance du jeu
 $game = new Game();

// Vérifier si une requête en mode POST a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données JSON envoyées
    $data = json_decode(file_get_contents('php://input'), true);

    // Vérifier si la requete viens du JS
    if(isset($data['isJs']) && $data['isJs']) {
        if (isset($data['distance']) && isset($data['monumentId'])) {
            // Récupération des valeurs intéréssantes
            $distance = $data['distance'];
            $monumentId =  $data['monumentId'];

            // Récupération du seul paramètre de difficulté
            if(isset($data['tempsPourTrouverMonumenet'])) {
                $tempsPourTrouverMonumenet = $data['tempsPourTrouverMonumenet'];
            }
    
            // Calculer le score basé sur la distance
            $score = $game->calculateScore($distance, -1);
    
            // Enregistrer les informations dans le tableau de sessions pour avoir accès en fin de partie
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['distance'] = $distance;
            $_SESSION['score'] = $score;
            $_SESSION['monumentId'] = $monumentId;
            $_SESSION['tempsPourTrouverMonumenet'] = $tempsPourTrouverMonumenet;

    
            // Retourner le score en JSON au JavaScript
            echo json_encode(['score' => $score]);
            exit; // Finir après avoir répondu à la requête AJAX pour ne pas rapeller la création de view
        } else {
            echo json_encode(['error' => 'Distance non fournie']);
            exit;
        }
    }
    else {
        // Cas où le POST a été envoyé par le précédent contrôleur (controler de settings)
    
        // Récupérer la difficulté du jeu et le gamemode
        $difficultyName = $_POST['difficulty'] ?? DifficultyName::easy->value;
        $gamemode = new Gamemode(GamemodeName::story->value, $difficultyName);
    
        // Récupération du paramètre de difficulté
        $tailleCarteATrouver = $gamemode->getDifficulty()->getDetails();
    
        // Récupérer la localisation choisie
        $departementNameSelected = $_POST['location'] ?? DepartementName::auvergneRhoneAlpes->value;
        $departementNumeroSelected = Monument::getDepartementCode($departementNameSelected);
    
        if ($departementNumeroSelected == 0) {
            // Si le département est 0 (auvergne rhone alpes) alors sélectionner un monument aléatoire
            $game->selectMonuments(1); // Sélection d'un seul monument
            $monument = $game->getMonument();
    

            if ($monument) {
                // Récupération des paramètres
                $latitude = $monument->getLatitude();
                $longitude = $monument->getLongitude();
                $monumentId = $monument->getId();
    
                // Préparer le JSON avec un seul monument
                $jsonFilteredMonuments = json_encode([
                    [
                        'id' => $monumentId,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                    ]
                ]);
            }
        } else {
            // Si un département spécifique est sélectionné, récupérer et filtrer les monuments
            $game->selectAllMonuments(); // Récupérer tous les monuments
            $monumentsIds = $game->getMonuments(); // On récupère la liste de tout les id
    
            if (is_array($monumentsIds) && !empty($monumentsIds)) {
                $monumentsCoordinates = Monument::getMonumentsCoordinates($monumentsIds);
    
                // Charger les coordonnées du polygone pour le département
                $polygonCoordinates = DepartementPolygons::getPolygonForDepartement($departementNumeroSelected);
                $filteredMonuments = GeometryHelper::filterMonumentsInPolygon($monumentsCoordinates, $polygonCoordinates);
    
                if (!empty($filteredMonuments)) {
                    // Sélectionner un monument aléatoire parmi les résultats filtrés qui sera dans le département cible
                    $randomMonument = $filteredMonuments[array_rand($filteredMonuments)];
    
                    $latitude = $randomMonument['latitude'];
                    $longitude = $randomMonument['longitude'];
                    $monumentId = $randomMonument['id'];
    
                    // Préparer le JSON avec les monuments filtrés
                    $jsonFilteredMonuments = json_encode($filteredMonuments);
                }
            }
        }
    
        // Enregistrer les informations en session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['gamemodeName'] = GamemodeName::story->value;
        $_SESSION['difficultyName'] = $difficultyName;
        $_SESSION['departementName'] = $departementNameSelected;
    }
}

// Construction de la vue
$view = new View();
$view->assign('latitude', $latitude);
$view->assign('longitude', $longitude);
$view->assign('monumentId', $monumentId);
$view->assign('tailleCarteATrouver', $tailleCarteATrouver);
$view->assign('isChallenge', 0);
$view->assign('departementNumeroSelected', $departementNumeroSelected);
$view->display('game');

