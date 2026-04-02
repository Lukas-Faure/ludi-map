<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LudiMap - Affichage des points</title>
    <link href="https://cdn.jsdelivr.net/npm/@ignf-geoportal/sdk-2d@3.5.4/dist/GpSDK2D.min.css" rel="stylesheet">
    <link href="./assets/style/style.css" rel="stylesheet" type="text/css">
    <script type="module" src="./assets/script/game.js" defer></script>
</head>
<body class="historyGame">

    <main class="game">
        <aside>
            <div id="title">Visualiser les points <?= $departementNameSelected ?> (<?= $departementNumeroSelected; ?>)</div>
            <div id="timer"></div>
            <div id="numberPoint"></div>
            <a id="boutonChoixDepart" href="./index?ctrl=selectDepartTestAllPoint">← Changer de département</a>
        </aside>

        <div id="mapDiv"></div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/@ignf-geoportal/sdk-2d@3.5.4/dist/GpSDK2D-src.min.js"></script>

    <script>
        // Passer les coordonnées PHP à une variable JavaScript
        var pointCoord = [<?=  $latitude; ?>, <?php  $longitude; ?>]; 
        var allMonuments = <?=  $jsonMonuments; ?>;
        var departementNumeroSelected = <?= (int)$departementNumeroSelected; ?>;
        var isPrintAllPoint = true;
        var tailleCarteATrouver = <?= 0 ?>;
        var isChallenge = false;
        var monumentId = 0;
        var tourActuel = 0;
    </script>
</body>
</html>
