<?php
require_once('./model/token.class.php');
include_once('./model/player.class.php');
include_once('./model/user.class.php');
include_once('framework/view.fw.php');
include_once('model/game.class.php');
include_once('model/monument.class.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Supprimer certaines variables de session
if (isset($_SESSION['gameData']) && !empty($_SESSION['gameData'])) {
    $gameData = $_SESSION['gameData'];
    
    $scoreTotal = 0;
    $tempsTotal = 0;
    $tempsRestant = 0;
    $nbPointsCorrects = 0;
    $nbPointsTrouve = 0;
    $distance = 0;
    $scoreMoyen = 0;
    $scoreMax = 5000 * count($gameData);
    $pourcentageDecouverte = 0;
    $nomMedaille = 'aucune';
    $nomProchaineMedaille =  'aucune';
    $colorMedal = 'white';

    $difficultyName = $_SESSION['difficultyName'];
    $nbPoints = $_SESSION['nbPoints'];
    $tempsDifficulty = $_SESSION['temps'];
    $tailleCarteATrouver = $_SESSION['details'];
    $departementName = $_SESSION['departementName'];

    $idGame = 0;
    // Ajouter dans le found la partie courante
    if(isset($_SESSION['found'])) {
        foreach($_SESSION['found'] as $data) {
            $idGame = $data['idGame'] > $idGame 
                ? $data['idGame'] 
                : $idGame;
        }
    }

    $i = 0;
    $foundArray = [];
    foreach ($gameData as $data) {
        if (isset($data['score'])) {
            $scoreTotal += $data['score'];
        }
        if (isset($data['totalTime']) && isset($data['remainingTime'])) {
            $tempsTotal += $data['totalTime'];
            $tempsRestant += $data['remainingTime'];

            $tempsJeuTotal = $tempsTotal - $tempsRestant;

            // Calculer les minutes et secondes
            $minutesJeuTotal = (int)(floor($tempsJeuTotal / 60));
            $secondsJeuTotal = (int)($tempsJeuTotal % 60);
        }
        if(isset($data['isFound'])) {
            $nbPointsCorrects += $data['isFound'] ? 1 : 0;
        }
        if(isset($data['distance'])) {
            $distance += $data['distance'];
            $nbPointsTrouve += $data['distance'] <= 5 ? 1 : 0;
        }
        
        if(isset($data['distance']) && isset($data['totalTime']) && isset($data['remainingTime']) && isset($data['score']) && isset($_SESSION['monuments'])) {
            $distance = $data['distance'];
            $monumentId = $_SESSION['monuments'][$i]['id'];
            $temps = $data['totalTime'] - $data['remainingTime'];
            $score = $data['score'];
            $_SESSION['found'][] = ['idMonument' => $monumentId, 'precision' => $distance, 'temps' => $temps, 'score' => $score, 'idGame' => $idGame];
            $foundArray[] = ['idMonument' => $monumentId, 'precision' => $distance, 'temps' => $temps, 'score' => $score];
        }
        $i++;
    }
    
    if(isset($_SESSION['totalScore'])) {
        $_SESSION['totalScore'] += $scoreTotal;
    }
    else {
        $_SESSION['totalScore'] = $scoreTotal;
    }
    
    // Si un niveau existe déjà alors c'est l'ancien niveau
    $oldLevel = isset($_SESSION['level']) ? $_SESSION['level'] : 0;
    $_SESSION['level'] = User::calculateLevel($_SESSION['totalScore']);
    $_SESSION['settings']['difficuty'] = $difficultyName;
    $_SESSION['settings']['departement'] = $departementName;
    $_SESSION['settings']['details'] = $tailleCarteATrouver;
    $_SESSION['settings']['timer'] = $tempsDifficulty;
    $_SESSION['settings']['nbPoints'] = $nbPoints;

    // Calcul du nouveau niveau et récupération
    $_SESSION['level'] = User::calculateLevel($_SESSION['totalScore']);
    $newLevel = $_SESSION['level'];
    
    // vérification du token de connexion
    if(isset($_SESSION['token'])) {// token présent dans la session   
        if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
            $userId = Token::getUserIdFromToken($_SESSION['token']);
            if (!is_null($userId)){
                Token::updateToken($userId, $_SESSION['token']);
                $player = Player::constructFromUserId( $userId, $_SESSION['token']);
                $gamemodePlayer = $player->getGameMode();
                // Enregistrer les informations de la partie courante
                $gamemodePlayer->setGamemode("challenge");
                $gamemodePlayer->setDifficulty("challenge", $difficultyName, $tempsDifficulty, $tailleCarteATrouver, $nbPoints, $departementName);
                $player->addScore($scoreTotal);
                Game::saveEndgame($userId, $foundArray);
                $player->saveToDB();
            }
        }
        // Dans le cas ou le token à expiré
        else{
            Token::deleteTokenFromDB($_SESSION['token']);
            unset($_SESSION['token']);
    
            $view->display('login');
            exit(0);
        }
    }

    $tempsMoyen = (int)($tempsJeuTotal / count($gameData));
    $minutesMoyenne = (int)(floor($tempsMoyen / 60));
    $secondsMoyenne = (int)($tempsMoyen % 60);

    $distanceMoyenne = $distance / count($gameData);
    $scoreMoyen = $scoreTotal / count($gameData);

    $pourcentageDecouverte = $scoreTotal / $scoreMax;
    $pointsRestantProchaineMedaille = 0;

    if ($pourcentageDecouverte < 0.35) {
        $nomMedaille = 'aucune';
        $nomProchaineMedaille = 'bronze';
        $pointsRestantProchaineMedaille = (0.35 * $scoreMax) - $scoreTotal;
    } 
    else if ($pourcentageDecouverte >= 0.35 && $pourcentageDecouverte < 0.55) {
        $nomMedaille = 'bronze';
        $nomProchaineMedaille = 'argent';
        $pointsRestantProchaineMedaille = (0.55 * $scoreMax) - $scoreTotal;
    } 
    else if ($pourcentageDecouverte >= 0.55 && $pourcentageDecouverte < 0.75) {
        $nomMedaille = 'argent';
        $nomProchaineMedaille = 'or';
        $pointsRestantProchaineMedaille = (0.75 * $scoreMax) - $scoreTotal;
    } 
    else if ($pourcentageDecouverte >= 0.75 && $pourcentageDecouverte < 0.90) {
        $nomMedaille = 'or';
        $nomProchaineMedaille = 'diamant';
        $pointsRestantProchaineMedaille = (0.90 * $scoreMax) - $scoreTotal;
    } 
    else if ($pourcentageDecouverte >= 0.90) {
        $nomMedaille ='diamant';
        $nomProchaineMedaille = null;
        $pointsRestantProchaineMedaille = 0; // Pas de médaille supérieure
    }

} else {
    $gameData = []; // Initialiser une valeur par défaut pour éviter les erreurs
    $scoreTotal = 0;
    $tempsJeuTotal = 0;
    $minutesJeuTotal = 0;
    $secondsJeuTotal = 0;
    $tempsMoyen = 0;
    $minutesMoyenne = 0;
    $secondsMoyenne = 0;
    $nbPointsCorrects = 0;
    $distance = 0;
    $nbPointsTrouve = 0;
    $scoreMoyen = 0;
    $pourcentageDecouverte = 0;
    $nomMedaille = 'aucune';
    $pointsRestantProchaineMedaille = 0;
    $nomProchaineMedaille = null;
}

