<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  // Inclusion du framework de gestion des vues
  include_once('framework/view.fw.php');
  require_once('./model/token.class.php');
  include_once('./model/player.class.php');
  include_once('./model/user.class.php');
  $username;
  $level;
  $scoreTotal = $_SESSION['scoreTotal'] ?? 0;
  if(isset($_SESSION['token'])) {// token présent dans la session  
    if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
        $userId = Token::getUserIdFromToken($_SESSION['token']);
        if (!is_null($userId)){
            Token::updateToken($userId, $_SESSION['token']);
            $player = Player::constructFromUserId($userId, $_SESSION['token']);
            $level = $player->getLevel();
        }
    }else{
        Token::deleteTokenFromDB($_SESSION['token']);
        unset($_SESSION['token']);

        $view->display('login');
        exit(0);
    }
  }

$player->deleteDB();

// Création de l'objet Vue
$view = new View();

// Affichage de la vue
$view->display('home');