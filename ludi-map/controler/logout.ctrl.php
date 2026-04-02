<?php
// Inclusion du framework de gestion des vues
include_once('framework/view.fw.php');

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Supprimer toutes les variables de session
session_unset();

// Détruire la session
session_destroy();

// Création de l'objet Vue
$view = new View();

// Affichage de la vue
$view->display('home');
?>