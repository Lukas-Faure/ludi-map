<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LudiMap - <?= $isChallenge ? "Challenge" : "Histoire"; ?></title>
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
    <link href="assets/style/style.css" rel="stylesheet" type="text/css">
    <!-- Import du script et de la feuille de style du sdk -->
    <script src="https://cdn.jsdelivr.net/npm/@ignf-geoportal/sdk-2d@3.5.4/dist/GpSDK2D-src.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/@ignf-geoportal/sdk-2d@3.5.4/dist/GpSDK2D.min.css" rel="stylesheet">
    <!-- Script pour gérer le thème -->
    <script type="module" src="assets/script/theme.js"></script>
    <!-- Script pour gérer le jeu -->
    <script type="module" src="assets/script/game.js" defer></script>
    <!-- Script pour gérer le bouton quitter -->
    <script src="assets/script/quitButton.js" defer></script>
    
    <script src="assets/script/gameHelperUser.js" defer></script>
</head>
<body class="historyGame">
    <?php include("quitGame.view.php"); ?>
    <main class="game">
        <div id="helpButton">?</div>
        <div id="helpOverlay">
            <button id="closeHelpButton">Fermer</button>
            <div class="tooltip" id="mapTooltip"><strong>[1] Carte principale :</strong> Parcourez la carte et cliquez où vous pensez que le point se situe sur la MiniCarte [2].</div>
            <div class="tooltip" id="miniMapTooltip"><strong>[2] MiniCarte :</strong> Affiche une vue réduite et ciblée sur l'endroit à trouver. Vous pouvez zoomer selon la difficulté.</div>

            <div class="tooltip" id="timerTooltip">Le temps qui vous reste pour trouver le point</div>
            <div class="tooltip" id="nbPointsTooltip">Tour actuel sur nombre total de monuments à trouver.</div>
        </div>
        <div id="title">Trouvez la position sur la carte</div>
            <div id="timer"></div>
            <div id="numberPoint"></div>
            <button id="quitButton"></button>

        <div id="mapDiv"></div>
        <div id="greyDiv"></div>
        
        <div id="miniMap">
            <div id="miniMapText">Point à trouver</div>
            <div id="miniMapIcon">-</div>
            <div id="zoomBarContainer">
                <input id="zoomSlider" type="range" min="0" max="100" value="100" step="1"  />
            </div>
        </div>

        
        <button id="showMapButton">⬆ Afficher point à trouver</button>
        
        <div id="miniMapOpened">
            <div id="closeMiniMap">✖</div>
            <div id="miniMapContent"></div>
        </div>
        
        <div id="mapResult"></div>
        <div id="pointResult"></div>
        <button id="confirmButton">Confirmer</button>
        <button id="continueButton">Continuer</button>
    </main>
    <script>
    var isChallenge = <?= json_encode($isChallenge); ?>;

    // Variable utile uniquement pour le mode challenge
    var monuments = <?= isset($monuments) ? json_encode($monuments) : '[]'; ?>;
    var timer = <?= isset($temps) ? $temps : 1; ?>;
    var tourActuel = <?= isset($tourActuel) ? $tourActuel : 1; ?>;
    var tempsMax = <?= isset($tempsMax) ? $tempsMax : 1; ?>;
    var tempsMin = <?= isset($tempsMin) ? $tempsMin : 1; ?>;

    // Variable utile uniquement pour le mode histoire
    var pointCoord = [<?= ($longitude ?? 0); ?>, <?= ($latitude ?? 0); ?>];
    var monumentId = <?= isset($monumentId) ? $monumentId : 1; ?>;
    
    // Variable utile uniquement pour les deux modes de jeu
    var tailleCarteATrouver = <?= ($tailleCarteATrouver); ?>;

    var departementNumeroSelected = <?= json_encode($departementNumeroSelected) ?>;

    // Utile pour le visualisateur de points
    var isPrintAllPoint = false;
</script>
</body>
</html>
