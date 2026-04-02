<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Kylian METAYER Thomas REYMOND Antonin LIZZI Johan LEFOL Lukas FAURE Valentin WOUTERS">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludi-Map</title>
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style/style.css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le bouton thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
</head>
<body>
    <?php include("header.view.php"); ?>
    <main class="infosMonument">
        <div class="conteneurTitre">
            <a class="lienRetour" href="?ctrl=monumentList">
                <img src="assets/img/arrow-left.svg"/>
                <p>Liste des monuments</p>
            </a>
            <h1><?= $monumentName ?></h1>
        </div>
        <section class="main">
            <div class="conteneur-image-texte">
                <aside class="image">
                    <?php 
                        if ($img != null) {
                            // Si l'image existe, afficher l'image avec l'effet de flou
                            echo '<img src="' . $img . '" alt="Image de lieu" style="filter: blur(' . $blurValue . 'px);">';
                        } else {
                            // Si l'image n'existe pas ou n'a pas été trouvée, afficher le message "AUCUNE IMAGE TROUVEE"
                            echo '<p>AUCUNE IMAGE DISPONNIBLE</p>';
                        }
                    ?>
                    <div class="decouverte">Découvert à <?php echo $percentage; ?>%</div>
                </aside>
                <div class="conteneur-du-texte">
                    <?php
                    // Si $descriptionsArray est non vide, afficher chaque élément dans un paragraphe
                    if (!empty($description)) {
                        foreach ($description as $section) {
                            // Chaque section est un tableau avec une seule clé et valeur
                            foreach ($section as $key => $value) {
                                // Afficher chaque élément sous forme de paragraphe
                                echo '<p class="text"><strong>' . htmlspecialchars($key) . ':</strong> ' . nl2br(htmlspecialchars($value)) . '</p>';
                            }
                        }
                    }
                    ?>
                    <a href="<?= $wikipediaLink ?>">Lien vers l'article wikipedia</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>