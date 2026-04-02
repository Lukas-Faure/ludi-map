<?php

class GeometryHelper {

    /**
     * Filtrer les monuments qui se trouvent dans un polygone donné.
     * @param array $monuments Liste des monuments (coordonnées).
     * @param array $polygon Coordonnées du polygone (tableau de points [lat, lng]).
     * @return array
     */
    public static function filterMonumentsInPolygon($monuments, $polygon) {
        $filteredMonuments = [];
        // Pour chaque monument, on vérifie s'il est dans le polygone
        foreach ($monuments as $monument) {
            $point = [$monument['longitude'], $monument['latitude']];
            if (GeometryHelper::isPointInPolygon($point, $polygon)) {
                $filteredMonuments[] = $monument;
            }
        }
        return $filteredMonuments;
    }

    /**
     * Vérifie si un point est dans un polygone
     * @param array $point Le point à tester ([longitude, latitude])
     * @param array $polygon Liste des sommets du polygone ([[lng1, lat1], [lng2, lat2], ...])
     * @return bool True si le point est dans le polygone, False sinon
     */
    public static function isPointInPolygon($point, $polygon) {
        $x = $point[0];
        $y = $point[1];
        $inside = false;
        // On vérifie si le point est à l'intérieur du polygone
        $n = count($polygon);
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $polygon[$i][0];
            $yi = $polygon[$i][1];
            $xj = $polygon[$j][0];
            $yj = $polygon[$j][1];

            $intersect = (($yi > $y) != ($yj > $y)) &&
                         ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
            if ($intersect) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}
