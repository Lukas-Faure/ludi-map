<?php
// Inclusion du framework de gestion des vues
include_once('framework/view.fw.php');
include_once('./model/token.class.php');
include_once('./model/player.class.php');
include_once('./model/user.class.php');
include_once('model/difficultyName.enum.php');
include_once('model/difficulty.enum.php');include_once('model/departementName.enum.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Liste des départements faite à partir de l'énum des départements
$options = array_map (
    fn(DepartementName $departement) => $departement->value,
    DepartementName::cases()
);

// Création de l'objet Vue
$view = new View();
$facile = DifficultyName::easy->value;
$normal = DifficultyName::normal->value;
$difficile = DifficultyName::hard->value;

$difficultyMap = [
    DifficultyName::easy->value => [
        'temps' => DifficultyTimer::easy->value,    
        'lieux' => DifficultyPoint::easy->value,
        'taille' => DifficultyDetail::easy->value
    ],
    DifficultyName::normal->value => [
        'temps' => DifficultyTimer::normal->value,    
        'lieux' => DifficultyPoint::normal->value,
        'taille' => DifficultyDetail::normal->value
    ],
    DifficultyName::hard->value => [
        'temps' => DifficultyTimer::hard->value,    
        'lieux' => DifficultyPoint::hard->value,
        'taille' => DifficultyDetail::hard->value
    ]
];

$tempsMax = DifficultyTimer::maxTimer->value;
$tempsMin =  DifficultyTimer::minTimer->value;

$pointMax = DifficultyPoint::maxPoint->value;
$pointMin = DifficultyPoint::minPoint->value;

$stepTimer = DifficultyTimer::stepTimer->value;
$timeUnit = DifficultyUnit::timer->value;
$pointUnit = DifficultyUnit::location->value;

$difficultiesName = [$facile, $normal, $difficile];

// vérification du token de connexion
if(isset($_SESSION['token'])) {// token présent dans la session   
    if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
        $userId = Token::getUserIdFromToken($_SESSION['token']);
        if (!is_null($userId)){
            Token::updateToken($userId, $_SESSION['token']);
            $user = Player::constructFromUserId($userId, $_SESSION['token']);
            $difficulty = $user->getGameMode()->getDifficulty()->getLabel();
            $departement = $user->getGameMode()->getDifficulty()->getDepartement();
            $details = $user->getGameMode()->getDifficulty()->getDetails();
            $timer = $user->getGameMode()->getDifficulty()->getTimer();
            $nbPoints = $user->getGameMode()->getDifficulty()->getNbPoints();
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
    $details = $_SESSION['settings']['details'] ?? DifficultyDetail::easy->value;
    $timer = $_SESSION['settings']['timer'] ?? DifficultyTimer::easy->value;
    $nbPoints = $_SESSION['settings']['nbPoints'] ?? DifficultyPoint::easy->value;
}

// Supprimer certaines variables de session
unset($_SESSION['monuments']);
unset($_SESSION['tourActuel']);
unset($_SESSION['gameData']);

// Passage des paramètres à la vue
$view->assign("options", $options);
$view->assign("difficultiesName", $difficultiesName);
$view->assign("difficultyMap", $difficultyMap);

$view->assign("tempsMax", $tempsMax);
$view->assign("tempsMin", $tempsMin);
$view->assign("pointMax", $pointMax);
$view->assign("pointMin", $pointMin);
$view->assign("stepTimer", $stepTimer);
$view->assign("timeUnit", $timeUnit);
$view->assign("pointUnit", $pointUnit);
// valeurs des patamètres
$view->assign('difficulty', $difficulty);
$view->assign('departement', $departement);
$view->assign('details', $details);
$view->assign('timer', $timer);
$view->assign('nbPoints', $nbPoints);

// Affichage de la vue
$view->display('challengeSettings');
