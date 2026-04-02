<?php
require_once(__DIR__.'/../model/dao.class.php');
require_once(__DIR__.'/../model/gamemode.class.php');
require_once(__DIR__.'/../model/difficulty.class.php');
require_once(__DIR__.'/../model/gamemodeName.enum.php');
require_once(__DIR__.'/../model/difficultyName.enum.php');

// Affiche un texte avec des couleurs ANSI dans le shell
function printCol(string $text, string $col = 'red') {
    switch ($col) {
        case 'red':
            print("\e[1;4;31m");
            break;
        case 'green':
            print("\e[1;32m");
            break;
        default:
            break;
    }
    print($text."\e[0m");
}

// Affiche "OK en vert"
function OK() {
    printCol("OK\n",'green');
}

// Test du constructeur par défaut
function testConstructorDefault() {
    print("Test du constructeur par défaut : ");
    $gamemode = new Gamemode();
    if ($gamemode->getGamemodeName() != GamemodeName::story->value) {
        throw new Exception("Le nom du mode de jeu par défaut est incorrect.");
    }
    if ($gamemode->getDifficulty()->getLabel() != DifficultyName::easy->value) {
        throw new Exception("La difficulté par défaut est incorrecte.");
    }
    OK();
}

// Test du constructeur avec paramètres spécifiques
function testConstructorWithParams() {
    print("Test du constructeur avec paramètres : ");
    $gamemode = new Gamemode(GamemodeName::story->value, DifficultyName::normal->value);
    if ($gamemode->getGamemodeName() != GamemodeName::story->value) {
        throw new Exception("Le mode de jeu spécifié est incorrect.");
    }
    if ($gamemode->getDifficulty()->getLabel() != DifficultyName::normal->value) {
        throw new Exception("La difficulté spécifiée est incorrecte.");
    }
    OK();
}

// Test de la méthode fromId
function testFromId() {
    print("Test de la méthode fromId : ");
    $gamemode = Gamemode::fromId(-1); // test profile Id
    if (is_null($gamemode)) {
        throw new Exception("Aucun gamemode trouvé avec l'ID spécifié.");
    }
    OK();
}

// Test de la méthode setDifficulty
function testSetDifficulty() {
    print("Test de la méthode setDifficulty : ");
    $gamemode = new Gamemode(GamemodeName::story->value, DifficultyName::easy->value);
    $gamemode->setDifficulty("challenge", DifficultyName::hard->value, 120, 10, 5);
    if ($gamemode->getDifficulty()->getLabel() != DifficultyName::hard->value) {
        throw new Exception("La difficulté n'a pas été mise à jour correctement.");
    }
    OK();
}

// Test du setter setGamemode avec un mode de jeu invalide
function testSetGamemodeInvalid() {
    print("Test du setter setGamemode avec un mode de jeu invalide : ");
    try {
        $gamemode = new Gamemode(GamemodeName::story->value, DifficultyName::easy->value);
        $gamemode->setGamemode("invalidMode");
        throw new Exception("Un mode de jeu invalide n'a pas généré d'exception.");
    } catch (Exception $e) {
        OK();
    }
}

// Appel des tests
try {
    testConstructorDefault();
    testConstructorWithParams();
    testSetDifficulty();
    testSetGamemodeInvalid();
    testFromId();
} catch (Exception $e) {
    printCol("\nLe test a échoué avec l'erreur suivante :\n", 'red');
    exit($e->getMessage()."\n");
}
?>
