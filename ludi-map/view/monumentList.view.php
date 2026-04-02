
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Kylian METAYER Thomas REYMOND Antonin LIZZI Johan LEFOL Lukas FAURE Valentin WOUTERS">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludi-Map</title>
    <link rel="icon" href="./assets/img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./assets/style/style.css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le bouton thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
</head>
<body class="loading">
    <?php include("header.view.php"); ?>
    <main class="monumentList">
        <div class="conteneurTitre">
            <a class="lienRetour" href="?ctrl=home">
                <img src="assets/img/arrow-left.svg"/>
                <p>Accueil</p>
            </a>
            <h1>Lieux découverts</h1>
        </div>

        <section class="liste-lieux">
            <?php if (empty($monuments)): ?>
                <p class="aucun-lieu">Aucun lieu n'a été découvert pour le moment.</p>
            <?php else: foreach ($monuments as $idMonument => $monument): ?>
                <form method="get">
                    <input type="hidden" name="ctrl" value="infosMonument">
                    <input type="hidden" name="id" value="<?=$idMonument ?>">
                    <button class="monument" type="submit">
                        <img class="image" src="<?=$monument['linkImage'] ?>" alt="Image du monument <?=$monument['name'] ?>">
                        <div class="texte-container">
                            <h2><?=$monument['name'] ?></h2>
                            <p class="texte"><?=$monument['description'] ?></p>
                            <p class="texte-bold">Découvert à <?= $monument['percentage'] ?>%</p>
                            <div class="progress-container">
                                <div style="width: <?=$monument['percentage'] ?>%">
                                    <div class="progress-bar"><?=$monument['percentage'] ?>%</div>
                                </div>
                            </div>
                        </div>
                    </button>
                </form>
            <?php endforeach ?>
            <?php endif ?>
        </section>
    </main>
    <?php include("footer.html"); ?>
</body>
</html>
