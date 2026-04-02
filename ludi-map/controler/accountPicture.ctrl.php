<?php
// Inclusion du framework de gestion des vues
require_once('framework/view.fw.php');
require_once('./model/token.class.php');
include_once('./model/player.class.php');
include_once('./model/user.class.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}  
// Création de l'objet Vue
$view = new View();

// Passage des paramètres à la vue
    $view->assign('name', $name);

// vérification du token de connexion
if(isset($_SESSION['token'])) {// token présent dans la session   
    if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
        $userId = Token::getUserIdFromToken($_SESSION['token']);
        if (!is_null($userId)){
            Token::updateToken($userId, $_SESSION['token']);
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

// Affichage de la vue
$view->display('accountPicture');