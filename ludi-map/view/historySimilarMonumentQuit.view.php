<div class="mode-histoire-lieux-similaires-menu-principal">
  <div class="texte">
    <div class="titre">Êtes-vous sûr de revenir au menu principal ?</div>
    <div class="texte2">
      Il vous reste encore <?= $nb_lieu ?>? lieux similaires à découvrir dans [le département /
      la région]. Des points bonus vous seront attribués pour chaque lieu
      similaire trouvé durant les 30 prochaines minutes !
    </div>
  </div>
  <div class="boutons">
    <form action="controller.php" method="post">
      <div class="bouton-menu-principal">
        <input name="Submit" type="submit" value="home" class="label">Menu principal</input>
      </div>
    </form>
    <form action="controller.php" method="post">
      <div class="bouton-rejouer">
      <input name="Submit" type="submit" value="playAgain" class="label">Rejouer</input>
      </div>
    </form>
    <form action="controller.php" method="post">
      <div class="bouton-retour">
        <input name="Submit" type="submit" value="return" class="label">Retour à la lecture</input>
      </div>
    </form>
  </div>
</div>