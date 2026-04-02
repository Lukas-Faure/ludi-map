<?php
include_once('./framework/view.fw.php');
include_once('./model/game.class.php');
include_once('./model/categorie.class.php');
include_once('./model/monument.class.php');
include_once('./model/departementName.enum.php');

// Construction de la vue
$view = new View();
$view->display('selectDepartTestAllPoint');
?>

