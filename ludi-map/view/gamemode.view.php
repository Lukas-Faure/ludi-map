<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Kylian METAYER Thomas REYMOND Antonin LIZZI Johan LEFOL Lukas FAURE Valentin WOUTERS">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludi-Map</title>
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
    <!-- Feuille de style pour utiliser les icones Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style/style.css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le bouton thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
</head>
<body class="loading">
<?php include("header.view.php"); ?>
<main id="gamemode">
    <div class="conteneurTitre">
        <a class="lienRetour" href="?ctrl=home">
            <img src="assets/img/arrow-left.svg"/>
            <p>Accueil</p>
        </a>
        <h1>Mode de jeu</h1>
    </div>
    <div class="conteneur">
        <div>
            <h2>SOLO</h2>
            <div class="conteneurBoutons">
                <a class="button" href="?ctrl=historySettings">HISTOIRE</a>
                <a class="button" href="?ctrl=challengeSettings">CHALLENGE</a>
            </div>
        </div>
        <div>
            <h2>MULTIJOUEUR</h2>
            <div class="conteneurBoutons">
                <a class="comming-soon" href="" value="CREER UN SALON">INDISPONIBLE</a>
                <a class="comming-soon" href="" value="REJOINDRE UN SALON">INDISPONIBLE</a>
            </div>
        </div>
    </div>
    </main>
    <?php include("footer.html"); ?>
</body>
</html>
