<?php
require_once(__DIR__.'/../model/token.class.php');
require_once(__DIR__.'/../model/dao.class.php');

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

// Test generateToken method
function testGenerateToken() {
    print("Test generateToken: ");
    $token = Token::generateToken();
    if (!is_string($token)) {
        throw new Exception("Token is not a string.");
    }
    if (strlen($token) !== 64) {
        throw new Exception("Token length is incorrect.");
    }
    OK();
}

// Test saveTokenToDB method
function testSaveTokenToDB() {
    print("Test saveTokenToDB: ");
    $userId = -1;
    $token = Token::generateToken();
    Token::saveTokenToDB($userId, $token);

    $daoReader = DAO::getReader();
    $query = $daoReader->prepare('SELECT * FROM token WHERE "userId" = :userId AND token = :token');
    $query->execute([':userId' => $userId, ':token' => $token]);
    $result = $query->fetch(PDO::FETCH_ASSOC);

    if ($result === false) {
        throw new Exception("Token was not saved to the database.");
    }
    if ($result['userId'] != $userId) {
        throw new Exception("User ID is incorrect.");
    }
    if ($result['token'] !== $token) {
        throw new Exception("Token is incorrect.");
    }
    OK();
}

// Test validateTokenFromDB method
function testValidateTokenFromDB() {
    print("Test validateTokenFromDB: ");
    $token = Token::generateToken();
    Token::saveTokenToDB(-1, $token);
    $isValid = Token::validateTokenFromDB($token);
    if (!$isValid) {
        throw new Exception("Token validation failed.");
    }
    OK();
}

// Test updateToken method
function testUpdateToken() {
    print("Test updateToken: ");
    $userId = -1;
    $token = Token::generateToken();
    Token::saveTokenToDB($userId, $token);

    $isUpdated = Token::updateToken($userId, $token);
    if (!$isUpdated) {
        throw new Exception("Token update failed.");
    }
    OK();
}

// Test getUserIdFromToken method
function testGetUserIdFromToken() {
    print("Test getUserIdFromToken: ");
    $userId = -1;
    $token = Token::generateToken();
    Token::saveTokenToDB($userId, $token);

    $retrievedUserId = Token::getUserIdFromToken($token);
    if ($retrievedUserId != $userId) {
        throw new Exception("Retrieved user ID is incorrect.");
    }
    OK();
}

// Test deleteTokenFromDB method
function testDeleteTokenFromDB() {
    print("Test deleteTokenFromDB: ");
    $token = Token::generateToken();
    Token::saveTokenToDB(-1, $token);

    $isDeleted = Token::deleteTokenFromDB($token);
    if (!$isDeleted) {
        throw new Exception("Token deletion failed.");
    }
    OK();
}

// Execute the tests
try {
    testGenerateToken();
    testSaveTokenToDB();
    testValidateTokenFromDB();
    testUpdateToken();
    testGetUserIdFromToken();
    testDeleteTokenFromDB();
} catch (Exception $e) {
    printCol("\nThe test failed with the following error:\n", 'red');
    exit($e->getMessage() . "\n");
}
?>