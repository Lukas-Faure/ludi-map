<?php
include_once('./framework/view.fw.php');
include_once('./model/game.class.php');
include_once('./model/categorie.class.php');
include_once('./model/monument.class.php');
include_once('./model/departementName.enum.php');
include_once('./model/geometryHelper.class.php'); 
include_once('./model/departementPolygons.class.php'); 
include_once('./model/player.class.php');
include_once('./model/user.class.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['departement'])) {
    $departementNumero = (int)$_POST['departement'];

    $latitude = 0;
    $longitude = 0;
    $jsonFilteredMonuments = '[]';
    $departementNameSelected = Monument::getDepartementName($departementNumero);

    // Récupérer les monuments
    $game = new Game();
    $game->selectAllMonuments(); // On récupère tout les monuments
    $monumentsIds = $game->getMonuments();

    if (is_array($monumentsIds) && !empty($monumentsIds)) {
        $monumentsCoordinates = Monument::getMonumentsCoordinates($monumentsIds);

        if ($departementNumero !== 0) {
            // Si on veut un département, appliquer le filtre
            $polygonCoordinates = DepartementPolygons::getPolygonForDepartement($departementNumero);
            $filteredMonuments = GeometryHelper::filterMonumentsInPolygon($monumentsCoordinates, $polygonCoordinates);

            $jsonFilteredMonuments = json_encode($filteredMonuments);
            $latitude = $filteredMonuments[0]['latitude'] ?? 0;
            $longitude = $filteredMonuments[0]['longitude'] ?? 0;
        } else {
            // Si on ne veut pas de département, ne pas appliquer de filtre
            $jsonFilteredMonuments = json_encode($monumentsCoordinates);
            $latitude = $monumentsCoordinates[0]['latitude'] ?? 0;
            $longitude = $monumentsCoordinates[0]['longitude'] ?? 0;
        }

        // Envoyer les données à la vue
        $view = new View();
        $view->assign('latitude', $latitude);
        $view->assign('longitude', $longitude);
        $view->assign('jsonMonuments', $jsonFilteredMonuments);
        $view->assign('departementNumeroSelected', $departementNumero);
        $view->assign('departementNameSelected', $departementNameSelected);
        $view->display('testAllPointsGame');
    } else {
        // Aucun monument trouvé
        echo json_encode(['error' => 'Aucun monument trouvé']);
        exit;
    }
} else {
    // Requête invalide
    echo json_encode(['error' => 'Requête invalide']);
    exit;
}

?>
