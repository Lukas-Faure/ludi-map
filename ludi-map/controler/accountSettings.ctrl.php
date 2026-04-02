<?php
// Inclusion du framework de gestion des vues
require_once('framework/view.fw.php');
require_once('./model/token.class.php');
require_once('./model/player.class.php');
require_once('./model/user.class.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Création de l'objet Vue
$view = new View();

if(isset($_SESSION['token'])) {// token présent dans la session   
    if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
        $userId = Token::getUserIdFromToken($_SESSION['token']);
        if (!is_null($userId)){
            Token::updateToken($userId, $_SESSION['token']);
            $player = Player::constructFromUserId($userId, $_SESSION['token']);
            $name = $player->getUsername();
            $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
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

$_POST['pseudo'] = trim($_POST['pseudo']);
$_POST['oldPassword'] = trim($_POST['oldPassword']);
$_POST['newPassword'] = trim($_POST['newPassword']);

if(isset($_POST['pseudo']) || isset($_POST['email']) || isset($_POST['oldPassword']) || isset($_POST['newPassword'])) {
    if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])){
        $player->setUsername($_POST['pseudo']);
    }
    if (isset($_POST['oldPassword']) && isset($_POST['newPassword']) && !empty($_POST['newPassword'])){
        try{
            if(Player::authentifier($player->getEmail(), $_POST['oldPassword'])){
                $player->setPassword($_POST['newPassword']);
            }else{
                throw new Exception("l'ancien mot de passe est invalide.");
            }
        }catch(Exception $e){
            $view->assign('error', $e->getMessage());
            // Passage des paramètres à la vue
            $view->assign('name', $name);
            // Affichage de la vue
            $view->display('accountSettings');
            exit(0);
        }
    if (isset($_POST['email']) && !empty($_POST['email'])){
        $player->setEmail($_POST['email']);
    }
    }
    $player->saveToDB();
}

// Passage des paramètres à la vue
$view->assign('name', $name);

// Affichage de la vue
$view->display('accountSettings');
