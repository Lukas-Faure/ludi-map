<?php
require_once(__DIR__.'/dao.class.php');
require_once(__DIR__.'/user.class.php');
require_once(__DIR__.'/gamemode.class.php');
require_once(__DIR__.'/difficultyName.enum.php');

class Player extends User {
    private string $username; // nom du joueur
    private string $email; // email du joueur
    private string $password; // mot de passe du joueur

    /**
     * Constructeur
     * @param string $username
     */
    public function __construct(string $username) {
        parent::__construct();
        $this->username = $username;
        $this->email = "Null";
    }

    /**
     * Constructeur à partir de la BD avec vérification du mot de passe
     * @param string $email
     * @param string $password
     * @throws \Exception
     * @return Player
     */
    public static function constructFromPlayer(string $email, string $clearPassword): Player {
        // Vérifie le mot de passe
        if (Player::authentifier($email, $clearPassword)) {

            try{
                // récupère les informations
                $daoReader = DAO::getReader();
                $query = $daoReader->prepare('SELECT nom, "scoreTotal", niveau, "idProfil" FROM joueur WHERE email = :email');
                $query->execute([':email' => $email]);
                $row = $query->fetch();
            } catch (PDOException $e) {
                // Gestion des erreurs liées à DAO
                error_log('Database error: ' . $e->getMessage());
                echo "\033[31mErreur\033[0m: accès aux informations du joueur";
                throw new RequeteException("Impossible d'accéder au information du joueur");
            }
            // crée l'objet Joueur
            $player = new self($row['nom']);
            $player->setEmail($email);
            $player->setPassword($clearPassword);
            $player->setScore($row['scoreTotal']);
            $player->level = $row['niveau'];
            $player->gameMode = Gamemode::fromId($row['idProfil']);
            return $player;
    
        } else {
            throw new Exception("Email ou mot de passe incorrect");
        }
    }


    /**
     * Constructeur à partir de la BD avec vérification du mot de passe
     * @param int $userId
     * @param string $token
     * @throws \Exception
     * @return Player
     */
    public static function constructFromUserId(int $userId, string $token): Player {
        // Vérifie le mot de passe
        if (Token::validateTokenFromDB($token)) {

            try{
                // récupère les informations
                $daoReader = DAO::getReader();
                $query = $daoReader->prepare('SELECT * FROM joueur WHERE "id" = :userId');
                $query->execute([':userId' => $userId]);
                $row = $query->fetch();
            } catch (PDOException $e) {
                // Gestion des erreurs liées à DAO
                error_log('Database error: ' . $e->getMessage());
                echo "\033[31mErreur\033[0m: accès aux informations du joueur";
                throw new RequeteException("Impossible d'accéder au information du joueur");
            }
            // crée l'objet Joueur
            $player = new self($row['nom']);
            $player->password = $row['motDePasse'];
            $player->setEmail($row['email']);
            $player->setScore($row['scoreTotal']);
            $player->level = $row['niveau'];
            $player->gameMode = Gamemode::fromId($row['idProfil']);
            return $player;
    
        } else {
            throw new Exception("Email ou mot de passe incorrect");
        }
    }


