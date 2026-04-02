<?php
require_once(__DIR__.'/../model/monument.class.php');
require_once(__DIR__.'/../model/dao.class.php');

// Fonction pour afficher du texte coloré dans le terminal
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

// Fonction pour afficher "OK" en vert
function OK() {
    printCol("OK\n", 'green');
}

// Test de la connexion à la base de données
function testDatabaseConnection() {
    print("Test de la connexion à la base de données : ");
    try {
        $dao = DAO::getWriter();  // Vérifie la connexion à la base de données
        if ($dao === null) {
            throw new Exception("Échec de la connexion à la base de données.");
        }
        OK();
    } catch (Exception $e) {
        printCol("\nErreur de connexion : " . $e->getMessage() . "\n", 'red');
        exit($e->getMessage());
    }
}

// Test du constructeur et de l'initialisation avec `setMonumentById()`
function testConstructorWithId() {
    print("Test du constructeur avec initialisation par ID : ");
    $monument = new Monument(1); 
    $monument->setMonumentById();
    if ($monument->getId() !== 1 || empty($monument->getName())) {
        throw new Exception("Constructeur et initialisation par ID échoué.");
    }
    OK();
}

// Test des getters et setters
function testGettersSetters() {
    print("Test des getters et setters : ");
    $monument = new Monument(-1);  // ID d'un monument valide    FAIRE ATTENTION -> CONSULTER BDD AVANT LE TEST
  
    // Vérifie que les getters retournent les bonnes valeurs
    // A MODIFIER EN FONCTION DE CE QUON A DANS LA BDD POUR QUE LE TEST FONCTIONNE
    if ($monument->getId() != -1 || 
        $monument->getName() != 'La Tour Eiffel' || 
        $monument->getLatitude() != '48.8588443' || 
        $monument->getLongitude() != '2.2943506' || 
        $monument->getDescription() != 'Monument emblématique de Paris' ||
        $monument->getlinkWikipedia() != 'https://fr.wikipedia.org/wiki/La Tour Eiffel' ||
        $monument->getdateUpdate() != '2025-01-10') {
        throw new Exception("Setters/Getters test échoué.");
    }
    OK();
}

// Test de gestion d'un ID invalide
function testInvalidId() {
    print("Test de la gestion d'un ID invalide : ");
    try {
        $monument = new Monument(9999);  // ID qui n'existe pas en base de données (PENSER A VERIFIER AU PREALABLE)
        $monument->setMonumentById();  // Exception devrait être levé
    } catch (Exception $e) {
        if ($e->getMessage() !== "Monument avec l'id 9999 non trouvé") {
            throw new Exception("Gestion de l'ID invalide échouée.");
        }
    }
    OK();
}

// Test de récupération des données avec un ID valide
function testValidIdDataRetrieval() {
    print("Test de la récupération des données avec un ID valide : ");
    $monument = new Monument(1);  
    $monument->setMonumentById(); 
    if ($monument->getId() !== 1 || empty($monument->getName())) {
        throw new Exception("Récupération des données du monument échouée.");
    }
    OK();
}

// Test de la méthode `setMonumentById()` pour un ID inexistant
function testSetMonumentByIdForNonExistentId() {
    print("Test de `setMonumentById()` pour un ID inexistant : ");
    try {
        $monument = new Monument(9999);  
        $monument->setMonumentById();  
    } catch (Exception $e) {
        if ($e->getMessage() !== "Monument avec l'id 9999 non trouvé") {
            throw new Exception("Test de l'ID inexistant échoué.");
        }
    }
    OK();
}

// Test d'intégration avec la base de données
function testDatabaseIntegration() {
    print("Test d'intégration avec la base de données : ");
    $dao = DAO::getReader();  // Vérifie la connexion à la base de données
    $query = $dao->prepare('SELECT * FROM MONUMENT WHERE id = :id');
    $query->execute([':id' => 1]);
    $row = $query->fetchAll();
    if (count($row) !== 1) {
        throw new Exception("Aucun monument trouvé dans la base de données.");
    }
    OK();
}

// Exécution des tests
try {
    testDatabaseConnection(); // Test de la connexion à la base de données en premier
    testConstructorWithId();
    testGettersSetters();
    testInvalidId();
    testValidIdDataRetrieval();
    testSetMonumentByIdForNonExistentId();
    testDatabaseIntegration();
} catch (Exception $e) {
    printCol("\nLe test a produit l'erreur suivante :\n");
    exit($e->getMessage() . "\n");
}
?>
