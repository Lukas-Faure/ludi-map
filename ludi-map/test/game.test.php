<?php
require_once(__DIR__.'/../model/game.class.php');
require_once(__DIR__.'/../model/gamemode.class.php');
require_once(__DIR__.'/../model/monument.class.php');
require_once(__DIR__.'/../model/difficulty.class.php');
require_once(__DIR__.'/../model/dao.class.php');
require_once(__DIR__.'/../model/difficulty.enum.php');


// Function to print colored text in the terminal
function printCol(string $text, string $col = 'red') {
    switch ($col) {
        case 'red':
            print("\e[1;4;31m");
            break;
        case 'green':
            print("\e[1;32m");
            break;
    }
    print($text . "\e[0m");
}

// Function to print "OK" in green
function OK() {
    printCol("OK\n", 'green');
}

// Test fromGame method
function testFromGame() {
    print("Test fromGame method: ");
    $originalGame = new Game();
    $originalGame->setScore(100);
    $originalGame->setMonuments([1, 2, 3]);
    $originalGame->endTurn(0.8, 20);
    
    $copyGame = Game::fromGame($originalGame->getMonuments(), $originalGame->getI());
    
    if ($originalGame->getMonuments() !== $copyGame->getMonuments() ||
        $originalGame->getI() !== $copyGame->getI()) {
        throw new Exception("Game properties do not match.");
    }
    OK();
}

// Test fromAttributes method
function testFromAttributes() {
    print("Test fromAttributes method: ");
    $score = 50;
    $i = 1;
    $monuments = [1, 2, 3];
    $found = [['id' => 1, 'precision' => 0.9, 'timer' => 30, 'score' => 10]];
    
    $game = Game::fromAttributes($score, $i, $monuments, $found);
    
    if ($score !== $game->getScore() || $monuments !== $game->getMonuments() || $found !== $game->getFound()) {
        throw new Exception("Attributes do not match.");
    }
    OK();
}

// Test fromGameMode method
function testFromGameMode() {
    print("Test fromGameMode method: ");
    
    $gameMode = new Gamemode();
    $gameMode->setDifficulty(GamemodeName::challenge->value, DifficultyName::hard->value);
    
    $game = Game::fromGameMode($gameMode); 
    $game->selectMonuments(DifficultyPoint::hard->value);
    
    if (count($game->getMonuments()) !== DifficultyPoint::hard->value) {
        throw new Exception("Number of monuments does not match.");
    }
    OK();
}

// Test endTurn method
function testEndTurn() {
    print("Test endTurn method: ");
    $game = new Game();
    $game->setMonuments([-1]);
    $game->endTurn(0.8, 20);
    
    if (count($game->getFound()) !== 1 || $game->getScore() <= 0) {
        throw new Exception("End turn failed.");
    }
    OK();
}

// Test saveEndgame method
function testSaveEndgame() {
    print("Test saveEndgame method: ");
    
    $daoReader = DAO::getReader();
    $daoWriter = DAO::getWriter();
    
    $query = $daoWriter->prepare('DELETE FROM trouve WHERE "idJoueur" = -1');
    $query->execute();

    $game = new Game();
    $game->selectMonuments(1);
    $game->endTurn(0.8, 20);

    $foundArray[] = ['idMonument' => -1, 'precision' => 1, 'temps' => 60, 'score' => 2500];

    $game->saveEndgame(-1, $foundArray);

    $query = $daoReader->prepare('SELECT * FROM trouve WHERE "idJoueur" = -1');
    $query->execute();
    $res = $query->fetchAll();

    if (count($res) != 1) {
        throw new Exception("saveEndgame failed");
    }

    $query = $daoWriter->prepare('DELETE FROM trouve WHERE "idJoueur" = -1');
    $query->execute();

    OK();
}

// Test selectMonuments method
function testSelectMonuments() {
    print("Test selectMonuments method: ");
    $game = new Game();
    $game->selectMonuments(3);
    
    if (count($game->getMonuments()) !== 3) {
        throw new Exception("Number of selected monuments does not match.");
    }
    OK();
}

// Test addScore method
function testAddScore() {
    print("Test addScore method: ");
    $game = new Game();
    $game->addScore(10);
    
    if ($game->getScore() !== 10) {
        throw new Exception("Score was not added correctly.");
    }
    OK();
}

// Test setScore method
function testSetScore() {
    print("Test setScore method: ");
    $game = new Game();
    $game->setScore(50);
    
    if ($game->getScore() !== 50) {
        throw new Exception("Score was not set correctly.");
    }
    OK();
}

// Test getMonumentId method
function testGetMonumentId() {
    print("Test getMonumentId method: ");
    $game = new Game();
    $game->setMonuments([1, 2]);
    
    if (!is_int($game->getMonumentId()) || $game->getMonumentId() != 1) {
        throw new Exception("Monument ID is not an integer.");
    }
    OK();
}

// Test getMonument method
function testGetMonument() {
    print("Test getMonument method: ");
    $game = new Game();
    $game->setMonuments([1, 2]);
    
    if (!($game->getMonument() instanceof Monument)) {
        throw new Exception("Monument is not an instance of Monument class.");
    }
    OK();
}

// Test getMonumentCoords method
function testGetMonumentCoords() {
    print("Test getMonumentCoords method: ");
    $game = new Game();
    $game->selectMonuments(1);
    
    $coords = $game->getMonumentCoords();
    
    if (!isset($coords['latitude']) || !isset($coords['longitude'])) {
        throw new Exception("Coordinates do not have latitude or longitude.");
    }
    OK();
}

// Test getFound method
function testGetFound() {
    print("Test getFound method: ");
    $game = new Game();
    $game->selectMonuments(1);
    $game->endTurn(0.8, 20);
    
    if (count($game->getFound()) !== 1) {
        throw new Exception("Found monuments count does not match.");
    }
    OK();
}

// Execute the tests
try {
    testFromAttributes();
    testEndTurn();
    testAddScore();
    testSetScore();
    testGetMonumentId();
    testGetMonument();
    testGetMonumentCoords();
    testGetFound();
    testFromGame();
    testFromGameMode();
    testSaveEndgame();
    testSelectMonuments();

} catch (Exception $e) {
    printCol("\nThe test failed with the following error:\n", 'red');
    exit($e->getMessage() . "\n");
}
?>