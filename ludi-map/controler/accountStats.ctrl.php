<?php
include_once('./framework/view.fw.php');
include_once('./model/player.class.php');
include_once('./model/user.class.php');
include_once('./model/game.class.php');
require_once('./model/token.class.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}  

if(isset($_SESSION['token'])) {// token présent dans la session   
    if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
        $userId = Token::getUserIdFromToken($_SESSION['token']);
        if (!is_null($userId)){
            Token::updateToken($userId, $_SESSION['token']);
            $player = Player::constructFromUserId($userId, $_SESSION['token']);
            $name = $player->getUsername();
            $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $found = $player->getFound();
        }
    }
    else{
        Token::deleteTokenFromDB($_SESSION['token']);
        unset($_SESSION['token']);
        // Passage des paramètres à la vue

        $view->display('login');
        exit(0);
    }
}else{
    $name = 'invité';
    $found = $_SESSION['found'] ?? [];
}

try {
    $totalMonuments = Game::countNumberMonuments();
} catch (Exception $e) {
    $totalMonuments = 0;
}

/* calcul des stats a partir du tableau found */
$time = 0;
$precision = 0;
$scoreTotal = 0;
$foundMonuments = array();
$bestPrecision = 5000;
$bestTime = 0;
$bestScore = 0;
foreach ($found as $monument) {
    $precision += $monument['precision'];
    $time += $monument['temps'];
    $scoreTotal += $monument['score'];
    if (!in_array($monument['idMonument'], $foundMonuments)) {
        $foundMonuments[] = $monument['idMonument'];
    }
    if ($monument['precision'] < $bestPrecision) {
        $bestPrecision = round($monument['precision'], 2);
    }
    if ($monument['score'] > $bestScore) {
        $bestScore = $monument['score'];
        $bestTime = $monument['temps'];
    }
}


if (!isset($found) || sizeof($found) != 0) {
    $precision = round($precision / sizeof($found), 2);
    $precisionPercent = 4000 / ($precision + 40);
    $bestPrecisionPercent = 4000 / ($bestPrecision + 40);

    $time = round($time / sizeof($found), 2);
    $timeMin = floor($time / 60);
    $timeSec = $time % 60;
    $timePercent = 4000 / ($time + 40);

    $bestTimeMin = floor($bestTime / 60);
    $bestTimeSec = $bestTime % 60;
    $bestTimePercent = 4000 / ($bestTime + 40);

    /* Calcul du niveau */
    $xp = 0;
    $level = 0;
    while ($scoreTotal - $xp >= User::xpToNextLevel($level)) {
        $xp += User::xpToNextLevel($level);
        $level++;
    }
    $xp = $scoreTotal - $xp;
    $xpToNextLevel = User::xpToNextLevel($level);

} else {
    $level = 0;
    $xp = 0;
    $xpToNextLevel = User::xpToNextLevel($level);
    $precision = "--";
    $precisionPercent = 0;
    $timeSec = "--";
    $timeMin = "--";
    $timePercent = 0;
    $bestPrecision = "--";
    $bestPrecisionPercent = 0;
    $bestTimeMin = "--";
    $bestTimeSec = "--";
    $bestTimePercent = 0;
    $bestScore = 0;
}

$_SESSION['totalScore'] = $scoreTotal;
$_SESSION['level'] = $level;

$view = new View();

$view->assign('name', $name);
$view->assign('level', $level);
$view->assign('xp', $xp);
$view->assign('xpToNextLevel', $xpToNextLevel);
$view->assign('totalMonuments', $totalMonuments);
$view->assign('foundMonuments', sizeof($foundMonuments));
$view->assign('precision', $precision);
$view->assign('precisionPercent', $precisionPercent);
$view->assign('timeSec', $timeSec);
$view->assign('timeMin', $timeMin);
$view->assign('timePercent', $timePercent);
$view->assign('bestPrecision', $bestPrecision);
$view->assign('bestPrecisionPercent', $bestPrecisionPercent);
$view->assign('bestTimeSec', $bestTimeSec);
$view->assign('bestTimeMin', $bestTimeMin);
$view->assign('bestTimePercent', $bestTimePercent);
$view->assign('bestScore', $bestScore);



$view->display('accountStats');
?>