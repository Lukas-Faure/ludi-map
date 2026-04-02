<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once('./model/token.class.php');
include_once('./model/player.class.php');
include_once('./model/user.class.php');
$username;
$level;
$flag = false;
$scoreTotal = $_SESSION['totalScore'] ?? 0;

if(isset($_SESSION['token'])) {// token présent dans la session  
  if(Token::validateTokenFromDB($_SESSION['token'])){ // vérife si il est valide
      $userId = Token::getUserIdFromToken($_SESSION['token']);
      if (!is_null($userId)){
          Token::updateToken($userId, $_SESSION['token']);
          $player = Player::constructFromUserId($userId, $_SESSION['token']);
          $username = $player->getUsername();
          $username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
          $level = $player->getLevel();
          $flag = true;
      } else {
        session_unset();
        $level = User::calculateLevel($scoreTotal);
        $username = "invité";
      }
  }
}else{
      $level = User::calculateLevel($scoreTotal);
      $username = "invité";
  }
?>
<header>
  <a href="?ctrl=home">
    <img src="assets/img/logo.png" alt="Logo Ludi-Map">
    <p>Ludi-Map</p>
  </a>
  <!-- <div> -->
    <input type="checkbox" class="drop-down" id="burger-menu">
    <label class="drop-down" for="burger-menu" title="Ouvrir le menu"><i class="fas fa-bars"></i></label>
    <nav>
      <ul>
        <li><a class="button" href="?ctrl=gamemode">JOUER</a></li>
        <li><a class="button" href="?ctrl=monumentList">LIEUX</a></li>
        <li class="drop-downContainer themeButton" id="theme">
          <input type="checkbox" class="drop-down" id="themeButton">
          <label class="drop-down button" for="themeButton">THÈME<i class="fas fa-caret-down"></i></label>
          <div class="drop-down">
            <button class="button" id="system" onclick="systemTheme()">Système</button>
            <hr>
            <button class="button" id="light" onclick="lightTheme()">Clair</button>
            <hr>
            <button class="button" id="dark" onclick="darkTheme()">Sombre</button>
          </div>
        </li>
      </ul>
    </nav>
  <!-- </div> -->
  <div class="drop-downContainer account">
    <input type="checkbox" class="drop-down" id="account">
    <label class="drop-down" for="account">
      <div>
        <svg class="avatarnav" viewBox="0 0 40 41" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
          <title>Avatar</title>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M26 16.5a6 6 0 1 1-12 0 6 6 0 0 1 12 0Zm-2 0a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
          <path d="M20 25.5c-6.474 0-11.99 3.828-14.092 9.192.512.508 1.051.99 1.616 1.44C9.088 31.208 13.997 27.5 20 27.5c6.003 0 10.912 3.708 12.477 8.632.564-.45 1.103-.932 1.615-1.44C31.991 29.328 26.475 25.5 20 25.5Z"/>
        </svg>
        <div>
          <p> <?= $username ?? "invité"?> </p>
          <p>Niveau <?= $level ?? 0 ?> </p>
        </div>
      </div>
      <i class="fas fa-caret-down"></i>
    </label>
    <div class="drop-down">
      <a class="button" href="?ctrl=accountStats">Statistiques</a>
      <hr>
      <?php if ($flag): ?>
        <a class="button" href="?ctrl=accountSettings">Paramètres</a>
        <hr>
        <a class="button" href="?ctrl=logout">Se déconnecter</a>
      <?php else: ?>
        <a class="button" href="?ctrl=login">Se connecter</a>
        <hr>
        <a class="button" href="?ctrl=register">S'inscrire</a>
      <?php endif; ?>
    </div>
  </div>
  <!-- Script pour gérer la fermeture d'un menu déroulant si on clique ailleurs que sur son contenu ou son label -->
  <script src="assets/script/closeDrop-downClickOutside.js"></script>
</header>