<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LudiMap - Histoire Fin</title>
    <link rel="stylesheet" href="assets/style/style.css" type="text/css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
</head>
<body>
    <main class="historyEndGame">
        <div class="conteneurTitre">
            <h1><?= $nomMonument ?></h1>
        </div>
        <section class="main">
            <div class="conteneur-image-texte">
                <aside class="image">
                    <?php 
                        if ($img != null) {
                            echo '<img src="' . $img . '" alt="Image de lieu" style="filter: blur(' . $blurValue . 'px);">';
                        } else {
                            echo '<p>AUCUNE IMAGE DISPONNIBLE</p>';
                        }
                    ?>
                    <div class="decouverte">Découvert à <?php echo $pourcentageDecouverte; ?>%</div>
                </aside>
                <div class="conteneur-du-texte">
                    <?php
                        if (!empty($descriptionsArray)) {
                            foreach ($descriptionsArray as $section) {
                                foreach ($section as $key => $value) {
                                    echo '<p class="text"><strong>' . htmlspecialchars($key) . ':</strong> ' . nl2br(htmlspecialchars($value)) . '</p>';
                                }
                            }
                        }
                    ?>
                    <a href="<?= $wikipediaLink ?>">Lien vers l'article wikipedia</a>
                </div>
            </div>
        </section>

        <aside class="boutons">
            <a class="button" href="./index.php?ctrl=home">
                <span class="label">Menu principal</span>
            </a>
            <form action="./index.php?ctrl=historyGame" method="POST" style="display: inline;">
                <input type="hidden" name="difficulty" value="<?= $difficultyName ?>">
                <input type="hidden" name="location" value="<?= $departementName ?>">
                <button type="submit" class="button">
                    <span class="label">Rejouer</span>
                </button>
            </form>
            <a class="button" href="./index.php?ctrl=historySettings">
                <span class="label">Changer difficulté</span>
            </a>
        </aside>

        <!-- Pop-up -->
        <div class="overlay" id="popupOverlay"></div>
        <div class="popUp" id="popup">
            <h2>Votre estimation est éloignée de la réalité.</h2>
            <p>Vous pouvez réessayer pour localiser un autre monument et affiner votre estimation, afin d'en apprendre davantage sur ce dernier.</p>
            <div class="popup-buttons">
                <button class="lien-reprendre">Rester sur la page</button>
                <form action="./index.php?ctrl=historyGame" method="POST" style="display: inline;">
                <input type="hidden" name="difficulty" value="<?= $difficultyName ?>">
                <input type="hidden" name="location" value="<?= $departementName ?>">
                <button type="submit" class="lien-rejouer">
                    <span>Rejouer</span>
                </button>
            </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const popup = document.getElementById("popup");
            const overlay = document.getElementById("popupOverlay");
            const stayButton = popup.querySelector(".lien-reprendre");
            const replayButton = popup.querySelector(".lien-rejouer");

            const pourcentageDecouverte = <?= $pourcentageDecouverte; ?>;

            // Affiche automatiquement la popUp si le pourcentage est inférieur à 15 %
            if (pourcentageDecouverte < 15) {
                popup.classList.add("active");
                overlay.classList.add("active");
            }

            // Bouton pour rester sur la page
            stayButton.addEventListener("click", () => {
                popup.classList.remove("active");
                overlay.classList.remove("active");
            });

            // Bouton pour rejouer
            replayButton.addEventListener("click", () => {
                window.location.href = "./index.php?ctrl=historyGame";
            });

            // Fermer la pop-up en cliquant sur l'overlay (en dehors de la popUp)
            overlay.addEventListener("click", () => {
                popup.classList.remove("active");
                overlay.classList.remove("active");
            });
        });
    </script>
</body>
</html>
