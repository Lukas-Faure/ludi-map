<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Kylian METAYER Thomas REYMOND Antonin LIZZI Johan LEFOL Lukas FAURE Valentin WOUTERS">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludi-Map</title>
    <link rel="icon" href="./assets/img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script type="text/javascript" src="./assets/script/loading-bar.js"></script>
    <link rel="stylesheet" href="./assets/style/style.css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le menu de sélection du thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
</head>
<body class="loading">
    <?php include("./view/header.view.php"); ?>
    <main class="accountStats">
        <div class="conteneurTitre">
            <a class="lienRetour" href="?ctrl=home">
                <img src="assets/img/arrow-left.svg"/>
                <p>Accueil</p>
            </a>
            <h1>Profil</h1>
        </div>
        <section id="name-container">
            <img id="profile-picture" src="./assets/img/avatar.svg" alt="Profile Picture">
            <h1><?= $name ?></h1>
        </section>
        <section id="stats">
            <div id="level" class="ldBar label-center" 
                data-value="<?= $xp ?>" 
                data-preset="circle" 
                data-min="0" 
                data-max="<?= $xpToNextLevel ?>" 
                data-transition-in="true"
                style="width:8em; height:8em">
                <div>
                    <p>Niveau</p>
                    <h3><?= $level ?></h3>
                    <p><?= $xp ?>/<?= $xpToNextLevel ?></p>
                </div>
            </div>
            <hr>
            <h2>Statistiques :</h2>
            <table>
                <tr>
                    <th>Monuments découverts :</th>
                    <td class="bar">
                        <div id="monuments" class="ldBar" 
                        data-value="<?= $foundMonuments*10 ?>"
                        data-min="0"
                        data-max="<?= $totalMonuments*10 ?>"
                        data-transition-in="true"
                        style="width: 100%; height: 100%"
                        ></div>
                    </td>
                    <td>
                        <span class="value"><?= $foundMonuments ?></span>
                        <span class="unit">/<?= $totalMonuments ?></span>
                    </td>
                </tr>
                <tr>
                    <th>Meilleur score :</th>
                    <td class="bar">
                        <div id="bestScore" class="ldBar" 
                        data-value="<?= $bestScore ?>"
                        data-min="0"
                        data-max="5000"
                        data-transition-in="true"
                        style="width: 100%; height: 100%"
                        ></div>
                    </td>
                    <td>
                        <span class="value"><?= $bestScore ?></span>
                        <span class="unit">/5000</span>
                    </td>
                </tr>
                <tr>
                    <th>Moyenne de précision :</th>
                    <td class="bar">
                        <div id="precision" class="ldBar" 
                        data-value="<?= $precisionPercent*10 ?>"
                        data-min="0"
                        data-max="1000"
                        data-transition-in="true"
                        style="width: 100%; height: 100%"
                        ></div>
                    </td>
                    <td>
                        <span class="value"><?= $precision ?></span>
                        <span class="unit">km</span>
                    </td>
                </tr>
                <tr>
                    <th>Meilleure Précision :</th>
                    <td class="bar">
                        <div id="bestPrecision" class="ldBar" 
                        data-value="<?= $bestPrecisionPercent*10 ?>"
                        data-min="0"
                        data-max="1000"
                        data-transition-in="true"
                        style="width: 100%; height: 100%"
                        ></div>
                    </td>
                    <td>
                        <span class="value"><?= $bestPrecision ?></span>
                        <span class="unit">km</span>
                    </td>
                </tr>
                <tr>
                    <th>Moyenne de temps :</th>
                    <td class="bar">
                        <div id="precision" class="ldBar" 
                        data-value="<?= $timePercent * 10 ?>"
                        data-min="0"
                        data-max="1000"
                        data-transition-in="true"
                        style="width: 100%; height: 100%"
                        ></div>
                    </td>
                    <td>
                        <span class="value"><?= $timeMin ?></span>
                        <span class="unit">m</span>
                        <span class="value"><?= $timeSec ?></span>
                        <span class="unit">s</span>
                    </td>
                </tr>
                <tr>
                    <th>Temps du meilleur score :</th>
                    <td class="bar">
                        <div id="bestPrecision" class="ldBar" 
                        data-value="<?= $bestTimePercent * 10 ?>"
                        data-min="0"
                        data-max="1000"
                        data-transition-in="true"
                        style="width: 100%; height: 100%"
                        ></div>
                    </td>
                    <td>
                        <span class="value"><?= $bestTimeMin ?></span>
                        <span class="unit">m</span>
                        <span class="value"><?= $bestTimeSec ?></span>
                        <span class="unit">s</span>
                    </td>
                </tr>
            </table>
        </section>
    </main>
    <?php include("./view/footer.html"); ?>
</body>
</html>
