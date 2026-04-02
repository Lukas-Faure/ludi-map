<div class="mode-histoire-lieux-similaires-rejouer">
  <div class="texte">
    <div class="titre">
      Pssssst, il vous reste des lieux similaires à découvrir !
    </div>
    <div class="texte2">
      Il vous en reste encore <?= $nb_lieu ?>? à découvrir dans [le département / la région].
      Des points bonus vous seront attribués pour chaque lieu similaire trouvé
      durant les 30 prochaines minutes !
    </div>
  </div>
    <div class="boutons">
      <form action="controller.php" method="post">
        <div class="bouton-rejouer">
          <input name="Submit" type="submit" value="continue" class="label">Continuer</input>
        </div>
      </form>
    <form action="controller.php" method="post">
      <div class="bouton-retour">
        <input name="Submit" type="submit" value="return" class="label">Retour à la lecture</input>
      </div>
    </form>
  </div>
</div>
