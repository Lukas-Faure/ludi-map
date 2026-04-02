<?php
require_once(__DIR__.'/../model/player.class.php');
require_once(__DIR__.'/../model/dao.class.php');
require_once(__DIR__.'/../model/gamemode.class.php');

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

// Test the constructor
function testConstruct() {
    print("Test the constructor: ");
    $username = "testUser";
    $player = new Player($username);
    if ($player->getUsername() !== $username) {
        throw new Exception("Username is incorrect.");
    }
    if ($player->getEmail() !== "Null") {
        throw new Exception("Email is incorrect.");
    }
    OK();
}

// Test setUsername method
function testSetUsername() {
    print("Test setUsername method: ");
    $player = new Player("testUser");
    $newUsername = "newUser";
    $player->setUsername($newUsername);
    if ($player->getUsername() !== $newUsername) {
        throw new Exception("Username was not set correctly.");
    }
    OK();
}

// Test setEmail method
function testSetEmail() {
    print("Test setEmail method: ");
    $player = new Player("testUser");
    $newEmail = "newEmail@example.com";
    $player->setEmail($newEmail);
    if ($player->getEmail() !== $newEmail) {
        throw new Exception("Email was not set correctly.");
    }
    OK();
}

// Test constructFromPlayer method
function testConstructFromPlayer() {
    print("Test constructFromPlayer method: ");
    $email = "test@example.com";
    $password = "password";

    // Create a real instance of DAO and set up the necessary data
    $dao = DAO::getWriter();
    $query = $dao->prepare('INSERT INTO profil (id, mode, difficulte, timer, "tailleCarteATrouver", "nombrePoints", departement) VALUES (-2,:mode,:difficulty, 240, 100, 1, :region)');
    $query->execute([':mode' => 'histoire', ':difficulty' => 'facile', ':region' => 'region']);

    $query = $dao->prepare('INSERT INTO joueur (nom, email, "motDePasse", "scoreTotal", niveau, "idProfil") VALUES (:nom, :email, :password, 100, 1, -2)');
    $query->execute([':email' => $email, ':password' => password_hash($password, PASSWORD_DEFAULT), ':nom' => 'testUser']);

    $player = Player::constructFromPlayer($email, $password);
    if ($player->getUsername() !== 'testUser') {
        throw new Exception("Username is incorrect.");
    }
    if ($player->getEmail() !== $email) {
        throw new Exception("Email is incorrect.");
    }
    $query = $dao->prepare('DELETE FROM joueur WHERE nom = :nom AND email = :email');
    $query->execute([':email' => $email, ":nom" => 'testUser']);
    $query = $dao->prepare('DELETE FROM profil WHERE id = -2');
    $query->execute();
    OK();
}

// Test authentifier method
function testAuthentifier() {
    print("Test authentifier method: ");
    $email = "test@example.com";
    $password = "password";

    // Create a real instance of DAO and set up the necessary data
    $dao = DAO::getWriter();
    $query = $dao->prepare('INSERT INTO profil (id, mode, difficulte, timer, "tailleCarteATrouver", "nombrePoints", departement) VALUES (-2,:mode,:difficulty, 240, 100, 1, :region)');
    $query->execute([':mode' => 'histoire', ':difficulty' => 'facile', ':region' => 'region']);

    $query = $dao->prepare('INSERT INTO joueur (nom, email, "motDePasse", "scoreTotal", niveau, "idProfil") VALUES (:nom, :email, :password, 100, 1, -2)');
    $query->execute([':email' => $email, ':password' => password_hash($password, PASSWORD_DEFAULT), ':nom' => 'testUser']);
    if (!Player::authentifier($email, $password)) {
        throw new Exception("Authentication failed.");
    }
    $query = $dao->prepare('DELETE FROM joueur WHERE nom = :nom AND email = :email');
    $query->execute([':email' => $email, ":nom" => 'testUser']);
    $query = $dao->prepare('DELETE FROM profil WHERE id = -2');
    $query->execute();
    OK();
}

