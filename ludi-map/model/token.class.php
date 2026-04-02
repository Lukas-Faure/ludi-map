<?php
require_once(__DIR__.'/dao.class.php');

class Token {

    /**
     * Génération d'un token aléatoire en hexadécimal sur 32bit
     * @return string
     */
    public static function generateToken(): string {
       return bin2hex(random_bytes(32));
    }

    /**
     * Insert dans la base de données le token de l'utilisateur ciblé en paramètre.
     * Temps d'expiration allongé de deux heures.
     * @param int $userId
     * @param string $token
     * @return void
     */
    public static function saveTokenToDB(int $userId, string $token): void {
        $daoWriter = DAO::getWriter();
        $query = $daoWriter->prepare('INSERT INTO token ("userId", token, "timeStamp") VALUES (:userId, :token, :timeStamp)');
        $expiresAt = date('Y-m-d H:i:s', strtotime('+2 hour')); // Token expires in 2 hour
        $query->execute([
            ':userId' => $userId,
            ':token' => $token,
            ':timeStamp' => $expiresAt
        ]);
    }

    /**
     * Vérifie depuis la base de données que le token est encore valide
     * @param string $token
     * @return bool
     */
    public static function validateTokenFromDB(string $token): bool {
        $daoReader = DAO::getReader();
        $query = $daoReader->prepare('SELECT * FROM token WHERE token = :token AND "timeStamp" > NOW()');
        $query->execute([':token' => $token]);
        return $query->fetch(PDO::FETCH_ASSOC) !== false;
    }

    /**
     * Update dans la base de données le token de l'utilisateur ciblé en paramètre.
     * Temps d'expiration allongé de deux heures.
     * @param int $userId
     * @param string $token
     * @return bool
     */
    public static function updateToken(int $userId, string $token): bool {
        $daoWriter = DAO::getWriter();
        $query = $daoWriter->prepare('UPDATE token SET "timeStamp" = :newTimeStamp WHERE "userId" = :userId AND token = :token AND "timeStamp" > NOW()');
        $newTimeStamp = date('Y-m-d H:i:s', strtotime('+2 hour'));
        $query->execute([
            ':newTimeStamp' => $newTimeStamp,
            ':userId' => $userId,
            ':token' => $token
        ]);
        return $query->rowCount() > 0;
    }

    /**
     * Récupère l'id de l'utilisateur possédant le token s'il existe
     * @param string $token
     * @return int|null
     */
    public static function getUserIdFromToken(string $token): ?int {
        $daoReader = DAO::getReader();
        $query = $daoReader->prepare('SELECT "userId" FROM token WHERE token = :token AND "timeStamp" > NOW()');
        $query->execute([':token' => $token]);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result ? (int)$result['userId'] : null;
    }

    /**
     * Suprimme de la base de donnée le token de l'utilisateur
     * @param string $token
     * @return bool
     */
    public static function deleteTokenFromDB(string $token): bool {
        $daoWriter = DAO::getWriter();
        $query = $daoWriter->prepare('DELETE FROM token WHERE token = :token');
        $query->execute([':token' => $token]);
        return $query->rowCount() > 0;
    }


}
?>
