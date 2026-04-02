<?php
if (!isset($error)) {
    $errorMessage = "<h2 style='display: none;'></h2>";
}else{
    $errorMessage = "<h2 style='color: #EC2626;'>$error</h2>";
}
?>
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
    <!-- Script pour gérer le bouton d'affichage du mot de passe-->
    <script src="assets/script/affichageMDP.js" defer></script>
    <!-- Script pour gérer la vérification du mot de passe et du mail -->
    <script src="assets/script/verifModifElements.js" defer></script>
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le menu de sélection du thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
    <!-- Script pour gérer le bouton suprimmer account -->
    <script src="assets/script/deleteAccount.js" defer></script>
</head>
<body class="loading">
<?php include("header.view.php"); ?>
<?php include("deleteAccount.view.php"); ?>
<main class="accountSettings">
    <div class="conteneurTitre">
        <a class="lienRetour" href="?ctrl=home">
            <img src="assets/img/arrow-left.svg"/>
            <p>Accueil</p>
        </a>
        <h1>Param&egrave;tres</h1>
    </div>
    <section id="avatarEtUtilisateur">
        <img src="assets/img/avatarFond.svg" />
        <h1><?= $name ?></h1>
    </section>
    <form id="formulaire" action="?ctrl=accountSettings" method="post">
        <h2>Param&egrave;tres :</h2>
        <div class="fieldsetsContainer">
            <fieldset>
                <legend>Nom d'utilisateur</legend>
                <input type="text" name="pseudo" id="pseudo" placeholder="Votre nouveau nom d'utilisateur"/>
            </fieldset>
            <div class="fieldsetWithFeedback">
                <fieldset>
                    <legend>Adresse e-mail</legend>
                    <input type="text" name="email" id="email" placeholder="Votre.Nouvelle@Adresse.Email"/>
                </fieldset>
                <div id="retourEmail"></div>
            </div>
            <div class="passwordContainer">
                <fieldset>
                    <legend>Mot de passe</legend>
                    <input type="password" name="oldPassword" id="motDePassePrincipale" placeholder="Ancien mot de passe"/>
                    <button class="eyeButton" type="button">
                        <svg class="eye" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <title>Oeil</title>
                            <path fill-rule="evenodd" d="M12 7.5c2.95 0 5.95 1.64 9 4.91a64.1 64.1 0 0 1-1.39 1.3c-.2.18-.69.57-1.46 1.18-.78.6-1.4 1.03-1.9 1.26-.47.22-1.1.47-1.9.72-.79.25-1.57.38-2.35.38a8.14 8.14 0 0 1-5.06-1.52A23.5 23.5 0 0 1 3 12.37 27.22 27.22 0 0 1 7.64 8.7C9 7.9 10.44 7.5 12 7.5zm-2.67 7.25c.75.67 1.64 1 2.67 1a3.8 3.8 0 0 0 2.65-1 3.1 3.1 0 0 0 0-4.75A3.8 3.8 0 0 0 12 9a3.8 3.8 0 0 0-2.65 1 3.1 3.1 0 0 0-.02 4.75zm2.67-3.5c0 .32.13.6.39.8.26.22.6.32 1 .32.28 0 .57-.08.86-.24v.24c0 .52-.22.97-.65 1.33a2.4 2.4 0 0 1-1.6.55 2.4 2.4 0 0 1-1.6-.55 1.68 1.68 0 0 1 0-2.65 2.4 2.4 0 0 1 1.6-.55h.35c-.23.24-.35.48-.35.74z" clip-rule="evenodd"/>
                        </svg>
                        <svg class="eye barred" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" style="display:none;">
                            <title>Oeil barré</title>
                            <path fill-rule="evenodd" d="M4.81 20.56 19.66 5.71 18.6 4.65 3.75 19.5l1.06 1.06Z" clip-rule="evenodd"/>
                            <path fill-rule="evenodd" d="M12 7.5c2.95 0 5.95 1.64 9 4.91-.72.69-1.19 1.12-1.39 1.3-.2.18-.69.57-1.46 1.18-.78.6-1.4 1.03-1.9 1.26-.47.22-1.1.47-1.9.72-.79.25-1.57.38-2.35.38a8.14 8.14 0 0 1-5.06-1.52A23.5 23.5 0 0 1 3 12.37 27.22 27.22 0 0 1 7.64 8.7C9 7.9 10.44 7.5 12 7.5Zm-2.67 7.25c.75.67 1.64 1 2.67 1a3.8 3.8 0 0 0 2.65-1 3.1 3.1 0 0 0 0-4.75A3.8 3.8 0 0 0 12 9a3.8 3.8 0 0 0-2.65 1 3.1 3.1 0 0 0-.02 4.75Zm2.67-3.5c0 .32.13.6.39.8.26.22.6.32 1 .32.28 0 .57-.08.86-.24v.24c0 .52-.22.97-.65 1.33a2.4 2.4 0 0 1-1.6.55 2.4 2.4 0 0 1-1.6-.55 1.68 1.68 0 0 1 0-2.65 2.4 2.4 0 0 1 1.6-.55h.35c-.23.24-.35.48-.35.74Z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </fieldset>
                <?= $errorMessage ?>
                <fieldset>
                    <input type="password" name="newPassword" id="motDePasseSecondaire" placeholder="Nouveau mot de passe"/>
                    <button class="eyeButton" type="button">
                        <svg class="eye" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <title>Oeil</title>
                            <path fill-rule="evenodd" d="M12 7.5c2.95 0 5.95 1.64 9 4.91a64.1 64.1 0 0 1-1.39 1.3c-.2.18-.69.57-1.46 1.18-.78.6-1.4 1.03-1.9 1.26-.47.22-1.1.47-1.9.72-.79.25-1.57.38-2.35.38a8.14 8.14 0 0 1-5.06-1.52A23.5 23.5 0 0 1 3 12.37 27.22 27.22 0 0 1 7.64 8.7C9 7.9 10.44 7.5 12 7.5zm-2.67 7.25c.75.67 1.64 1 2.67 1a3.8 3.8 0 0 0 2.65-1 3.1 3.1 0 0 0 0-4.75A3.8 3.8 0 0 0 12 9a3.8 3.8 0 0 0-2.65 1 3.1 3.1 0 0 0-.02 4.75zm2.67-3.5c0 .32.13.6.39.8.26.22.6.32 1 .32.28 0 .57-.08.86-.24v.24c0 .52-.22.97-.65 1.33a2.4 2.4 0 0 1-1.6.55 2.4 2.4 0 0 1-1.6-.55 1.68 1.68 0 0 1 0-2.65 2.4 2.4 0 0 1 1.6-.55h.35c-.23.24-.35.48-.35.74z" clip-rule="evenodd"/>
                        </svg>
                        <svg class="eye barred" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" style="display:none;">
                            <title>Oeil barré</title>
                            <path fill-rule="evenodd" d="M4.81 20.56 19.66 5.71 18.6 4.65 3.75 19.5l1.06 1.06Z" clip-rule="evenodd"/>
                            <path fill-rule="evenodd" d="M12 7.5c2.95 0 5.95 1.64 9 4.91-.72.69-1.19 1.12-1.39 1.3-.2.18-.69.57-1.46 1.18-.78.6-1.4 1.03-1.9 1.26-.47.22-1.1.47-1.9.72-.79.25-1.57.38-2.35.38a8.14 8.14 0 0 1-5.06-1.52A23.5 23.5 0 0 1 3 12.37 27.22 27.22 0 0 1 7.64 8.7C9 7.9 10.44 7.5 12 7.5Zm-2.67 7.25c.75.67 1.64 1 2.67 1a3.8 3.8 0 0 0 2.65-1 3.1 3.1 0 0 0 0-4.75A3.8 3.8 0 0 0 12 9a3.8 3.8 0 0 0-2.65 1 3.1 3.1 0 0 0-.02 4.75Zm2.67-3.5c0 .32.13.6.39.8.26.22.6.32 1 .32.28 0 .57-.08.86-.24v.24c0 .52-.22.97-.65 1.33a2.4 2.4 0 0 1-1.6.55 2.4 2.4 0 0 1-1.6-.55 1.68 1.68 0 0 1 0-2.65 2.4 2.4 0 0 1 1.6-.55h.35c-.23.24-.35.48-.35.74Z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </fieldset>
                <div class="retour" id="retourMotDePasse"></div>
            </div>
        </div>
    </form>
    <section>
        <button id="btnValider" form="formulaire" type="submit">Valider</button>
        <button id="btnReset" form="formulaire" type="reset">Annuler</button>
    </section>
    <div class="conteneurTitre">
        <button id="btnSupprimer">Supprimer mon compte</button>
    </div>
</main>
<?php include("./view/footer.html"); ?>
</body>
</html>
