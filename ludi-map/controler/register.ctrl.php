<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Inclusion du framework de gestion des vues
include_once('framework/view.fw.php');
include_once('model/player.class.php');
include_once('model/token.class.php');
include_once('model/RequeteException.php');
// Création de l'objet Vue
$view = new View();
if (isset($_POST['pseudo']) && isset($_POST['email']) && isset($_POST['password'])) {
    // Récupération des données
    $pseudo = $_POST['pseudo'];
    $email = $_POST['email'];
    $password = $_POST['password']; 

    try{
        $email = filter_var($email, FILTER_SANITIZE_EMAIL); 
        //Validating 
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) { 
            throw new Exception("L'email n'est pas valide.");
        }
    }  catch (Exception $e) {

        $view->assign('error', $e->getMessage());
        $view->display('error');

    }


    // Création du joueur
    $player = new Player($pseudo);
    $player->setEmail($email);
    $player->setPassword($password);
    // Enregistrement du joueur
    try {
        $player->insertToDB();

        // Enregistrement du token
        $token = Token::generateToken();
        $id = $player->getId();
        Token::saveTokenToDB($id, $token);
        $_SESSION['token'] = $token;
        $view->display('home');
        exit(0);
    } catch (Exception $e) {
        $view->assign('error', $e->getMessage());
        $view->assign('errorCode', 501);
        $view->display('error');
    }
}

$view->display('register');

exit(0);