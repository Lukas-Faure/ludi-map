<?php
require_once(__DIR__.'/dao.class.php');
require_once(__DIR__.'/gamemodeName.enum.php');
require_once(__DIR__.'/difficultyName.enum.php');
require_once(__DIR__.'/difficulty.class.php');
require_once(__DIR__.'/difficulty.enum.php');


// Définition d'un Mode de jeu
class Gamemode {
  private string $name; // Nom du mode de jeu
  private Difficulty $difficulty;


  /**
   * Constructeur d'un objet GameMode
   * @param string $gamemodeName
   * @param string $typeDifficulty
   */
  public function __construct(string $gamemodeName = null, string $typeDifficulty = null) {
    if (is_null($gamemodeName)) {
      $gamemodeName = GamemodeName::story->value;
    }
    if (is_null($typeDifficulty)) {
      $typeDifficulty = DifficultyName::easy->value;
    }
    
    $this->setGamemode($gamemodeName);
    $this->setDifficulty($gamemodeName, $typeDifficulty);
  }

  /**
   * Constructeur d'un objet Gamemode à partir de l'id du profil
   * @param int $idProfile
   * @return Gamemode
   */
  public static function fromId(int $idProfile) {
    // Récupération des informations du profil
    try{
      $daoReader = DAO::getReader();
      $query = $daoReader->prepare('SELECT * FROM profil WHERE id = :id');
      $query->execute([':id' => $idProfile]);
      $row = $query->fetchAll()[0];
    } catch (PDOException $e) {
      // Gestion des erreurs liées à DAO
      error_log('Database error: ' . $e->getMessage());
      echo "\033[31mErreur\033[0m accès au profil du joueur identifié par l'id (fromId)";
      throw new RequeteException("Impossible d'accéder au profil du joueur");
    }

    // Création de l'objet Gamemode
    if ($row) {
      $gamemode = new Gamemode($row['mode']);
      $gamemode->setDifficulty($row['mode'], $row['difficulte'], $row['timer'], $row['tailleCarteATrouver'], $row['nombrePoints'], $row['departement']);
      return $gamemode;
    }
    else {
      throw new Exception("\033[31mErreur\033[0m: le gamemode de l'utilisateur d'id $idProfile n'a pas été trouvé...");
    }
  }

  /**
   * Sauvegarde les informations du mode de jeu dans la base de données pour un profil donné.
   *
   * @param int $idProfile L'identifiant du profil à mettre à jour.
   * @throws RequeteException Si une erreur survient lors de la mise à jour du profil dans la base de données.
   */
  public function saveToBD(int $idProfile) {
    $daoWriter = DAO::getWriter();
    // Mise à jour des informations du profil
    try{
        $query = $daoWriter->prepare('UPDATE profil SET mode = :mode, difficulte = :difficulte, timer = :timer, "tailleCarteATrouver" = :details, "nombrePoints" = :nbPoints, departement = :departement WHERE id = :id');
        $query->execute([':mode' => $this->name, ':difficulte' => $this->difficulty->getLabel(), ':timer' => $this->difficulty->getTimer(), ':details' => $this->difficulty->getDetails(), ':nbPoints' => $this->difficulty->getNbPoints(), ':departement' => $this->difficulty->getDepartement(), ':id' => $idProfile]);
    } catch (PDOException $e) {
        // Gestion des erreurs liées à DAO
        error_log('Database error: ' . $e->getMessage());
        echo "\033[31mErreur\033[0m accès au profil du joueur identifié par l'id (fromId)";
        throw new RequeteException("Impossible de modifier le profil du joueur");
    }
  }

  // Getters
  public function getDifficulty() : Difficulty {
    return $this->difficulty;
  }
  public function getGamemodeName() : string {
    return $this->name;
  }

  // Setters
  public function setGamemode(string $gamemodeName) : void {
    if($gamemodeName != GamemodeName::story->value && $gamemodeName != GamemodeName::challenge->value) {
      throw new Exception("Le mode de jeu n'existe pas...");
    }
    else {
      $this->name = $gamemodeName;
    }
  }

 /**
 * Permet de mettre la difficulté à jours
 * 
 * @param string $difficultyName Le nom de la difficulté (easy, normal, hard, custom)
 * @param int $timer le parametre de difficulté concernant le temps pour trouver un point
 * @param int $details le parametre de difficulté concernant les détails de la mini-carte à retrouver
 * @param int $nbPoints le parametre de difficulté concenant le nombre de point à trouver
 * @throws Exception Si la difficulté n'existe pas
 */
public function setDifficulty(string $gamemodeName, string $difficultyName, int $timer = -1, int $details = -1, int $nbPoints = -1, string $departement = 'region') : void {
    if ($timer == -1) {
      $timer = DifficultyTimer::easy->value;
    }
    if ($details == -1) {
      $timer = DifficultyDetail::easy->value;
    }
    if ($nbPoints == -1) {
      $nbPoints = DifficultyPoint::easy->value;
    }
    $this->difficulty = new Difficulty($gamemodeName, $difficultyName, $timer, $details, $nbPoints, $departement);
  }
}

?>
