<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludi-Map</title>
    <link rel="icon" href="assets/img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style/style.css">
    <!-- Script pour gérer le thème -->
    <script src="assets/script/theme.js" defer></script>
    <!-- Script pour positionner le menu de sélection du thème -->
    <script src="assets/script/themePosition.js" defer></script>
    <!-- Script pour gérer le choix de la difficulté -->
    <script src="assets/script/difficultyChoice.js" defer></script>
    <!-- Scripts pour gérer et positionner le menu de sélection de la zone géographique -->
    <script src="assets/script/selectGeoArea.js" defer></script>
    <script src="assets/script/selectGeoAreaPosition.js" defer></script>
    <!-- Script pour positionner le texte en dessous des sliders -->
    <script src="assets/script/sliderTextPosition.js" defer></script>
    <!-- Lorsque tous les scripts de positionnement se sont exécutés, affichage de la page -->
    <script src="assets/script/loadingFinished.js" defer></script>
</head>
<body class="loading">
<?php include("header.view.php"); ?>
<main id="challengeSettings">
    <div class="conteneurTitre">
        <a class="lienRetour" href="?ctrl=gamemode">
            <img src="assets/img/arrow-left.svg" alt="<-"/>
            <p>Mode de jeu</p>
        </a>
        <h1>Challenge</h1>
    </div>
    <div class="conteneur">
        <section id="regleJeu">
            <svg height="200px" width="200px" fill="white" stroke="white" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 511.999 511.999" xml:space="preserve">
                <g id="SVGRepo_bgCarrier" stroke="currentcolor" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <g>
                        <g>
                            <path stroke="currentcolor" d="M430.163,77.016c0-40.429-32.892-73.32-73.32-73.32H240.78c-5.289,0-9.575,4.286-9.575,9.575s4.286,9.575,9.575,9.575 h116.063c29.869,0,54.17,24.3,54.17,54.17c0,29.866-24.293,54.164-54.17,54.17H139.796c0.919-0.839,1.818-1.7,2.694-2.584 c13.491-13.615,21.266-32.414,21.266-51.587c0-20.045-8.544-39.648-23.128-53.374c-0.28-0.263-0.546-0.537-0.83-0.797h56.304 c5.289,0,9.575-4.286,9.575-9.575s-4.286-9.575-9.575-9.575c0,0-105.664,0-105.665,0c-31.931,0-60.842,16.32-77.341,43.658 c-16.498,27.337-17.463,60.524-2.581,88.774l118.798,225.535H95.277c-40.428,0-73.32,32.891-73.32,73.32s32.892,73.32,73.32,73.32 c0.027,0,0.052-0.001,0.078-0.001h247.609c5.289,0,9.575-4.286,9.575-9.575s-4.287-9.573-9.576-9.573c0,0-195.544,0-195.559,0 c1.764,0,6.043-5.742,7.172-6.989c17.747-19.618,25.167-48.132,18.443-73.982c-2.737-10.522-8.091-19.987-13.121-29.534 L27.455,127.206C15.728,104.945,16.489,78.792,29.49,57.25c13.001-21.543,35.785-34.403,60.947-34.403 c29.869,0,54.17,24.3,54.17,54.17c0,29.87-24.3,54.17-54.17,54.17c-5.289,0-9.575,4.286-9.575,9.576 c0,5.289,4.286,9.575,9.575,9.575h260.695l31.745,58.803c2.512,4.654,8.318,6.387,12.973,3.877 c4.655-2.512,6.389-8.321,3.877-12.973l-27.693-51.301C405.196,141.729,430.163,112.238,430.163,77.016z M150.812,402.714 c3.922,8.533,5.779,17.635,5.584,26.694c-0.706,32.866-28.393,59.744-61.136,59.744c-29.861-0.006-54.154-24.304-54.154-54.168 c0-29.869,24.3-54.17,54.17-54.17h44.118C143.215,388.065,147.442,395.241,150.812,402.714z">
                            </path>
                        </g>
                    </g>
                    <g>
                        <g>
                            <path stroke="currentcolor" d="M502.27,389.999l-78.422-145.272c-2.514-4.655-8.322-6.389-12.973-3.877c-4.655,2.512-6.389,8.321-3.877,12.973 l78.423,145.272c10.313,19.103,9.829,41.639-1.293,60.283c-11.123,18.645-30.724,29.776-52.434,29.776h-44.048 c-5.289,0-9.575,4.286-9.575,9.575s4.286,9.575,9.575,9.575h44.048c28.519,0,54.269-14.622,68.88-39.114 C515.184,444.697,515.818,415.093,502.27,389.999z"></path>
                        </g>
                    </g>
                </g>
                <text x="150" y="250">Règles</text>
                <text x="200" y="305">du</text>
                <text x="250" y="350">jeu</text>
            </svg>
            <ul>
                <li><strong>Objectif :</strong> Trouver l'emplacement du monument ciblé par la mini-carte située en bas à droite de l'écran.</li>
                <li><strong>Carte principale :</strong> Une carte de l'État-Major de 1852 occupe la totalité de votre écran. Cliquez dessus à l'endroit où vous pensez que le monument se trouve.</li>
                <li><strong>Précision :</strong> Plus votre clic est proche de l'emplacement réel du monument, plus vous gagnez de points.</li>
                <li><strong>Temps :</strong> Un chronomètre est activé, et votre objectif est d'être le plus rapide et précis possible.</li>
                <li><strong>Challenge :</strong> Le but est d'obtenir la meilleure précision possible dans le temps imparti, sur l'ensemble des monuments.</li>
                <li><strong>Astuce :</strong> Analyser rapidement les détails visibles sur la mini-carte pour vous repérer sur la carte principale.</li>
            </ul>

        </section>
        <form id="parametres" action="?ctrl=challengeGame" method="post">
            <div>
                <div class="difficulte">
                    <h2>Difficulté</h2>
                    <div>
                        <div class="predefini">
                            <label class="button">
                                <input type="radio" name="difficulty" value=<?= DifficultyName::easy->value ?> id="<?= DifficultyName::easy->value ?>" <?php if ($difficulty == DifficultyName::easy->value):?> checked <?php endif ?>>
                                <p class="emoji" style="bottom: -5px; position: relative;">🪨</p>
                                <p class="texte">FACILE</p>
                            </label>
                            <label class="button">
                                <input type="radio" name="difficulty" value=<?= DifficultyName::normal->value ?> id="<?= DifficultyName::normal->value ?>" <?php if ($difficulty == DifficultyName::normal->value):?> checked <?php endif ?>>
                                <p class="emoji">⛰️</p>
                                <p class="texte">MOYEN</p>
                            </label>
                            <label class="button">
                                <input type="radio" name="difficulty" value=<?= DifficultyName::hard->value ?> id="<?= DifficultyName::hard->value ?>" <?php if ($difficulty == DifficultyName::hard->value):?> checked <?php endif ?>>
                                <p class="emoji">🏔️</p>
                                <p class="texte">DIFFICILE</p>
                            </label>
                        </div>
                        <hr>
                        <label class="button">
                            <input type="radio" name="difficulty" value=<?= DifficultyName::custom->value ?> id="personalise" <?php if ($difficulty == DifficultyName::custom->value):?> checked <?php endif ?>>
                            <img class="emojiSVG" src="assets/img/montagne.svg" alt="émoji d'une montagne en pointillé"/>
                            <p class="texte">PERSONNALISÉ</p>
                        </label>
                    </div>
                </div>
                <div class="zoneGeographique">
                    <h3>Zone géographique</h3>
                    <div>
                        <div class="departement">
                            <select name="location" id="departement">
                                <?php foreach ($options as $option): ?>
                                <option value="<?= $option ?>" <?php if ($option == $departement): ?> selected <?php endif ?>><?= $option ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="perso <?php if ($difficulty != DifficultyName::custom->value): ?> masquer <?php endif ?>">
                    <div class="taille">
                        <h3>Niveau de zoom</h3>
                        <div class="liste">
                            <label class="button" id="grand">
                                <input id="grandi" type="radio" name="size" value="<?= DifficultyDetail::easy->value ?>" <?php if ($details == DifficultyDetail::easy->value): ?> checked <?php endif ?>>
                                <img class="emojiSVG" src="assets/img/galaxy.png" alt="galaxie">
                                <p class="texte">GRANDE</p>
                            </label>
                            <label class="button" id="moyen">
                                <input id="moyeni" type="radio" name="size" value="<?= DifficultyDetail::normal->value ?>" <?php if ($details == DifficultyDetail::normal->value): ?> checked <?php endif ?>>
                                <p class="emoji">🌍</p>
                                <p class="texte">MOYENNE</p>
                            </label>
                            <label class="button" id="petit">
                                <input id="petiti" type="radio" name="size" value="<?= DifficultyDetail::hard->value ?>" <?php if ($details == DifficultyDetail::hard->value): ?> checked <?php endif ?>>
                                <p class="emoji">⛪</p>
                                <p class="texte">PETITE</p>
                            </label>
                        </div>
                    </div>
                    <div class="temps">
                        <h3>Temps par point</h3>
                        <div>
                            <div>
                                <p>🕐</p>
                                <input id="sliderTemps" name="temps" class="slider" value="<?= $timer ?>" max="<?= $tempsMax ?>" min="<?= $tempsMin ?>" step="<?= $stepTimer ?>" type="range" >
                            </div>
                            <p id="sliderTempsValeur"></p>
                        </div>
                    </div>
                    <div class="nbLieux">
                        <h3>Nombre de lieux</h3>
                        <div>
                            <div>
                                <p>📍</p>
                                <input id="sliderLieux" name="nbLieux" class="slider" value="<?= $nbPoints ?>" max="<?= $pointMax ?>" min="<?= $pointMin ?>" type="range" >
                            </div>
                            <p id="sliderLieuxValeur"></p>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit">Commencer</button>
        </form>
    </div>
    <div></div>
</main>
<?php include("footer.html") ?>
<script>
    const difficultiesName = <?= json_encode($difficultiesName);  ?>;

    const tempsMax = <?= $tempsMax ?>;
    const timeUnit = <?= json_encode($timeUnit); ?>;
    const pointUnit = <?= json_encode($pointUnit); ?>;

    // Map des paramètres de difficulté concernant le timer
    const difficultyMap = <?= json_encode($difficultyMap); ?>;

    // Ajouter le parametre tailleId à chaque difficulte
    const tailleIdMap = {
        '<?= DifficultyName::easy->value ?>': 'grand',
        '<?= DifficultyName::normal->value ?>': 'moyen',
        '<?= DifficultyName::hard->value ?>': 'petit'
    };

    Object.keys(difficultyMap).forEach(difficulty => {
        // Ajouter le paramètre tailleId directement en utilisant le tableau associatif
        difficultyMap[difficulty].tailleId = tailleIdMap[difficulty];
    });
</script>
</body>
</html>
