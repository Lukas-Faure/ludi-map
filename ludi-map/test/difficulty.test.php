<?php
require_once(__DIR__.'/../model/difficulty.class.php');
require_once(__DIR__.'/../model/difficultyName.enum.php');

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

try {
  // Test des getters et setters
  print("Test des setters et getters : ");
  $difficulty = new Difficulty("challenge", "normal");
  $difficulty->setLabel("easy");
  $difficulty->setTimer(300);
  $difficulty->setDetails(5);
  $difficulty->setNbPoints(1);

  if ($difficulty->getLabel() !== "easy" || 
      $difficulty->getTimer() !== 300 || 
      $difficulty->getDetails() !== 5 || 
      $difficulty->getNbPoints() !== 1) {
    throw new Exception("Setters/Getters test échoué.");
  }
  OK();

  // Test du constructeur avec label facile
  print("Test du constructeur avec difficulté 'easy' : ");
  $difficulty = new Difficulty("challenge", DifficultyName::easy->value);
  if ($difficulty->getLabel() !== DifficultyName::easy->value) {
    throw new Exception("Constructeur 'easy' échoué.");
  }
  OK();

  // Test du constructeur avec difficulté 'normal'
  print("Test du constructeur avec difficulté 'normal' : ");
  $difficulty = new Difficulty("challenge", DifficultyName::normal->value);
  if ($difficulty->getLabel() !== DifficultyName::normal->value) {
    throw new Exception("Constructeur 'normal' échoué.");
  }
  OK();

  // Test du constructeur avec difficulté 'hard'
  print("Test du constructeur avec difficulté 'hard' : ");
  $difficulty = new Difficulty("challenge", DifficultyName::hard->value);
  if ($difficulty->getLabel() !== DifficultyName::hard->value) {
    throw new Exception("Constructeur 'hard' échoué.");
  }
  OK();

  // Test du constructeur avec difficulté 'custom'
  print("Test du constructeur avec difficulté 'custom' : ");
  try {
    // En utilisant le constructeur avec des paramètres personnalisés
    $difficulty = new Difficulty("challenge", DifficultyName::custom->value, 120, 10, 3);
    if ($difficulty->getLabel() !== DifficultyName::custom->value || 
        $difficulty->getTimer() !== 120 || 
        $difficulty->getDetails() !== 10 || 
        $difficulty->getNbPoints() !== 3 ) { 
      throw new Exception("Constructeur 'custom' échoué.");
    }
    OK();
  } catch (Exception $e) {
    throw new Exception("Erreur lors de l'utilisation du constructeur 'custom': " . $e->getMessage());
  }

} catch (Exception $e) {
  printCol("\nLe test produit l'erreur suivante :\n");
  exit($e->getMessage() . "\n");
}
?>
