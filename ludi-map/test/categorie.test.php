<?php
require_once(__DIR__.'/../model/categorie.class.php');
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


  function testConstructorDefault() {
    print("Test du constructeur par défaut : ");
    $categorie = new Categorie(-10);

    // Vérifie que les getters retournent les bonnes valeurs
    if ($categorie->getId() != -10 || 
        $categorie->getIdPere() != -1 || 
        $categorie->getMonuments() != [-1] || 
        $categorie->getNom() != 'test' ||
        $categorie->getLienCategorie() != 'https://fr.wikipedia.org/wiki/test') {
        throw new Exception("Setters/Getters test échoué.");
    }
    OK();
}

function testGetChildren() {
    print("Test de récupération des enfants: ");
    $categorie = new Categorie(-10);

    $categorieFils = $categorie->getChildrens();

    if ($categorieFils != [-11]){
        throw new Exception("getter des enfants, test échoué.");
    }
    OK();
}

function testGetAllMoument() {
    print("Test de récupération des enfants: ");
    $categorie = new Categorie(-10);

    $categorieMonument = $categorie->getAllMonuments();

    if ($categorieMonument != [-1,-1]){
        throw new Exception("getter des monuments enfants, test échoué.");
    }
    OK();
}

// Exécution des tests
try {
    testConstructorDefault(); // Test de la connexion à la base de données en premier
    testGetChildren();
    testGetAllMoument();
} catch (Exception $e) {
    printCol("\nLe test a produit l'erreur suivante :\n");
    exit($e->getMessage() . "\n");
}
?>