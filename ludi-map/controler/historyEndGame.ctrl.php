<?php
include_once('framework/view.fw.php');
include_once('model/game.class.php');
include_once('model/monument.class.php');
require_once('./model/token.class.php');
include_once('model/player.class.php');
include_once('./model/user.class.php');
include_once('model/gamemodeName.enum.php');

// Initialisation de la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * 
 * Permet de retourner le lien de l'image wikipédia d'un monument
 * @param mixed $monument
 * @return mixed
 */
function getMonumentImage($monument) {
    // Récupérer le lien de Wikipédia pour le monument
    $linkWikipedia = $monument->getLinkWikipedia();

    // Extraire le titre de l'article Wikipédia à partir de l'URL
    $articleTitle = basename(parse_url($linkWikipedia, PHP_URL_PATH));

    // URL de l'API Wikipédia pour récupérer les données de l'article
    $apiUrl = "https://fr.wikipedia.org/w/api.php?action=query&titles=" . urlencode($articleTitle) . "&prop=pageimages&format=json&piprop=original";

    // Appel à l'API pour obtenir les données
    $response = file_get_contents($apiUrl);

    // Vérifier si la réponse est valide
    if ($response !== false) {
        // Décoder la réponse JSON
        $data = json_decode($response, true);

        // Vérifier si l'image est présente dans la réponse
        if (isset($data['query']['pages']) && !empty($data['query']['pages'])) {
            // Récupérer l'ID de la page (la première page dans le tableau 'pages')
            $pageId = key($data['query']['pages']);
            
            // Vérifier si une image est disponible pour l'article
            if (isset($data['query']['pages'][$pageId]['original']['source'])) {
                return $data['query']['pages'][$pageId]['original']['source'];
            }
        }
    }
    
    // Retourner null si l'image n'a pas été trouvée
    return null;
}

/**
 * 
 * Permet d'extraire la description en assignant valeur de section associé à sa valeur
 * @param mixed $description la description
 * @return array une array qui contient clé : value
 */
function extractDescriptions($description) {
    // Expression régulière pour supprimer uniquement [numéro] où numéro est un chiffre
    $description = preg_replace('/\[\d+\]/', '', $description);
    
    // Expression régulière pour supprimer uniquement [note numéro] où numéro est un chiffre
    $description = preg_replace('/\[\s*note\s+\d+\s*\]/', '', $description);

    // Expression régulière pour capturer les clés et valeurs attendues
    $pattern = "/'([^']+)'\\s*:\\s*\\[\\s*(.*?)\\s*\\]/s";

    // Initialisation des variables
    $descriptionsArray = [];
    $currentKey = null;
    $currentArray = [];

    // Utilisation de preg_match_all pour extraire les correspondances
    if (preg_match_all($pattern, $description, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $key = $match[1];
            $value = trim($match[2]);

            // Ignorer la clé "coordinates"
            if ($key === 'coordinates') {
                continue;
            }

            // Remplacer "default" par "Introduction"
            if ($key === 'default') {
                $key = 'Introduction';
            }

            // Ajouter au tableau si la clé change
            if ($currentKey !== $key) {
                if ($currentKey !== null) {
                    $descriptionsArray[] = $currentArray;
                }

                $currentKey = $key;
                $currentArray = [$key => $value];
            } else {
                // Ajouter une nouvelle valeur à la clé existante
                $currentArray[$key] = $value;
            }
        }

        // Ajouter la dernière section après la boucle
        if (!empty($currentArray)) {
            $descriptionsArray[] = $currentArray;
        }
    } else {
        // Si aucune correspondance n'est trouvée, afficher un avertissement
        trigger_error("Aucune correspondance trouvée dans la description.", E_USER_WARNING);
    }

    return $descriptionsArray;
}


/**
 * Permet de conserver un pourcentage du texte en fonction du pourcentage de découverte de l'utilisater
 * @param mixed $descriptionsArray
 * @param mixed $pourcentageDecouverte
 * @return mixed
 */
function reduceTextRandomly($descriptionsArray, $pourcentageDecouverte) {
    // Si le pourcentage de découverte est supérieur à 95%, on conserve tout le texte
    if ($pourcentageDecouverte > 95) {
        return $descriptionsArray;
    }

    foreach ($descriptionsArray as &$description) {
        foreach ($description as $key => &$value) {
            // Diviser la description en mots
            $mots = explode(' ', $value);
            
            // Calcul du nombre de mots à conserver
            $totalMots = count($mots);
            $nbMotsGarder = floor($totalMots * ($pourcentageDecouverte / 100));

            $newText = [];
            $motsGarder = 0;
            $index = 0;

            // Parcourir chaque mot et supprimer les mots après avoir atteint le nombre de mots à conserver
            while ($index < $totalMots) {
                if ($motsGarder < $nbMotsGarder) {
                    // Ajouter le mot courant au texte final
                    $newText[] = $mots[$index];
                    $motsGarder++;
                } else {
                    // Ajouter "..." quand on dépasse le nombre de mots à conserver
                    $newText[] = '...';
                }
                $index++;
            }

            // Recomposer le texte à partir des mots conservés et des "..."
            $value = implode(' ', $newText);
        }
    }

    return $descriptionsArray;
}

