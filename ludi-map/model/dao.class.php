<?php
// Le Data Access Object 
// Il représente la base de donnée
class DAO {
  // Singleton pour chaque type d'utilisateur
  private static ?DAO $readerInstance = null; // accès lecture
  private static ?DAO $writerInstance = null; // accès lecture et écriture

  // L'objet local PDO de la base de donnée
  private PDO $db;

  // Les configurations pour la base de données
  private static string $readerDatabase = 'pgsql:host=192.168.14.224;port=5432;dbname=Ludi-Map';
  private static string $writerDatabase = 'pgsql:host=192.168.14.224;port=5432;dbname=Ludi-Map';
  private static string $readerUser = 'DORA';
  private static string $readerPassword = 'DORASELECTMOD';
  private static string $writerUser = 'BOB';
  private static string $writerPassword = 'INSERTEBOBMOD';

  // Constructeur privée chargé pour ouvrir la BD avec un autre user 
  // une seul instance
  private function __construct(string $dns, string $user, string $password) {
    try {
      $this->db = new PDO($dns, $user, $password);
      if (!$this->db) {
        throw new Exception("Impossible d'ouvrir ". $dns);
      }
      // Positionne PDO pour lancer les erreurs sous forme d'exeptions
      $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
      error_log('Database error: ' . $e->getMessage()) . ' ' . $dns;
      throw new Exception("Serveur inaccessible");
    }

  }

    // Méthode statique pour obtenir une instance pour les requêtes en lecture
    public static function getReader(): DAO {
      if(self::$readerInstance != null){ // vérification que l'instance n'est pas déjà créent
        return self::$readerInstance;
      }
      self::$readerInstance = new DAO(self::$readerDatabase, self::$readerUser, self::$readerPassword);
      if (self::$readerInstance != null) {
      }else{
        error_log('Database error: ' . self::$readerDatabase);
        throw new Exception("Lecture sur le serveur impossible");
      }
      return self::$readerInstance;
    }
  
    // Méthode statique pour obtenir une instance pour les requêtes en écriture
    public static function getWriter(): DAO {
      if(self::$writerInstance != null){ // vérification que l'instance n'est pas déjà créent
        return self::$writerInstance;
      }
      self::$writerInstance = new DAO(self::$writerDatabase, self::$writerUser, self::$writerPassword);
      if (self::$writerInstance != null) { // vérification que l'instance est bien connecté
      }else{
        error_log('Database error: ' . self::$readerDatabase);
        throw new Exception("Lecture sur le serveur impossible");
      }
      return self::$writerInstance;
    }
  // Méthode qui encapsule la préparation de la requête
  public function prepare(string $query) : PDOStatement
  {
    try {
      $request = $this->db->prepare($query);
      if ($request == FALSE) {
        throw new Exception("Appelle à la base échouée");
      }
    } catch (PDOException $e) {
      error_log('Database error: ' . $query . '" ' . $e->getMessage());
    }
    return $request;
  }

}
?>
