<?php
// Inclusion du framework de gestion des vues
include_once('framework/view.fw.php');
require_once('./model/token.class.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST['acceptedCookies'])) {
    $_SESSION['acceptedCookies'] = 1;
}

$displayPopup = !isset($_SESSION['token']) && !isset($_SESSION['acceptedCookies']);


// Création de l'objet Vue
$view = new View();

$view->assign('displayPopup', $displayPopup);

// Affichage de la vue
$view->display('home');
