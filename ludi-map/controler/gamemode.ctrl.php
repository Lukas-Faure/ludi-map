<?php
// Inclusion du framework de gestion des vues
include_once('framework/view.fw.php');

// Création de l'objet Vue
$view = new View();

// Affichage de la vue
$view->display('gamemode');
