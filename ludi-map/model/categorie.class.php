<?php
require_once(__DIR__.'/dao.class.php');

class Categorie {
    private int $id; // Identifiant de la catégorie
    private int $idPere; // Identifiant de la catégorie parente
    private array $monuments = array(); // Liste des identifiants des monuments de la catégorie
    private string $nom; // Nom de la catégorie
    private string $lienCategorie; // Lien de la catégorie

    public function __construct(int $id) {
        $this->id = $id;
        $this->setCategorieById();
    }

    // Getters
    public function getId(): int {
        return $this->id;
    }

    public function getIdPere(): int {
        return $this->idPere;
    }

    public function getMonuments(): array {
        return $this->monuments;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getLienCategorie(): string {
        return $this->lienCategorie;
    }

    // Setters
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setIdPere(int $idPere): void {
        $this->idPere = $idPere;
    }

    public function setMonuments(array $monuments): void {
        $this->monuments = $monuments;
    }

    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setLienCategorie(string $lienCategorie): void {
        $this->lienCategorie = $lienCategorie;
    }

    /**
     * Initialise les propriétés de la catégorie en fonction de son identifiant.
     *
     * Cette méthode récupère les informations de la catégorie à partir de la base de données
     * en utilisant l'identifiant de la catégorie. Elle met à jour les propriétés de l'objet
     * avec les valeurs récupérées.
     *
     * @throws RequeteException Si une erreur de base de données se produit lors de la récupération des informations de la catégorie.
     * @throws Exception Si aucune catégorie n'est trouvée avec l'identifiant donné.
     */
    public function setCategorieById(): void {
        try {
            // Récupérer le DAO
            $daoReader = DAO::getReader();
            // Préparer et exécuter la requête
            $query = $daoReader->prepare('SELECT * FROM categorie WHERE id = :id');
            $query->execute([':id' => $this->id]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m accès à une categorie (setCategorieById)";
            throw new RequeteException("Impossible d'accéder à la categorie");
        }

        // Récupérer une seule ligne sous forme de tableau associatif
        $row = $query->fetch(PDO::FETCH_ASSOC);

        // Vérifier si une ligne a été trouvée
        if ($row) {
            $this->idPere = (int) $row['idPere'];
            $this->nom = $row['nom'];
            $this->lienCategorie = $row['lienCategorie'];
        } else {
            $id = $this->id;
            throw new Exception("Categorie avec l'id $id non trouvée");
        }

        try {
            // Récupérer le DAO
            $daoReader = DAO::getReader();
            // Préparer et exécuter la requête
            $query = $daoReader->prepare('SELECT "idMonument" FROM appartient WHERE "idCategorie" = :idCategorie');
            $query->execute([':idCategorie' => $this->id]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m accès à une categorie (setCategorieById)";
            throw new RequeteException("Impossible d'accéder à la categorie");
        }

        $row = $query->fetchAll();

        foreach ($row as $monument) {
            if ($monument) {
                array_push($this->monuments, $monument['idMonument']);
            } else {
                throw new Exception("Categorie avec l'idCategorie $this->id non trouvée");
            }
        }
    }

    /**
     * Récupère les enfants de la catégorie courante.
     *
     * @return array Un tableau contenant les identifiants des catégories enfants.
     * @throws RequeteException Si une erreur de base de données se produit.
     */
    public function getChildrens(){
        try {
            // Récupérer le DAO
            $daoReader = DAO::getReader();
            // Préparer et exécuter la requête
            $query = $daoReader->prepare('SELECT * FROM categorie WHERE "idPere" = :id');
            $query->execute([':id' => $this->id]);
        } catch (PDOException $e) {
            // Gestion des erreurs liées à DAO
            error_log('Database error: ' . $e->getMessage());
            echo "\033[31mErreur\033[0m accès à une categorie (setCategorieById)";
            throw new RequeteException("Impossible d'accéder à la categorie");
        }

        $row = $query->fetchAll();

        $childrens = array();
        
        foreach ($row as $child) {
            array_push($childrens, $child['id']);
        }
        
        return $childrens;
    }

    /**
     * Récupère tous les monuments de la catégorie actuelle et de ses sous-catégories.
     *
     * Cette fonction ajoute les monuments de la catégorie actuelle à la liste fournie,
     * puis récupère récursivement les monuments de toutes les sous-catégories.
     *
     * @param array $allMonument Liste des monuments à laquelle ajouter les monuments de la catégorie actuelle.
     * @return array Liste complète des monuments de la catégorie actuelle et de ses sous-catégories.
     */
    public function getAllMonuments($allMonument = []) : array {
        // add current category monuments to list
        $allMonument = array_merge($allMonument, $this->monuments);

        $childrens = $this->getChildrens();

        // recursively get monuments from sons
        foreach ($childrens as $childId) {
            $sonCategorie = new Categorie($childId);
            $allMonument = $sonCategorie->getAllMonuments($allMonument);
        }

        return $allMonument;
    }
}
?>