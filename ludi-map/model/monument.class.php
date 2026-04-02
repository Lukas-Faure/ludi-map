<?php
require_once(__DIR__.'/dao.class.php');
require_once(__DIR__.'/departementName.enum.php');

// Définition d'un monument
class Monument {
  private int  $id;     // Identifiant
  private string  $name; // nom du monument
  private float  $latitude; // latitude du monument
  private float $longitude; // longitude du monument
  private string $description; // Description du monument
  private string $linkWikipedia; // lien wikipédia de l'article du monument
  private string $dateUpdate; // lien wikipédia de l'article du monument

  /**
   * Constructeur
   * @param int $id
   */
  public function __construct(int $id) {
    $this->id = $id;
    $this->setMonumentById();
  }

  // Getters
  public function getId() : int {
    return $this->id;
  }

  public function getName() : string {
    return $this->name;
  }

  public function getLatitude() : float {
    return $this->latitude;
  }

  public function getLongitude() : float {
    return $this->longitude;
  }

  public function getDescription() : string {
    return $this->description;
  }

  public function getlinkWikipedia() : string {
    return $this->linkWikipedia;
  }

  public function getdateUpdate() : string {
    return $this->dateUpdate;
  }

  /**
   * récupère les attributs à partir de la BD
   * @throws \Exception
   * @return void
   */
  public function setMonumentById() : void {
    try{
      // Récupérer le DAO
      $daoReader = DAO::getReader();
      // Préparer et exécuter la requête
      $query = $daoReader->prepare('SELECT * FROM monument WHERE id = :id');
      $query->execute([':id' => $this->id]);
    } catch (PDOException $e) {
      // Gestion des erreurs liées à DAO
      error_log('Database error: ' . $e->getMessage());
      echo "\033[31mErreur\033[0m accès à un monument (setMonumentById)";
      throw new RequeteException("Impossible d'accéder au monument");
    }
    
    // Récupérer une seule ligne sous forme de tableau associatif
    $row = $query->fetch(PDO::FETCH_ASSOC);
    
    // Vérifier si une ligne a été trouvée
    if ($row) {
        $this->id = (int) $row['id']; 
        $this->name = (string) $row['nom']; 
        $this->latitude = (float) $row['latitude']; 
        $this->longitude = (float) $row['longitude']; 
        $this->description = (string) $row['description'];
        $this->linkWikipedia = (string) $row['lienArticle']; 
        $this->dateUpdate = (string) $row['dateUpdate'];   
    }
    else {
      $id = $this->id;
      throw new Exception("Monument avec l'id $id non trouvé");
    }
  }

  /**
   * Récupère les coordonnées des monuments d'une liste d'IDs.
   * @param array $monumentsIds
   * @return array
   */
  public static function getMonumentsCoordinates($monumentsIds) {
    $monumentsCoordinates = [];
    foreach ($monumentsIds as $monumentId) {
        $monument = new Monument($monumentId);
        $monumentsCoordinates[] = [
            'id' => $monumentId,
            'latitude' => $monument->getLatitude(),
            'longitude' => $monument->getLongitude()
        ];
    }
    return $monumentsCoordinates;
  }

  /**
  * Fonction pour récupérer le nom du département à partir de son code
  * @param mixed $departementNumeroSelected
  * @return string
  */
  public static function getDepartementName($departementNumeroSelected) {
    switch ($departementNumeroSelected) {
        case '0': return DepartementName::auvergneRhoneAlpes->value;
        case '1': return DepartementName::ain->value;
        case '3': return DepartementName::allier->value;
        case '7': return DepartementName::ardeche->value;
        case '15': return DepartementName::cantal->value;
        case '26': return DepartementName::drome->value;
        case '38': return DepartementName::isere->value;
        case '42': return DepartementName::loire->value;
        case '43': return DepartementName::hauteLoire->value;
        case '63': return DepartementName::puyDeDome->value;
        case '69': return DepartementName::rhone->value;
        case '73': return DepartementName::savoie->value;
        case '74': return DepartementName::hauteSavoie->value;
        default: return DepartementName::auvergneRhoneAlpes->value;
    }
  }

  /**
  * Fonction pour récupérer le code du département à partir de son nom
  * @param string $departementNameSelected
  * @return string
  */
  public static function getDepartementCode($departementNameSelected) {
    switch ($departementNameSelected) {
        case DepartementName::auvergneRhoneAlpes->value: return 0;
        case DepartementName::ain->value: return 1;
        case DepartementName::allier->value: return 3;
        case DepartementName::ardeche->value: return 7;
        case DepartementName::cantal->value: return 15;
        case DepartementName::drome->value: return 26;
        case DepartementName::isere->value: return 38;
        case DepartementName::loire->value: return 42;
        case DepartementName::hauteLoire->value: return 43;
        case DepartementName::puyDeDome->value: return 63;
        case DepartementName::rhone->value: return 69;
        case DepartementName::savoie->value: return 73;
        case DepartementName::hauteSavoie->value: return 74;
        default: return 0; 
    }
  }
  /**
  * Extrait la description en assignant des clés de section à leurs valeurs correspondantes
   * 
   * @param mixed $description la description
   * @return array une array qui contient clé : value
   */
  public function extractDescriptions($description) {
    // Expression régulière pour supprimer uniquement [numéro] où numéro est un chiffre
    $description = preg_replace('/\[\d+\]/', '', $description);
    
    // Expression régulière pour supprimer uniquement [note numéro] où numéro est un chiffre
    $description = preg_replace('/\[\s*note\s+\d+\s*\]/', '', $description);

    // Expression régulière pour capturer les clés et valeurs attendues
    $pattern = "/'([^']+)'\\s*:\\s*\\[\\s*(.*?)\\s*\\]/s";

    // Initialisation des variables
    $descriptionsArray = [];
    $currentKey = null;
    $currentArray = [];

    // Utilisation de preg_match_all pour extraire les correspondances
    if (preg_match_all($pattern, $description, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $key = $match[1];
            $value = trim($match[2]);

            // Ignorer la clé "coordinates"
            if ($key === 'coordinates') {
                continue;
            }

            // Remplacer "default" par "Introduction"
            if ($key === 'default') {
                $key = 'Introduction';
            }

            // Ajouter au tableau si la clé change
            if ($currentKey !== $key) {
                if ($currentKey !== null) {
                    $descriptionsArray[] = $currentArray;
                }

                $currentKey = $key;
                $currentArray = [$key => $value];
            } else {
                // Ajouter une nouvelle valeur à la clé existante
                $currentArray[$key] = $value;
            }
        }

        // Ajouter la dernière section après la boucle
        if (!empty($currentArray)) {
            $descriptionsArray[] = $currentArray;
        }
    } else {
        // Si aucune correspondance n'est trouvée, afficher un avertissement
        trigger_error("Aucune correspondance trouvée dans la description.", E_USER_WARNING);
    }

    return $descriptionsArray;
  }


