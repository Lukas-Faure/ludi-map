<?php
if (!isset($error)) {
    $error = "Erreur inconnue";
}
if (!isset($errorCode)) {
    $errorCode ="404";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Kylian METAYER Thomas REYMOND Antonin LIZZI Johan LEFOL Lukas FAURE Valentin WOUTERS">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERROR - Ludi-Map</title>
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style/style.css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le menu de sélection du thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
</head>
<body class="loading">
<?php include("header.view.php"); ?>
<main class="errorPage">
<!--    From Uiverse.io by imtausef-->
    <h2><?= $error ?></h2>
    <div class="main_wrapper">
        <div class="main">
            <div class="antenna">
                <div class="antenna_shadow"></div>
                <div class="a1"></div>
                <div class="a1d"></div>
                <div class="a2"></div>
                <div class="a2d"></div>
                <div class="a_base"></div>
            </div>
            <div class="tv">
                <div class="cruve">
                    <svg
                        xml:space="preserve"
                        viewBox="0 0 189.929 189.929"
                        xmlns:xlink="http://www.w3.org/1999/xlink"
                        xmlns="http://www.w3.org/2000/svg"
                        class="curve_svg"
                    >
          <path
              d="M70.343,70.343c-30.554,30.553-44.806,72.7-39.102,115.635l-29.738,3.951C-5.442,137.659,11.917,86.34,49.129,49.13
        C86.34,11.918,137.664-5.445,189.928,1.502l-3.95,29.738C143.041,25.54,100.895,39.789,70.343,70.343z"
          ></path>
        </svg>
                </div>
                <div class="display_div">
                    <div class="screen_out">
                        <div class="screen_out1">
                            <div class="screen" style="background: url('https://httpcats.com/<?=$errorCode?>.jpg'); background-repeat: round; background-position: center; background-size: cover">
                            </div>

                        </div>
                    </div>
                </div>
                <div class="lines">
                    <div class="line1"></div>
                    <div class="line2"></div>
                    <div class="line3"></div>
                </div>
                <div class="buttons_div">
                    <div class="b1"><div></div></div>
                    <div class="b2"></div>
                    <div class="speakers">
                        <div class="g1">
                            <div class="g11"></div>
                            <div class="g12"></div>
                            <div class="g13"></div>
                        </div>
                        <div class="g"></div>
                        <div class="g"></div>
                    </div>
                </div>
            </div>
            <div class="bottom">
                <div class="base1"></div>
                <div class="base2"></div>
                <div class="base3"></div>
            </div>
        </div>
        <div class="text_404">
            <div class="text_4041"><?=str_split($errorCode, 1)[0]?></div>
            <div class="text_4042"><?=str_split($errorCode, 1)[1]?></div>
            <div class="text_4043"><?=str_split($errorCode, 1)[2]?></div>
        </div>
    </div>
</main>
<?php include("footer.html"); ?>
</body>
</html>
