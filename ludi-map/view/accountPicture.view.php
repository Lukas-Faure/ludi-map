<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Kylian METAYER Thomas REYMOND Antonin LIZZI Johan LEFOL Lukas FAURE Valentin WOUTERS">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludi-Map</title>
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <link rel="stylesheet" href="assets/style/style.css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le menu de sélection du thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Script pour gérer le choix des cosmétiques -->
    <script src="assets/script/choixCosmetiques.js" ></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
</head>
<body class="loading">
<?php include("header.view.php"); ?>
<main class="accountPicture">
    <section id="avatarEtUtilisateur">
        <img src="assets/img/avatarFond.svg" />
        <h1><?= $name ?></h1>
    </section>
    <form id="formulaire" action="?ctrl=accountPicture">
        <article>
            <h2>Choix de l’avatar :</h2>
            <div>
                    <label class="bouton-avatar">
                    <input type="radio" name="avatar" value="0" id="a0" required> <!--checked-->
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
                <label class="bouton-avatar">
                    <input type="radio" name="avatar" value="1" id="a1">
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
                <label class="bouton-avatar">
                    <input type="radio" name="avatar" value="2" id="a2">
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
                <label class="bouton-avatar">
                    <input type="radio" name="avatar" value="3" id="a3">
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
            </div>
        </article>
        <article>
            <h2>Choix de la décoration :</h2>
            <div>
                <label class="bouton-decoration">
                    <input type="radio" name="decoration" value="0" id="d0" required> <!--checked-->
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
                <label class="bouton-decoration">
                    <input type="radio" name="decoration" value="1" id="d1">
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
                <label class="bouton-decoration">
                    <input type="radio" name="decoration" value="2" id="d2">
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
                <label class="bouton-decoration">
                    <input type="radio" name="decoration" value="3" id="d3">
                    <img class="cellule" src="assets/img/avatarFond.svg" />
                </label>
            </div>
        </article>
    </form>
    <section>
        <button id="btnValider" form="formulaire" type="submit">Valider</button>
        <button id="btnReset" form="formulaire" type="reset" onclick="reset()">Annuler</button>
    </section>
</main>
<?php include("./view/footer.html"); ?>
</body>
</html>
