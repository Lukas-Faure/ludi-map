<?php
include_once('./framework/view.fw.php');
include_once('./model/monument.class.php');
include_once('./model/user.class.php');
include_once('./model/player.class.php');
include_once('./model/token.class.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// vérification du token de connexion
if(isset($_SESSION['token'])) {// token présent dans la session   
    if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
        $userId = Token::getUserIdFromToken($_SESSION['token']);
        if (!is_null($userId)){
            Token::updateToken($userId, $_SESSION['token']);
            $user = Player::constructFromUserId($userId, $_SESSION['token']);
            $found = $user->getFound();
        }
    }
    // Dans le cas ou le token à expiré
    else{
        Token::deleteTokenFromDB($_SESSION['token']);
        unset($_SESSION['token']);

        $view->display('login');
        exit(0);
    }
} else {
    $found = $_SESSION['found'] ?? [];
}

$monuments = array();
$foundIds = array();
foreach ($found as $monument) {
    $row = array();
    $idMonument = $monument['idMonument'];
    $monumentObject = new Monument($idMonument);
    $percentage = ($monument['score'] * 100) / 5000; //change 5000 by the max score after score formula is done

    if (!in_array($idMonument, $foundIds) || $percentage > $monuments[$idMonument]['percentage']) {
        $foundIds[] = $idMonument;
        $link = Monument::getMonumentImage($monumentObject);
        if ($link == null) {
            $link = "./assets/img/carre.svg";
        }

        $row['linkImage'] = $link;
        $row['percentage'] = $percentage;
        $row['name'] = $monumentObject->getName();
        $row['description'] = $monumentObject->getDescriptionSample($row['percentage']);
        $monuments[$idMonument] = $row;
    }
}
/*
$monuments = array();
foreach ($found as $monument) {
    $row = array();
    $idMonument = $monument['idMonument'];
    $row['linkImage'] = "./assets/img/carre.svg";
    $row['idMonument'] = "-1";
    $row['name'] = "testNameMonument";
    $row['percentage'] = random_int(0, 100); //change 5000 by the max score after score formula is done
    //$row['description'] = bin2hex(random_bytes(random_int(30, 50)));
    $row['description'] = "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.";
    $monuments[] = $row;
}
*/

// Construction de la vue
$view = new View();
$view->assign('monuments', $monuments);
$view->display('monumentList');
