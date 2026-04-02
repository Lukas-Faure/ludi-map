<?php
require_once(__DIR__.'/dao.class.php');
require_once(__DIR__.'/gamemodeName.enum.php');
require_once(__DIR__.'/difficulty.enum.php');
// Définition d'une Difficulté
class Difficulty {
  private string $label; // Label de la difficulté (facile, normal, difficile, custom)
  private int $timer; // Paramètre timer --> Temps pour trouver le point
  private int $details; // Paramètre sur les détails du point à trouver
  private int $nbPoints; // Paramètre nombre de points à trouver
  private string $departement; // Limiter la localisation du point à trouver sur un département
  
  /**
   * Constructeur
   * @param string $label
   * @param int $timer
   * @param int $details
   * @param int $nbPoints
   * @throws \Exception
   */
  public function __construct(string $gamemodeName = null, string $label = null, int $timer = 300, int $details = 5, int $nbPoints = 1, string $departement = "Auvergne-Rhône-Alpes") {
    // Si un attribut n'est spécifié, on prend "easy" comme valeur par défaut
    if (is_null($label)) {
        $label = DifficultyName::easy->value;
    }
    if (is_null($gamemodeName)) {
      $gamemodeName = GamemodeName::story->value;
    }
    
    if ($timer == -1) {
      $timer = DifficultyTimer::easy->value;
    }
    if ($details == -1) {
      $timer = DifficultyDetail::easy->value;
    }
    if ($nbPoints == -1) {
      $nbPoints = DifficultyPoint::easy->value;
    }
    if ($nbPoints == -1) {
      $nbPoints = DifficultyPoint::easy->value;
    }
    $this->setDepartement($departement);

    // Dans le cas où est en mode histoire on met la difficultée
    if($gamemodeName == GamemodeName::story->value) {
      switch($label) {
        case DifficultyName::easy->value:
            $this->setLabel(DifficultyName::easy->value);
            $this->setDetails(DifficultyDetail::easy->value);
            break;
        case DifficultyName::normal->value:
            $this->setLabel(DifficultyName::normal->value);
            $this->setDetails(DifficultyDetail::normal->value);
            break;
        case DifficultyName::hard->value:
            $this->setLabel(DifficultyName::hard->value);
            $this->setDetails(DifficultyDetail::hard->value);
            break;
        default:
            throw new Exception("La difficulté entrée n'existe pas...");
      }
      $this->setTimer(-1);
      $this->setNbPoints(1);
    } 
    else {
      // Initialisation des valeurs en fonction du label
      switch ($label) {
        case DifficultyName::easy->value:
            $this->setLabel(DifficultyName::easy->value);
            $this->setTimer(DifficultyTimer::easy->value);
            $this->setDetails(DifficultyDetail::easy->value);
            $this->setNbPoints(DifficultyPoint::easy->value);
            break;
        case DifficultyName::normal->value:
            $this->setLabel(DifficultyName::normal->value);
            $this->setTimer(DifficultyTimer::normal->value);
            $this->setDetails(DifficultyDetail::normal->value);
            $this->setNbPoints(DifficultyPoint::normal->value);
            break;
        case DifficultyName::hard->value:
            $this->setLabel(DifficultyName::hard->value);
            $this->setTimer(DifficultyTimer::hard->value);
            $this->setDetails(DifficultyDetail::hard->value);
            $this->setNbPoints(DifficultyPoint::hard->value);
            break;
        case DifficultyName::custom->value:
            $this->setLabel(DifficultyName::custom->value);
            $this->setTimer($timer);
            $this->setDetails($details);
            $this->setNbPoints($nbPoints);
            break;
        default:
            throw new Exception("La difficulté entrée n'existe pas...");
      }
    } 

}

  // Getters
  public function getLabel() : string {
    return $this->label;
  }
  public function getTimer() : int {
    return $this->timer;
  }
  public function getDetails() : int {
    return $this->details;
  }
  public function getNbPoints() : int {
    return $this->nbPoints;
  }
  public function getDepartement(): string {
    return $this->departement;
  }

  // Setters
  public function setLabel(string $label) : void {
    $this->label = $label;
  }
  public function setTimer(int $timer) : void {
    $this->timer = $timer;
  }
  public function setDetails(int $details) : void {
    $this->details = $details;
  }
  public function setNbPoints(int $nbPoints) : void {
    $this->nbPoints = $nbPoints;
  }
  public function setDepartement(string $departement): void {
    $this->departement = $departement;
  }

}

?>
