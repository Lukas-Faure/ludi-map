<?php
// Inclusion du framework de gestion des vues
include_once('framework/view.fw.php');
include_once('model/difficultyName.enum.php');
include_once('model/departementName.enum.php');
require_once('./model/token.class.php');
include_once('./model/player.class.php');
include_once('./model/user.class.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Liste des départements faite à partir de l'énum des départements
$options = array_map (
    fn(DepartementName $departement) => $departement->value,
    DepartementName::cases()
);

// vérification du token de connexion
if(isset($_SESSION['token'])) {// token présent dans la session   
    if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
        $userId = Token::getUserIdFromToken($_SESSION['token']);
        if (!is_null($userId)){
            Token::updateToken($userId, $_SESSION['token']);
            $user = Player::constructFromUserId($userId, $_SESSION['token']);
            $difficulty = $user->getGameMode()->getDifficulty()->getLabel();
            $departement = $user->getGameMode()->getDifficulty()->getDepartement();
        }
    }
    // Dans le cas ou le token à expiré
    else{
        Token::deleteTokenFromDB($_SESSION['token']);
        unset($_SESSION['token']);
        // Passage des paramètres à la vue

        $view->display('login');
        exit(0);
    }
} else {
    $difficulty = $_SESSION['settings']['difficulty'] ?? DifficultyName::easy->value;
    $departement = $_SESSION['settings']['departement'] ?? DepartementName::auvergneRhoneAlpes->value;
}
if ($difficulty == DifficultyName::custom->value) {
    $difficulty = DifficultyName::easy->value; 
}


// Création de l'objet Vue
$view = new View();

// Passage des paramètres à la vue
$view->assign("options", $options);
$view->assign("difficulty", $difficulty);
$view->assign("departement", $departement);

// Affichage de la vue
$view->display('historySettings');
