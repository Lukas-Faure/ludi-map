<?php
// Récupération du controleur à activer 
// Par défaut on lance l'action main
$ctrl = $_GET['ctrl'] ?? 'home';
if ($ctrl == ''){ $ctrl = 'home'; }
// Liste des controleurs possibles
// Cette liste permet d'être sûr de ne pas charger de fichier inconnu
const CTRLS = array(
  'accountPicture',
  'accountSettings',
  'accountStats',
  'challengeEndGame',
  'challengeGame',
  'challengeSettings',
  'gamemode',
  'historyEndGame',
  'historyGame',
  'historyResult',
  'historySettings',
  'testAllPointsGame',
  'historySimilarMonumentQuit',
  'historySimilarMonumentReplay',
  'home',
  'login',
  'infosMonument',
  'monumentList',
  'quitGame',
  'register',
  'soloGamemode',
  'selectDepartTestAllPoint',
  'error',
  'CGU',
  'privacyPolicy',
  'test',
  'logout',
  'suprim'
);

// Vérification que l'action est correcte
if (! in_array($ctrl, CTRLS)) {
    // Ouvre une page d'erreur
    $errorCode = 404;
    $error = "Page non trouvée";
    require_once('controler/error.ctrl.php');
    exit(0);
}
// Calcule le chemin vers le fichier du controleur
$path = 'controler/'.$ctrl.'.ctrl.php';
// Charge le controleur
// file deepcode ignore FileInclusion: <please specify a reason of ignoring this>
require_once($path);
