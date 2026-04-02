<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Inclusion du framework de gestion des vues
require_once('framework/view.fw.php');
require_once('./model/token.class.php');
require_once('./model/player.class.php');
require_once('./model/user.class.php');
// Création de l'objet Vue
$view = new View();

if (isset($_POST['email']) && isset($_POST['password'])) {
    // Récupération des données
    $email = $_POST['email'];
    $password = $_POST['password'];

    try{
        $email = filter_var($email, FILTER_SANITIZE_EMAIL); 
        //Validating 
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) { 
            throw new Exception("L'email est invalide.");
        }
    }  catch (Exception $e) {
        $view->assign('error', $e->getMessage());
        $view->display('login');
        exit(0);
    }



    // Récupération du joueur
    try {
        $player = Player::constructFromPlayer($email, $password);
    } catch (Exception $e) {
        $view->assign('error', $e->getMessage());
        $view->display('login');
    }

    // Enregistrement du token
    $token = Token::generateToken();
    $id = $player->getId();
    Player::updateDate($id);
    Token::saveTokenToDB($id, $token);
    $_SESSION['token'] = $token;
    
    // Enregistrement du joueur
    try {
        $view->display('home');
        exit(0);
    } catch (Exception $e) {
        $view->assign('error', $e->getMessage());
        $view->assign('errorCode', 410);
        $view->display('error');
    }
}

$view->display('login');

exit(0);
?>
