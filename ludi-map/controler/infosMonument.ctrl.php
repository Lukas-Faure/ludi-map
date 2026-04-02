<?php
include_once('model/monument.class.php');
include_once('model/token.class.php');
include_once('model/user.class.php');
include_once('model/player.class.php');
include_once('framework/view.fw.php');

$monumentId = $_GET['id'] ?? -1;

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
    $found = $_SESSION['found'] ?? [];
}

$view = new View();

if ($monumentId != -1) {
    $monumentObject = null;
    $score = 0;

    foreach ($found as $monument) {
        if ($monument['idMonument'] == $monumentId 
        && $monument['score'] > $score) {
            $monumentObject = new Monument($monumentId);
            $score = $monument['score'];
        }
    }
    if ($monumentObject == null) {
        $view->display('monumentList');
    } else {
        $percentage = ($score * 100)/5000;
        $monumentName = $monumentObject->getName();
        $description = $monumentObject->getDescription();
        $description = $monumentObject->extractDescriptions($description);
        $description = $monumentObject->reduceTextRandomly($description, $percentage);
        $img = Monument::getMonumentImage($monumentObject);
        $wikipediaLink = $monumentObject->getlinkWikipedia();
        $blurMax = 10; // Flou maximal en pixels

        // Calcul du flou
        if ($percentage > 80) {
            $blurValue = 0; // Pas de flou au-delà de 80%
        } else {
            $blurValue = $blurMax * (100 - $percentage) / 100;
        }
        
        $view->assign('monumentName', $monumentName);
        $view->assign('description', $description);
        $view->assign('blurValue', $blurValue);
        $view->assign('percentage', $percentage);
        $view->assign('img', $img);
        $view->assign('wikipediaLink', $wikipediaLink);
        $view->display('infosMonument');
    }
} else {
    $view->display('monumentList');
}





?>