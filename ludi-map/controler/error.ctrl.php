<?php
// Inclusion du framework de gestion des vues
include_once('framework/view.fw.php');
// Création de l'objet Vue
$view = new View();

// Passage des paramètres à la vue
$view->assign("isUser", $isUser);
$view->assign("links", $links);
$view->assign("error", $error);
$view->assign("errorCode", $errorCode);
// Affichage de la vue
$view->display('error');