$difficultyName = $_SESSION['difficultyName'];
$nbPoints = $_SESSION['nbPoints'];
$temps = $_SESSION['temps'];
$tailleCarteATrouver = $_SESSION['details'];
$departementName = $_SESSION['departementName'];

unset($_SESSION['monuments']);
unset($_SESSION['gameData']);
unset($_SESSION['tourActuel']);
unset($_SESSION['difficultyName']);
unset($_SESSION['departementNumero']);
unset($_SESSION['departementName']);
unset($_SESSION['nbPoints']);
unset($_SESSION['temps']);
unset($_SESSION['details']);


// Créer la vue et assigner les valeurs
$view = new View();
$view->assign('oldLevel', $oldLevel);
$view->assign('newLevel', $newLevel);
$view->assign('scoreTotal', $scoreTotal);
$view->assign('scoreMoyen', $scoreMoyen);
$view->assign('nbPointsCorrects', $nbPointsCorrects);
$view->assign('distanceMoyenne', $distanceMoyenne);
$view->assign('nbPointsTrouve', $nbPointsTrouve);
$view->assign('departementName', $departementName);
$view->assign('pourcentageDecouverte', $pourcentageDecouverte);
$view->assign('nomMedaille', $nomMedaille);
$view->assign('pointsRestantProchaineMedaille', $pointsRestantProchaineMedaille);
$view->assign('nomProchaineMedaille', $nomProchaineMedaille);

$view->assign('minutesJeuTotal', $minutesJeuTotal);
$view->assign('secondsJeuTotal', $secondsJeuTotal);

$view->assign('minutesMoyenne', $minutesMoyenne);
$view->assign('secondsMoyenne', $secondsMoyenne);

$view->assign('difficultyName', $difficultyName);
$view->assign('nbPoints', $nbPoints);
$view->assign('temps', $tempsDifficulty);
$view->assign('tailleCarteATrouver', $tailleCarteATrouver);

$view->display('challengeEndGame');
?>