// Test insertToDB method
function testInsertToDB() {
    print("Test insertToDB method: ");
    $player = new Player("testUser");
    $player->setEmail("testNewPlayer@example.com");
    $player->setPassword("passwordTestNewPlayer");
    $player->insertToDB();

    $dao = DAO::getWriter();
    $query = $dao->prepare('SELECT * FROM joueur WHERE email = :email');
    $query->execute([':email' => "testNewPlayer@example.com"]);
    $result = $query->fetch();

    if ($result['nom'] !== "testUser") {
        throw new Exception("Username is incorrect.");
    }
    if ($result['email'] !== "testNewPlayer@example.com") {
        throw new Exception("Email is incorrect.");
    }
    if (!password_verify("passwordTestNewPlayer", $result['motDePasse'])) {
        throw new Exception("Password is incorrect.");
    }

    $query = $dao->prepare('DELETE FROM joueur WHERE email = :email');
    $query->execute([':email' => "testNewPlayer@example.com"]);
    OK();
}

// Test updateDate method
function testUpdateDate() {
    print("Test updateDate method: ");

    Player::updateDate(-1);

    $dao = DAO::getReader();
    $query = $dao->prepare('SELECT "dateEnregistrementEmail", "dateEnregistrementNom", "dateEnregistrementMotDePasse", "dateEnregistrementScoreTotal", "dateEnregistrementNiveau" FROM joueur WHERE id = :idPlayer');
    $query->execute([':idPlayer' => -1]);
    $result = $query->fetch();

    $now = new DateTime();
    $expectedDate = $now->add(new DateInterval('P2Y'))->format('Y-m-d');

    if (substr($result['dateEnregistrementEmail'], 0, 10) !== $expectedDate ||
        substr($result['dateEnregistrementNom'], 0, 10) !== $expectedDate ||
        substr($result['dateEnregistrementMotDePasse'], 0, 10) !== $expectedDate ||
        substr($result['dateEnregistrementScoreTotal'], 0, 10) !== $expectedDate ||
        substr($result['dateEnregistrementNiveau'], 0, 10) !== $expectedDate) {
        throw new Exception("Dates were not updated correctly.");
    }

    OK();
}

// Test updateDate method
function testDeleteDB() {
    print("Test deleteDB method: ");
    $email = "test@example.com";
    $password = "password";

    $dao = DAO::getWriter();
    $query = $dao->prepare('INSERT INTO profil (id, mode, difficulte, timer, "tailleCarteATrouver", "nombrePoints", departement) VALUES (-2,:mode,:difficulty, 240, 100, 1, :region)');
    $query->execute([':mode' => 'histoire', ':difficulty' => 'facile', ':region' => 'region']);

    $query = $dao->prepare('INSERT INTO joueur (id, nom, email, "motDePasse", "scoreTotal", niveau, "idProfil") VALUES (-2, :nom, :email, :password, 100, 1, -2)');
    $query->execute([':email' => $email, ':password' => password_hash($password, PASSWORD_DEFAULT), ':nom' => 'testUser']);

    $player = Player::constructFromPlayer($email, $password);

    $player->deleteDB();

    $query = $dao->prepare('SELECT * FROM joueur WHERE id = -2');
    $query->execute();
    $result = $query->fetch();

    if ($result) {
        throw new Exception("player not deleted.");
    }

    OK();
}

// Test calculateLevel method
function testCalculateLevel() {
    print("Test calculateLevel method: ");
    $totalScore = 20000;
    $expectedLevel = User::calculateLevel($totalScore);
    if ($expectedLevel !== 6) {
        throw new Exception("Level calculation is incorrect.");
    }
    OK();
}

// Execute the tests
try {
    testConstruct();
    testSetUsername();
    testSetEmail();
    testCalculateLevel();
    testConstructFromPlayer();
    testAuthentifier();
    testInsertToDB();
    testUpdateDate();
    testDeleteDB();
} catch (Exception $e) {
    printCol("\nThe test failed with the following error:\n", 'red');
    exit($e->getMessage() . "\n");
}
?>
