<?php
require_once(__DIR__.'/dao.class.php');
require_once(__DIR__.'/monument.class.php');
require_once(__DIR__.'/gamemode.class.php');
require_once(__DIR__.'/RequeteException.php');
require_once(__DIR__.'/difficulty.enum.php');

class Game {
    private int $score = 0; // Score de la partie
    private $found = array(); // Tableau des monuments trouvés
    private $monuments = array(); // Tableau des monuments à trouver
    private $i = 0; // Indice du monument à trouver

    public function __construct()  { } // Constructeur non utile pour le model

    /**
     * Constructeur de partage de session multijoueur
     * @param Game $game
     * @return Game
     */
    public static function fromGame($monuments_o, $i_o) {
        $instance = new self();
        $instance->monuments = $monuments_o;
        $instance->i = $i_o;
        return $instance;
    }

    /**
     * Construit un objet Game à partir de ses attributs
     * @param int $score
     * @param int $i
     * @param mixed $monuments
     * @param mixed $found
     * @return Game
     */
    public static function fromAttributes(int $score, int $i, $monuments, $found) {
        $instance = new self();
        $instance->score = $score;
        $instance->i = $i;
        $instance->monuments = $monuments;
        $instance->found = $found;
        return $instance;
    }

    /**
     * Construit un objet Game à partir des paramètres de jeu
     * @return Game
     */
    public static function fromGameMode(Gamemode $gameMode) {
        $instance = new self();
        $instance->selectMonuments($gameMode->getDifficulty()->getNbPoints());
        return $instance;
    }

    /**
     * Calcule le score obtenu et enregistre les données du tour
     * @param mixed $precision
     * @param mixed $timer
     * @return void
     */
    public function endTurn($precision, $timer) {
        $score = Game::calculateScore($precision, $timer);
        array_push($this->found, ['id' => $this->getMonumentId(), 'precision' => $precision, 'timer' => $timer, 'score' => $score]);
        $this->score += $score;
        $this->i++;
    }

    /**
     * Sauvegarde les scores dans la base de donnée
     * @param int $playerId
     * @return void
     */
    public static function saveEndgame(int $playerId, array $foundArray) {
        $daoReader = DAO::getReader(); 
        $daoWriter = DAO::getWriter(); 
        try{
        // Récupère le plus grand id de partie, et prend le suivant
        $query = $daoReader->prepare('SELECT MAX("idGame") as id FROM trouve');
        $query->execute();
        $id = $query->fetch()['id'];
        $id = ($id ?? 0) + 1;
        $score = 0;
    } catch (PDOException $e) {
        // Gestion des erreurs liées à DAO
        error_log('Database error: ' . $e->getMessage());
        echo "\033[31mErreur\033[0m: accès à l'id game d'un joueur de la BD (saveEndgame)";
        throw new RequeteException("Votre partie n'a pas été trouvée");
    }

        // enregistre la partie dans la BD
        try{
            $query = $daoWriter->prepare('INSERT INTO trouve VALUES (:idJoueur, :idMonument, :precision, :timer, :score, :idGame)');
            foreach($foundArray as $monument) {
                $query->execute([':idJoueur' => $playerId, ':idMonument' => $monument['idMonument'], ':precision' => $monument['precision'], ':timer' => $monument['temps'], ':score' => $monument['score'], ':idGame' => $id]);
            }
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: ajout d'une partie d'un joueur de la BD (saveEndgame)";
            throw new RequeteException("Votre partie n'a pas été enregistrée");
        }
    }


    /**
     * Compte le nombre de monuments dans la base de données.
     *
     * Cette méthode interroge la base de données pour compter le nombre de monuments
     * enregistrés.
     *
     * @return int Le nombre de monuments dans la base de données, moins le monument de test.
     * @throws RequeteException Si une erreur de base de données survient.
     */
    public static function countNumberMonuments() {
        try{
            $daoReader = DAO::getReader();
            $query = $daoReader->prepare('SELECT COUNT(*) as count FROM monument');
            $query->execute();
            $nbMonuments = $query->fetch()['count'] - 1; // Pour ne pas compter le monument de test à l'id -1
            return $nbMonuments;
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: accès aux monuments de la BD (selectMonuments)";
            throw new RequeteException("Impossible d'accéder aux monuments");
        }
    }

    /**
     * Séléctionne nb monuments séléctionnés aléatoirement
     * @param int $nb
     * @return void
     */
    public function selectMonuments(int $nb) {
        try {
            $daoReader = DAO::getReader();
            $query = $daoReader->prepare('SELECT id FROM monument ORDER BY RANDOM() LIMIT :nb');
            $query->execute([':nb' => $nb]);
            $this->monuments = $query->fetchAll(PDO::FETCH_COLUMN, 0);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: accès aux monuments de la BD (selectMonuments)";
            throw new RequeteException("Impossible d'accéder aux monuments");
        }
    }

    /**
     * Séléctionne tout les monuments
     * @return void
     */
    public function selectAllMonuments() {
        try {
            $daoReader = DAO::getReader();
            $query = $daoReader->prepare('SELECT id FROM monument');
            $query->execute();
            $this->monuments = $query->fetchAll(PDO::FETCH_COLUMN, 0);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: accès aux monuments de la BD (selectMonuments)";
            throw new RequeteException("Impossible d'accéder aux monuments");
        }
    }
    
    /**
     * Calcule le score à partir de la position du point trouvén du point à trouver, et du temps au timer
     * @param $distance
     * @param $timer
     * @return int
     */
    public function calculateScore(float $distance, float $timer) {
        // Calcul du score basé sur la distance
        $scoreDistance = -1;
        if ($distance < 0.1) {
            $scoreDistance = 5000;
        } elseif ($distance >= 150) {
            $scoreDistance = 0;
        } else {
            // Utilisation d'une fonction logarithmique pour une décroissance progressive
            $scoreDistance = 5000 * (1 - log10($distance + 1) / log10(150 + 1));
        }
    
        if($scoreDistance == 0) {
            return 1;
        }
        return (int)round($scoreDistance);
    }

    // setters, getters
    public function addscore(int $score) {
        $this->score += $score;
    }

    public function setScore(int $score) {
        $this->score = $score;
    }

    public function getScore() {
        return $this->score;
    }

    public function getMonumentId() {
        return $this->monuments[$this->i];
    }

    public function getMonument() {
        $momument = new Monument($this->monuments[$this->i]);
        $momument->setMonumentById();
        return $momument;
    }

    public function getMonumentCoords() {
        $monument = $this->getMonument();
        return ['latitude' => $monument->getLatitude(), 'longitude' => $monument->getLongitude()];
    }

    public function getFound() {
        return $this->found;
    }

    public function getMonuments() {
        return $this->monuments;
    }

    public function setMonuments(array $monuments) {
        $this->monuments = $monuments;
    }

    public function getI(){
        return $this->i;
    }
}

?>