// Vérifier si les données existent dans la session
if (isset($_SESSION['monumentId']) && isset($_SESSION['score']) && isset($_SESSION['distance'])) {
    // Récupérer les données depuis la session
    $monumentId = $_SESSION['monumentId'];
    $score = $_SESSION['score'];
    $distance = $_SESSION['distance'];

    // Calculer le pourcentage de découverte du monument
    $pourcentageDecouverte = ($score*100) / 5000;
    $blurMax = 10; // Flou maximal en pixels

    // Calcul du flou
    if ($pourcentageDecouverte > 80) {
        $blurValue = 0; // Pas de flou au-delà de 80%
    } else {
        $blurValue = $blurMax * (100 - $pourcentageDecouverte) / 100;
    }

    // Recréer l'objet Monument en utilisant son ID
    $monument = new Monument($monumentId);
    $nomMonument = $monument->getName();
    $description = $monument->getDescription();

    $descriptionsArray = extractDescriptions($description);
    $descriptionsArray = reduceTextRandomly($descriptionsArray, $pourcentageDecouverte);

    $img = getMonumentImage($monument);
    $wikipediaLink = $monument->getlinkWikipedia();
    
    if(isset($_SESSION['difficultyName'])) {
        $difficultyName = $_SESSION['difficultyName'];
    }
    if(isset($_SESSION['tempsPourTrouverMonumenet'])) {
        $temps = $_SESSION['tempsPourTrouverMonumenet'];
    }
    if(isset($_SESSION['departementName'])) {
        $departementName = $_SESSION['departementName'];
    }
    $gamemodeName = GamemodeName::story->value;

    $idGame = 0;
    // Ajouter dans le found la partie courante
    if(isset($_SESSION['found'])) {
        foreach($_SESSION['found'] as $data) {
            $idGame = $data['idGame'] > $idGame 
                ? $data['idGame'] 
                : $idGame;
        }
    }
    $_SESSION['found'][] = ['idMonument' => $monumentId, 'precision' => $distance, 'temps' => $temps, 'score' => $score, 'idGame' => $idGame];
    if(isset($_SESSION['totalScore'])) {
        $_SESSION['totalScore'] += $score;
    }
    else {
        $_SESSION['totalScore'] = $score;
    }
    
    $_SESSION['level'] = User::calculateLevel($_SESSION['totalScore']);
    $_SESSION['settings']['difficuty'] = $difficultyName;
    $_SESSION['settings']['departement'] = $departementName;

    $foundArray = [['idMonument' => $monumentId, 'precision' => $distance, 'temps' => $temps, 'score' => $score, 'idGame' => $idGame]];
    // Enregistré dans l'utilisateur si il existe
    // vérification du token de connexion
    if(isset($_SESSION['token'])) {// token présent dans la session   
        if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
            $userId = Token::getUserIdFromToken($_SESSION['token']);
            if (!is_null($userId)){
                Token::updateToken($userId, $_SESSION['token']);
                $player = Player::constructFromUserId( $userId, $_SESSION['token']);
                $gamemodePlayer = $player->getGameMode();
                // Enregistrer les informations de la partie courante
                $gamemodePlayer->setGamemode("histoire");
                $gamemodePlayer->setDifficulty("histoire", $difficultyName, $gamemodePlayer->getDifficulty()->getTimer(), $gamemodePlayer->getDifficulty()->getDetails(), $gamemodePlayer->getDifficulty()->getNbPoints(), $departementName);
                $player->addScore($score);
                Game::saveEndgame($userId, $foundArray);
                $player->saveToDB();
            }
        }
        // Dans le cas ou le token à expiré
        else{
            $view = new View();
            Token::deleteTokenFromDB($_SESSION['token']);
            unset($_SESSION['token']);
    
            $view->display('login');
            exit(0);
        }
    }
} else {
    // Si les données ne sont pas disponibles, définir des valeurs par défaut
    $nomMonument = "Erreur";
    $description = "Erreur"; 
    $descriptionsArray = null; 
    $score = 0;
    $distance = 0;
    $pourcentageDecouverte = 0;
}



// Créer la vue et assigner les valeurs
$view = new View();
$view->assign('nomMonument', $nomMonument);
$view->assign('descriptionsArray', $descriptionsArray);
$view->assign('img', $img);
$view->assign('wikipediaLink', $wikipediaLink);
$view->assign('blurValue', $blurValue);
$view->assign('pourcentageDecouverte', $pourcentageDecouverte);
$view->assign('difficultyName', $difficultyName);
$view->assign('departementName', $departementName);
$view->display('historyEndGame');
?>
