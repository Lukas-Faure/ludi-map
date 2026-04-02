////////////////////////////////////
//
// FICHIER QUI CONTIENT TOUTES LES FONCTIONS UTILES POUR DES ELEMENTS GRAPHIQUES
//
////////////////////////////////////

/**
 * Permet de créer un style de point 
 * @param radius le rayon du point
 * @param fillColor la couleur du point
 * @param strokeColor couleur de la bordure
 * @param  strokeWidth largeur de la bordure
 * @returns 
 */
export function createCircleStyle(radius, fillColor, strokeColor, strokeWidth) {
    return new ol.style.Style({
        image: new ol.style.Circle({
            radius: radius,
            fill: new ol.style.Fill({ color: fillColor }),
            stroke: new ol.style.Stroke({ color: strokeColor, width: strokeWidth })
        })
    });
}

/**
 * Fonction pour créer le polygone inversé (extérieur de la France moins l'Auvergne Rhône-Alpes
 * @returns un polygone inversé qui représente toute la carte sauf la région Auvergne Rhones Alpes
 */
export function createInvertedPolygon(polygonDelimitedCoordinates) {
    var extent = ol.proj.get('EPSG:3857').getExtent();
    var outerRectangle = [
        [extent[0], extent[1]],
        [extent[0], extent[3]],
        [extent[2], extent[3]],
        [extent[2], extent[1]],
        [extent[0], extent[1]]
    ];

    return new ol.geom.Polygon([outerRectangle, polygonDelimitedCoordinates.map(function(coord) {
        return ol.proj.fromLonLat(coord);
    })]);
}

/**
 * Ajoute une zone grisée à la carte, représentant la zone extérieure de l'Auvergne Rhône-Alpes.
 * @param libMap - La carte principale à laquelle ajouter la couche grisée.
 */

export function addMaskLayer(libMap, polygonDelimitedCoordinates) {
    var maskLayer = new ol.layer.Vector({
        source: new ol.source.Vector(),
        zIndex: 0
    });

    var invertedPolygon = createInvertedPolygon(polygonDelimitedCoordinates);
    var maskFeature = new ol.Feature({
        geometry: invertedPolygon
    });

    var maskSource = new ol.source.Vector({
        features: [maskFeature]
    });

    var maskStyle = new ol.style.Style({
        fill: new ol.style.Fill({
            color: 'rgba(0, 0, 0, 0.7)'
        }),
        stroke: new ol.style.Stroke({
            color: 'transparent'
        })
    });

    maskFeature.setStyle(maskStyle);
    maskLayer.setSource(maskSource);
    libMap.addLayer(maskLayer);
}

/**
 * Permet d'ajouter les lignes de délimitation de la région Auvergne Rhone Alpes
 * @param libMap - La carte principale à laquelle ajouter la ligne.
 */
export function addFrontierLineLayer(libMap, polygonDelimitedCoordinates) {
    var coordinatesArray = polygonDelimitedCoordinates.map(function(coord) {
        return ol.proj.fromLonLat(coord);
    });

    var lineGeometry = new ol.geom.LineString(coordinatesArray);
    var lineFeature = new ol.Feature({ geometry: lineGeometry });

    var lineSource = new ol.source.Vector({
        features: [lineFeature]
    });

    var lineLayer = new ol.layer.Vector({
        source: lineSource,
        style: new ol.style.Style({
            stroke: new ol.style.Stroke({
                color: 'gold',
                width: 1
            })
        })
    });

    libMap.addLayer(lineLayer);
}

/**
 * Permet de dessiner une ligne en pointillé animé entre deux points
 * @param libMap 
 * @param pointCoord point à trouver
 * @param userPoint point de l'utilisateur
 * @param duration temps de l'animation
 */
export function animateDashedLine(libMap, pointCoord, userPoint, duration) {
    // Points de départ et d'arrivée
    var start = ol.proj.fromLonLat(pointCoord);
    var end = ol.proj.fromLonLat(userPoint);

    // Initialiser une géométrie vide pour la ligne
    var line = new ol.geom.LineString([start]);
    var lineFeature = new ol.Feature(line);

    // Style pour la ligne (pointillée)
    lineFeature.setStyle(new ol.style.Style({
        stroke: new ol.style.Stroke({
            color: 'whitesmoke',
            width: 4,
            lineDash: [5, 10]
        }),
    }));

    // Ajouter la ligne à la carte
    var vectorSource = new ol.source.Vector({
        features: [lineFeature]
    });
    var vectorLayer = new ol.layer.Vector({
        source: vectorSource,
    });
    libMap.addLayer(vectorLayer);

    // Animation : ajout progressif des points
    var startTime = Date.now();
    var interval = setInterval(function () {
        var elapsed = Date.now() - startTime;
        var progress = elapsed / duration;

        if (progress > 1) {
            progress = 1;  // Animation terminée
            clearInterval(interval);
        }

        var interpolatedPoint = [
            start[0] + progress * (end[0] - start[0]),
            start[1] + progress * (end[1] - start[1])
        ];

        // Mettre à jour la ligne avec le nouveau point
        line.appendCoordinate(interpolatedPoint);
        vectorSource.changed(); // Rafraîchir l'affichage

    }, 1000 / 60); // 60 FPS
}

export function animateScore(targetScore) {
    let currentScore = 0;
    const duration = 2000; // Durée animatation
    const increment = targetScore / (duration / 15); // Incrément du score toute les 15ms

    // Fonction pour incrémenter le score progressivement jusqu'au score obtenu
    const animate = () => {
        if (currentScore < targetScore) {
            currentScore += increment;
            document.getElementById('pointResult').textContent = "Vous avez gagné " + Math.round(currentScore) + (Math.round(currentScore) === 1 ? " point" : " points");
            requestAnimationFrame(animate); // Demander la prochaine frame pour la suite de l'animation
        } else {
            document.getElementById('pointResult').textContent = "Vous avez gagné " + targetScore + (targetScore === 1 ? " point" : " points");
        }
    };

    animate(); // Lancer l'animation
}