    /**
     * Enregistre les attributs de l'objet et du Gamemode associé dans la BD
     * @return void
     */
    public function saveToDB() {
        try{
            // On enregistre tous les attributs
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('UPDATE joueur SET nom = :nom, email = :email, "motDePasse" = :password, "scoreTotal" = :scoretotal, niveau = :niveau WHERE email = :email');
            $query->execute([':nom' => $this->username, ':email' => $this->email, ':password' => $this->password, ':scoretotal' => $this->totalScore, ':niveau' => $this->level]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: modification des informations d'un joueur identifié par l'email";
            throw new RequeteException("Impossible de modifier les informations du joueur");
        }

        $this->saveGamemode();
    }

    /**
     * Enregistre les attributs de l'objet et du Gamemode associé dans la BD
     * @return void
     */
    public function insertToDB() {
        try{
            // On recupère le max id de la table joueur
            $daoWriter = DAO::getReader();
            $query = $daoWriter->prepare('SELECT max(id) as id FROM joueur');
            $query->execute();
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: récupération du max id de la table joueur";
            throw new RequeteException("Impossible de récupérer le max id de la table joueur");
        }
        $maxId = $query->fetch();
        $maxId = $maxId['id'] + 1;

        try{
            // On recupère le max id de la table profil
            $daoWriter = DAO::getReader();
            $query = $daoWriter->prepare('SELECT max(id) as id FROM profil');
            $query->execute();
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: récupération du max id de la table profil";
            throw new RequeteException("Impossible de récupérer le max id de la table profil");
        }

        $maxIdProfile = $query->fetch();
        $maxIdProfile = $maxIdProfile['id'] + 1;

        $gameMode = new Gamemode();

        try{
            // On enregistre tous les attributs du profil
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('INSERT INTO profil ("id", "mode", "difficulte", "timer", "tailleCarteATrouver", "nombrePoints", "departement") VALUES (:id, :mode, :difficulte, :timer, :tailleCarteATrouver, :nombrePoints, :departement)');
            $query->execute([':id' => $maxIdProfile, ':mode' => $gameMode->getGamemodeName(), ':difficulte' => $gameMode->getDifficulty()->getLabel(), ':timer' => $gameMode->getDifficulty()->getTimer(), ':tailleCarteATrouver' => 0, ':nombrePoints' => $gameMode->getDifficulty()->getNbPoints(), ':departement' => "null"]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: insertion des informations du profil";
            throw new RequeteException("Impossible d'ajouter les informations du profil");
        }



        try{
            // On enregistre tous les attributs du joueur
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('INSERT INTO joueur ("id", "email", "nom", "motDePasse", "scoreTotal", "niveau", "idProfil") VALUES (:id, :email, :nom, :password, :scoretotal, :niveau, :idProfil)');
            $query->execute([':id' => $maxId, ':nom' => $this->username, ':email' => $this->email, ':password' => $this->password, ':scoretotal' => $this->totalScore, ':niveau' => $this->level, ':idProfil' => $maxIdProfile]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            throw new RequeteException("Impossible d'ajouter les informations du joueur");
        }

    }


    // méthodes d'enregistrement dans la BD

    /**
     * Enregistre le Gamemode du joueur
     * @return void
     */
    public function saveGamemode() {
        try{
            $daoReader = DAO::getReader();
            // on récupère l'id du profil
            $query = $daoReader->prepare('SELECT "idProfil" FROM joueur WHERE email = :email');
            $query->execute([':email' => $this->email]);
            $id = $query->fetch()[0];
            // on enregistre le profil
            $this->gameMode->saveToBD($id);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: modification du mode de jeu d'un joueur identifié par l'email";
            throw new RequeteException("Impossible de modifier le mode de jeu du joueur");
        }
    }

    /**
     * Enregistre le nom du joueur
     * @return void
     */
    public function saveUsername() {
        try{
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('UPDATE joueur SET nom = :nom WHERE email = :email');
            $query->execute([':nom' => $this->username, ':email' => $this->email]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: modification du nom d'un joueur identifié par l'email";
            throw new RequeteException("Impossible de modifier le nom du joueur");
        }
    }

    /**
     * Enregistre le l'email du joueur
     * @return void
     */
    public function saveEmail() {
        try{
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('UPDATE joueur SET email = :email WHERE email = :email');
            $query->execute([':email' => $this->email]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: modification de l'email d'un joueur identifié par l'email";
            throw new RequeteException("Impossible de modifier l'email d'un joueur");
        }
    }

    /**
     * Enregistre le password du joueur
     * @return void
     */
    public function savePassword() {
        try{
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('UPDATE joueur SET "motDePasse" = :password WHERE email = :email');
            $query->execute([':password' => $this->password, ':email' => $this->email]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: modification du password d'un joueur identifié par l'email";
            throw new RequeteException("Impossible de modifier le password d'un joueur");
        }
    }

    /**
     * Enregistre le totalScore du joueur
     * @return void
     */
    public function saveTotalScore() {
        try{
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('UPDATE joueur SET "totalScore" = :scoreTotal WHERE email = :email');
            $query->execute([':scoreTotal' => $this->totalScore, ':email' => $this->email]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: modification du score d'un joueur identifié par l'email";
            throw new RequeteException("Impossible de modifier le score total d'un joueur");
        }
    }

    /**
     * Enregistre le niveau du joueur
     * @return void
     */
    public function saveLevel() {
    try{
        $daoWriter = DAO::getWriter();
        $query = $daoWriter->prepare('UPDATE joueur SET niveau = :niveau WHERE email = :email');
        $query->execute([':niveau' => $this->level, ':email' => $this->email]);
    } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m modification du level d'un joueur identifié par l'email";
            throw new RequeteException("Impossible de modifier le level d'un joueur");
        }
    }   

    // Getters

    /**
     * Récupère l'id du joueur
     * @return int
     */
    public function getId(): int {
    try{
        $daoReader = DAO::getReader();
        $query = $daoReader->prepare('SELECT id FROM joueur WHERE email = :email');
        $query->execute([':email' => $this->email]);
        $id = $query->fetch()[0];
        return $id;
    } catch (PDOException $e) {
        // Gestion des erreurs liées à DAO
        error_log('Database error: ' . $e->getMessage());
        echo "\033[31mErreur\033[0m accès de l'id d'un joueur identifié par l'email";
        throw new RequeteException("Impossible d'accéder à l'id d'un joueur");
        }
    }

    public function getUsername(): string {
        return $this->username;
    }

    public function getEmail(): string {
        return $this->email;
    }

    // Setters
    public function setUsername(string $username): bool {
        $this->username = $username;
        return true;
    }

    public function setEmail(string $email): bool {
        $this->email = $email;
        return true;
    }

    /**
     * Définit le mot de passe de l'utilisateur après l'avoir haché avec l'algorithme Argon2i.
     *
     * @param string $password Le mot de passe en clair à hacher.
     * @return bool Retourne true si le hachage et l'affectation du mot de passe ont réussi.
     * @throws Exception Si le hachage du mot de passe échoue.
     */
    public function setPassword(string $password): bool {
        $this->password = password_hash($password, PASSWORD_ARGON2I);
        if ($this->password == false) {
            throw new Exception("Erreur de hachage du mot de passe");
        }
        return true;
    }

    /**
     * Récupère les monuments trouvés par le joueur.
     *
     * Cette méthode exécute une requête SQL pour obtenir les informations des monuments
     * trouvés par le joueur actuel, y compris l'identifiant du monument, la précision,
     * le temps, le score et l'identifiant du jeu.
     *
     * @return array Un tableau contenant les informations des monuments trouvés.
     * @throws RequeteException Si une erreur de base de données se produit.
     */
    public function getFound() {
        try {
            $daoReader = DAO::getReader();
            $query = $daoReader->prepare('SELECT "idMonument", precision, temps, score, "idGame" FROM trouve WHERE "idJoueur" = :idJoueur');
            $query->execute([':idJoueur' => $this->getId()]);
            $result = $query->fetchAll();
            return $result;
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m Accès au tableu des monuments trouvés d'un joueur";
            throw new RequeteException("Impossible d'accéder aux monuments trouvés");
        }
    }

    /**
     * Vérifie que le mot de passe est correct
     * @param string $email
     * @param string $clearPassword
     * @throws \Exception
     * @return bool
     */
    public static function authentifier(string $email, string $clearPassword): bool {
        try{
            // Récupérer le DAO
            $daoReader = DAO::getReader();
            // Préparer et éxécuter la requete
            $query = $daoReader->prepare('SELECT email, "motDePasse" FROM joueur WHERE email = :email');
            $query->execute([':email' => $email]);
            $row = $query->fetch();

            return $email == $row['email'] && password_verify($clearPassword, $row['motDePasse']);

        } catch (Exception $e) {
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m d'authentification du joueur";
            throw new Exception("\033[31mErreur\033[0m: authentification du joueur : ".$e->getMessage());
        }
    }

    /**
     * Vérifie si un nom d'utilisateur existe déjà dans la base de données.
     *
     * @param string $username Le nom d'utilisateur à vérifier.
     * @return bool Retourne true si le nom d'utilisateur existe, sinon false.
     * @throws Exception Si une erreur de base de données se produit.
     */
    public static function usernameExist(string $username): bool {
        try{
            // Récupérer le DAO
            $daoReader = DAO::getReader();
            // Préparer et éxécuter la requete
            $query = $daoReader->prepare('SELECT count(*) FROM joueur WHERE nom = :nom');
            $query->execute([':nom' => $username]);
            $data = $query->rowCount();
            if ($data > 0) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m d'authentification du joueur";
            throw new Exception("\033[31mErreur\033[0m: recherche d'un joueur déja existant : ".$e->getMessage());
        }
    }

    /**
     * Met à jour les dates d'enregistrement pour un joueur spécifique en les prolongeant de 2 ans.
     *
     * @param int $idPlayer L'identifiant du joueur dont les dates d'enregistrement doivent être mises à jour.
     * @throws RequeteException Si une erreur de base de données se produit lors de la mise à jour.
     */
    public static function updateDate(int $idPlayer) {
        try {
            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('
                UPDATE joueur 
                SET 
                    "dateEnregistrementEmail" = NOW() + INTERVAL \'2 years\', 
                    "dateEnregistrementNom" = NOW() + INTERVAL \'2 years\', 
                    "dateEnregistrementMotDePasse" = NOW() + INTERVAL \'2 years\', 
                    "dateEnregistrementScoreTotal" = NOW() + INTERVAL \'2 years\', 
                    "dateEnregistrementNiveau" = NOW() + INTERVAL \'2 years\' 
                WHERE id = :idPlayer
            ');
            $query->execute([':idPlayer' => $idPlayer]);
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: mise à jour des dates d'enregistrement pour le joueur";
            throw new RequeteException("Impossible de mettre à jour les dates d'enregistrement du joueur");
        }
    }

    /**
     * Supprime le compte du player dans la base de donnée est toute les donnée qui lui sont lié
     *
     * @throws RequeteException Si une erreur de base de données se produit lors du delete.
     */
    public function deleteDB() {
        try {
            $daoReader = DAO::getReader();
            // on récupère l'id du profil
            $query = $daoReader->prepare('SELECT "idProfil" FROM joueur WHERE email = :email');
            $query->execute([':email' => $this->email]);
            $idProfil = $query->fetch()[0];

            $daoWriter = DAO::getWriter();
            $query = $daoWriter->prepare('
                DELETE FROM profil WHERE id = :idProfil');
            $query->execute([':idProfil' => $idProfil]);
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m: suppression de compte d'un joueur";
            throw new RequeteException("Impossible de supprimer le compte d'un joueur");
        }
    }

}
?>