  /**
  * Permet de conserver un pourcentage du texte en fonction du pourcentage de découverte de l'utilisater
  *
  * @param mixed $descriptionsArray
  * @param mixed $pourcentageDecouverte
  * @return mixed
  */
  public function reduceTextRandomly($descriptionsArray, $pourcentageDecouverte) {
    // Si le pourcentage de découverte est supérieur à 95%, on conserve tout le texte
    if ($pourcentageDecouverte > 95) {
        return $descriptionsArray;
    }

    foreach ($descriptionsArray as &$description) {
        foreach ($description as $key => &$value) {
            // Diviser la description en mots
            $mots = explode(' ', $value);
            
            // Calcul du nombre de mots à conserver
            $totalMots = count($mots);
            $nbMotsGarder = floor($totalMots * ($pourcentageDecouverte / 100));

            $newText = [];
            $motsGarder = 0;
            $index = 0;

            // Parcourir chaque mot et supprimer les mots après avoir atteint le nombre de mots à conserver
            while ($index < $totalMots) {
                if ($motsGarder < $nbMotsGarder) {
                    // Ajouter le mot courant au texte final
                    $newText[] = $mots[$index];
                    $motsGarder++;
                } else {
                    // Ajouter "..." quand on dépasse le nombre de mots à conserver
                    $newText[] = '...';
                }
                $index++;
            }

            // Recomposer le texte à partir des mots conservés et des "..."
            $value = implode(' ', $newText);
        }
    }

    return $descriptionsArray;
  }

  public function calculatePercentage($score) {
    return ($score*100)/5000;    
  }

  /**
   * Récupère un échantillon de la description du monument en fonction du pourcentage de découverte.
   *
   * Cette fonction extrait les descriptions du monument, les réduit aléatoirement en fonction du pourcentage de découverte
   * et retourne un échantillon de texte limité à un nombre maximum de caractères.
   *
   * @param float $pourcentageDecouverte Le pourcentage de découverte pour réduire le texte.
   * @return string Un échantillon de la description du monument, limité à 50 caractères.
   */
  public function getDescriptionSample($pourcentageDecouverte) {
    $sample = $this->extractDescriptions($this->getDescription());
    $sample = $this->reduceTextRandomly($sample, $pourcentageDecouverte);

    $result = '';
    $charCount = 0;
    $maxChars = 50;

    // Parcourir les sections et les valeurs pour obtenir un échantillon de texte
    if (!empty($sample)) {
      foreach ($sample as $section) {
        foreach ($section as $key => $value) {
          if ($charCount < $maxChars) {
            $remainingChars = $maxChars - $charCount;
            $result .= substr($value, 0, $remainingChars) . ' ';
            $charCount += strlen(substr($value, 0, $remainingChars));
          } else {
            break; //exit loops
          }
        }
      }
    }

    return trim($result);
  }

  /**
   * 
   * Permet de retourner le lien de l'image wikipédia d'un monument
   * @param mixed $monument
   * @return mixed
   */
  public static function getMonumentImage($monument) {
    // Récupérer le lien de Wikipédia pour le monument
    $linkWikipedia = $monument->getLinkWikipedia();

    // Extraire le titre de l'article Wikipédia à partir de l'URL
    $articleTitle = basename(parse_url($linkWikipedia, PHP_URL_PATH));

    // URL de l'API Wikipédia pour récupérer les données de l'article
    $apiUrl = "https://fr.wikipedia.org/w/api.php?action=query&titles=" . urlencode($articleTitle) . "&prop=pageimages&format=json&piprop=original";

    // Appel à l'API pour obtenir les données
    $response = file_get_contents($apiUrl);

    // Vérifier si la réponse est valide
    if ($response !== false) {
        // Décoder la réponse JSON
        $data = json_decode($response, true);

        // Vérifier si l'image est présente dans la réponse
        if (isset($data['query']['pages']) && !empty($data['query']['pages'])) {
            // Récupérer l'ID de la page (la première page dans le tableau 'pages')
            $pageId = key($data['query']['pages']);
            
            // Vérifier si une image est disponible pour l'article
            if (isset($data['query']['pages'][$pageId]['original']['source'])) {
                return $data['query']['pages'][$pageId]['original']['source'];
            }
        }
    }
    
    // Retourner null si l'image n'a pas été trouvée
    return null;
  }



}

?>
