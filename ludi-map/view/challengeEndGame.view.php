<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="./assets/style/style.css" rel="stylesheet" type="text/css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
</head>
<body class="challengeEndGame">
    <main class="main">
        <div class="result-header">
            <h1 class="result-title">Résultat</h1>
        </div>
        
        <section class="score-section">
            <div class="circle-container">
                <div class="circle" style="background-image: url('./assets/img/<?php echo $nomMedaille; ?>-medal.png');"></div>
            </div>
            <p class="score-text">Vous avez obtenue la <strong>médaille <?= $nomMedaille ?></strong></p>
            <?php if ($nomProchaineMedaille !== null): ?>
                <p class="score-text">
                    Vous êtes à <strong><?= $pointsRestantProchaineMedaille ?> points</strong> 
                    de la médaille <?= $nomProchaineMedaille ?>
                </p>
            <?php endif; ?>
            <h2 class="total-points"><?= $scoreTotal ?> points au total</h2>
            <?php if ($oldLevel != $newLevel): ?>
                <p class="score-text">
                    Vous êtes passé du niveau <strong><?= $oldLevel ?></strong> 
                    au niveau <strong><?= $newLevel ?></strong>.
                </p>
            <?php else: ?>
                <p class="score-text">
                    Vous êtes resté au niveau <strong><?= $oldLevel ?></strong>.
                </p>
            <?php endif; ?>

            <p class="average-distance">
                Vos estimations étaient en moyenne à 
                <?php 
                    if ($distanceMoyenne < 1) {
                        echo number_format($distanceMoyenne * 1000, 2) . ' m'; 
                    } else {
                        echo number_format($distanceMoyenne, 2) . ' km'; 
                    }
                ?> 
                des endroits corrects.
            </p>

        </section>
        
        <section class="buttons-section">
            <a class="main-button"  href="./index.php?ctrl=home">Menu principal</a>
            <form action="./index.php?ctrl=challengeGame" method="POST" style="display: inline;">
                <input type="hidden" name="difficulty" value="<?= $difficultyName ?>">
                <input type="hidden" name="nbLieux" value="<?= $nbPoints ?>">
                <input type="hidden" name="temps" value="<?= $temps ?>">
                <input type="hidden" name="size" value="<?= $tailleCarteATrouver ?>">
                <input type="hidden" name="location" value="<?= $departementName ?>">
                <button class="main-button">Rejouer</button>
            </form>
        </section>
        
        <section class="details-section">
            <a href="#" class="details-link">Voir les résultats en détails</a>
            <a href="#" class="details-arrow" id="toggleDetails"><i class="fa-solid fa-chevron-down"></i></a>
        </section>

        <!-- Section cachée -->
        <section class="additional-info" id="additionalInfo">
            <p class="title-more-info">Voici plus d'informations sur votre partie : </p>
            <p class="resultInfo">
                <span class="label">Temps de jeu :</span>
                <span class="value"><?php 
                    if ($minutesJeuTotal > 0) {
                        echo "<span class='value'>{$minutesJeuTotal} min {$minutesMoyenne} sec</span>";
                    } else {
                        echo "<span class='value'>{$secondsJeuTotal} sec</span>";
                    } 
                ?></span>
            </p>
            <p class="resultInfo">
                <span class="label">Temps moyen par monument :</span>
                <span class="value"><?php 
                    if ($minutesMoyenne > 0) {
                        echo "<span class='value'>{$minutesMoyenne} min {$secondsMoyenne} sec</span>";
                    } else {
                        echo "<span class='value'>{$secondsMoyenne} sec</span>";
                    } 
                ?></span>
            </p>
            <p class="resultInfo">
                <span class="label">Nombre de réponses données :</span>
                <span class="value"><?= $nbPointsCorrects ?></span>
            </p>
            <p class="resultInfo">
                <span class="label">Nombre de monuments trouvés :</span>
                <span class="value"><?= $nbPointsTrouve ?></span>
            </p>
            <p class="resultInfo">
                <span class="label">Score moyen par monument :</span>
                <span class="value">
                    <?php 
                    if(number_format($scoreMoyen, 0) == 1) {
                        echo number_format($scoreMoyen, 0) . ' point';
                    } else {
                        echo number_format($scoreMoyen, 0) . ' points';
                    }
                    ?></span>
            </p>
            <p class="resultInfo">
                <span class="label">Pourcentage de succès :</span>
                <span class="value"><?= number_format($pourcentageDecouverte*100, 2) ?>%</span>
            </p>
            <p class="resultInfo">
                <span class="label">Médaille :</span>
                <span class="value"><?= $nomMedaille ?></span>
            </p>
            <p class="resultInfo">
                <span class="label">Estimation moyenne :</span>
                <span class="value">
                    <?php 
                        if ($distanceMoyenne < 1) {
                            echo number_format($distanceMoyenne * 1000, 2) . ' m'; 
                        } else {
                            echo number_format($distanceMoyenne, 2) . ' km'; 
                        }
                    ?>
                </span>
            </p>
        </section>



    </main>

    <script>
        // Cacher la section au départ
        const additionalInfo = document.getElementById("additionalInfo");
        const toggleDetailsButton = document.getElementById("toggleDetails");
        const detailsLink = document.querySelector('.details-link');

        // Ajouter un événement de clic sur la flèche
        toggleDetailsButton.addEventListener("click", function () {
            toggleDetails();
            scrollToSecondResultInfo();
        });

        // Ajouter un événement de clic sur le lien "Voir les résultats en détails"
        detailsLink.addEventListener("click", function(event) {
            event.preventDefault();
            toggleDetails();
            scrollToSecondResultInfo();
        });

        function toggleDetails() {
            // Alterner la classe 'show'
            additionalInfo.classList.toggle("show");

            // Modifier la flèche
            if (additionalInfo.classList.contains("show")) {
                toggleDetailsButton.innerHTML = '<i class="fa-solid fa-chevron-up"></i>';
            } else {
                toggleDetailsButton.innerHTML = '<i class="fa-solid fa-chevron-down"></i>';
            }
        }

        function scrollToSecondResultInfo() {
            // Faire défiler la page jusqu'au deuxième .resultInfo
            setTimeout(() => {
                const secondResultInfo = document.querySelectorAll(".resultInfo")[1];
                if (secondResultInfo) {
                    secondResultInfo.scrollIntoView({ behavior: "smooth", block: "start" });
                }
            }, 1);
        }

    </script>

</body>
</html>
