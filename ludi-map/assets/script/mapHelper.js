import * as Utils from './utils.js';
import * as Graphic from './graphicHelper.js';
import * as Limit from './limitAuvergneRhoneAlpes.js';
import * as LimitDepartement from './limitDepartement.js';

//////////////////////////
//
// Fichier qui contient des fonctions pour intervenir ou agir avec la map
//
//////////////////////////


var selectedPoint = null; // Point cliqué par l'utilisateur
var isMiniMapLarge = true; // État de la mini-carte (agrandie ou non)

/**
 * Fonction pour ajouter ou déplacer un point sur la carte
 * Si aucun point n'est créer on le créer et l'affiche sinon on le bouge à la nouvelle position
 * 
 * @param long la longitude du point
 * @param lat la latitude du point
 */
export function addOrMovePoint(mapLayer, lineLayer, lon, lat, graphicUserPoint) {
    mapLayer.getSource().clear(); // Effacer les précédents points
    lineLayer.getSource().clear(); // Effacer la ligne si elle existe
    selectedPoint = [lon, lat]; // Cette ligne pose probleme comme elle dépend de la variable global de ce fichier

    // Créer un nouveau point avec les nouvelles coordonnées
    var point = new ol.geom.Point(ol.proj.fromLonLat([lon, lat]));
    var feature = new ol.Feature(point); // Permet de crée un objet géométrique

    // Définir le style du point (cercle rouge avec bordure noire)
    feature.setStyle(graphicUserPoint);

    // Ajouter le point à la carte
    mapLayer.getSource().addFeature(feature);
}

export function centerOnPointToFound(libMap, pointCoord, circleStyle, isMobile) {
    // Créer la feature pour le point cible
    var targetFeature = new ol.Feature(new ol.geom.Point(ol.proj.fromLonLat(pointCoord)));

    // Style pour l'icône du drapeau
    var flagStyle = new ol.style.Style({
        image: new ol.style.Icon({
            src: './assets/img/flag-icon.png',
            scale: 0.025,
            anchor: [0.5, 0.5],
            anchorXUnits: 'fraction',
            anchorYUnits: 'fraction',
        }),
        zIndex: 3 // Drapeau au-dessus du cercle
    });

    // Combiner les styles
    var graphicCibledPoint = [circleStyle, flagStyle];
    targetFeature.setStyle(graphicCibledPoint);

    // Ajouter une nouvelle couche pour le point cible
    var pointLayer = new ol.layer.Vector({
        source: new ol.source.Vector({
            features: [targetFeature],
        }),
        zIndex: 2, // Couche des points au-dessus des lignes
    });

    // Ajouter la couche de points à la carte
    libMap.addLayer(pointLayer);

    // Animation pour tracer la ligne
    Graphic.animateDashedLine(libMap, pointCoord, selectedPoint, 2000);

    // Calculer la distance avec la formule Haversine
    var distanceHaversine = Utils.haversine(selectedPoint[1], selectedPoint[0], pointCoord[1], pointCoord[0]);

    // Faire un zoom dynamique en fonction de la distance
    var zoomLevel = Utils.calculZoomLevel(distanceHaversine, isMobile);
    libMap.getView().setZoom(zoomLevel);
}

    /**
     * Fonction qui permet de mettre a jour les éléments à l'écran en fonction de la taille d'écran
     */
    export function updateMiniMapDisplay(isEndGame, miniMap) {
        if(!isEndGame) {
            const width = window.innerWidth;
            if (width > 768) {
                confirmButton.style.bottom = "10px";
                showMapButton.style.display = "none";
                miniMapOpened.style.display = "none";
                document.getElementById('miniMapIcon').addEventListener('click', function() {
                    toggleMiniMapSize(miniMap);
                });                
            } else if (width > 506) {
                confirmButton.style.bottom = "70px";
                showMapButton.style.display = "block";
                miniMapOpened.style.display = "none";
            } else if (width > 340) {
                confirmButton.style.bottom = "90px";
                showMapButton.style.display = "block";
                miniMapOpened.style.display = "none";
            } else if (width > 245) {
                confirmButton.style.bottom = "110px";
                showMapButton.style.display = "block";
                miniMapOpened.style.display = "none";
            } else {
                confirmButton.style.bottom = "130px";
                showMapButton.style.display = "block";
                miniMapOpened.style.display = "none";
            }
        }
        
    }

    /**
 * Fonction pour agrandir ou réduire la taille de la mini-carte
 */
function toggleMiniMapSize(miniMap) {
    var miniMapDiv = document.getElementById('miniMap');
    var miniMapText = document.getElementById('miniMapText');

    if (isMiniMapLarge) {
        miniMapDiv.style.width = '200px'; 
        miniMapDiv.style.height = '150px';
        miniMapText.style.top = '-40px';  
        document.getElementById('miniMapIcon').textContent = '+';  
    } else {
        miniMapDiv.style.width = '500px'; 
        miniMapDiv.style.height = '500px';
        miniMapText.style.top = '-40px'; 
        document.getElementById('miniMapIcon').textContent = '-'; 
    }

    isMiniMapLarge = !isMiniMapLarge;  // Alterner l'état de la mini-carte

    // Mise à jour de la taille de la mini-carte
    setTimeout(function () {
        miniMap.getLibMap().updateSize();
    }, 300);
}

export function destroyResponsiveMiniMap(responsiveMiniMap) {
    if (responsiveMiniMap) {
        // Supprimer la carte en appelant la méthode dispose() sur l'objet de carte
        responsiveMiniMap.getLibMap().dispose();
    }
}

export function getDepartementPolygonSelected(numeroDepartement) {

    var polygonDepartement;

    switch (numeroDepartement) {
        case 0:
            polygonDepartement = Limit.polygonCoordinates;
            break;
        case 1:
            polygonDepartement = LimitDepartement.ainCoordinates;
            break;
        case 3:
            polygonDepartement = LimitDepartement.allierCoordinates;
            break;
        case 7:
            polygonDepartement = LimitDepartement.ardecheCoordinates;
            break;
        case 15:
            polygonDepartement = LimitDepartement.cantalCoordinates;
            break;
        case 26:
            polygonDepartement = LimitDepartement.dromeCoordinates;
            break;
        case 38:
            polygonDepartement = LimitDepartement.isereCoordinates;
            break;
        case 42:
            polygonDepartement = LimitDepartement.loireCoordinates;
            break;
        case 43:
            polygonDepartement = LimitDepartement.hauteLoireCoordinates;
            break;
        case 63:
            polygonDepartement = LimitDepartement.puyDeDomeCoordinates;
            break;
        case 69:
            polygonDepartement = LimitDepartement.rhoneCoordinates;
            break;
        case 73:
            polygonDepartement = LimitDepartement.savoieCoordinates;
            break;
        case 74:
            polygonDepartement = LimitDepartement.hauteSavoieCoordinates;
            break;
        default:
            // Si aucun numéro ne correspond on renvois l'auvergne rhone alpes
            polygonDepartement = Limit.polygonCoordinates;
            break;
    }

    return polygonDepartement;
}