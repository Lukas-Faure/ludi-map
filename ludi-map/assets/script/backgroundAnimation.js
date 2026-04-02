import {generateRandomPointInPolygon, deleteZoomButonOnMap, deleteRotationControl} from './utils.js';
import {polygonCoordinates} from './limitAuvergneRhoneAlpes.js';

var zoomMin = 12;
var zoomMax = 15;
var tempsAnimation = 20000;
var tempsAvantNouvelleAnimation = tempsAnimation + 3000;
// Créer un objet "Polygon" avec OpenLayers
var auvergneRhonesAlpes = new ol.geom.Polygon([polygonCoordinates]);

function createMainMap(pointCoord, elementId, zoom) {
    // Initialisation de la carte principale
    return Gp.Map.load(elementId, {
        // file deepcode ignore HardcodedNonCryptoSecret: <please specify a reason of ignoring this>
        apiKey: "cartes,essentiels",
        center: { x: pointCoord[0], y: pointCoord[1], projection: "EPSG:4326" },
        zoom: 13,
        layersOptions: {
            "GEOGRAPHICALGRIDSYSTEMS.ETATMAJOR40": {}
        },
        mapEventsOptions: {
            mapLoaded: function() {
                afterInitMap(zoom);  // Appel de la fonction après l'initialisation de la carte avec le paramètre
            }
        }
    });
}

function afterInitMap(zoom) {
    var libMap = map.getLibMap(); // Accéder à la carte OpenLayers principale
    var view = libMap.getView();  // Récupérer la vue de la carte

    // Supprimer les controleurs inutiles en haut a gauche de la map
    deleteRotationControl(libMap);
    deleteZoomButonOnMap(libMap);

    // Activation du controle du zoom
    if(zoom){
        // Définir les zoom max et min
        view.setMinZoom(zoomMin); 
        view.setMaxZoom(zoomMax);
        view.setZoom(zoomMin);
    }else{
        view.setZoom(zoomMax);
    }
    // Création de la couche pour la carte principale
    var mapLayer = new ol.layer.Vector({
        source: new ol.source.Vector()
    });
    mapLayer.setZIndex(2); 
    libMap.addLayer(mapLayer);

    // Désactiver le déplacement sur la carte
    libMap.getInteractions().forEach(function (interaction) {
        if (interaction instanceof ol.interaction.DragPan) {
            interaction.setActive(false); // Désactive le déplacement de la carte
        }

        // Désactiver toutes les possibilités de zoom
        if (
            interaction instanceof ol.interaction.MouseWheelZoom || 
            interaction instanceof ol.interaction.DoubleClickZoom || 
            interaction instanceof ol.interaction.DragZoom
        ) {
            interaction.setActive(false);
        }
    });

    // Générez le premier point et centrez la carte
    var point = generateRandomPointInPolygon(auvergneRhonesAlpes);
    var pointCoords = ol.proj.fromLonLat(point);
    
    // Centrer la carte immédiatement
    view.setZoom(zoomMin);
    view.setCenter(pointCoords);

    // Lancer immédiatement l'animation du zoom du zoomMin vers le zoomMax
    // Pour eviter d'attente tempsAnimation
    if(zoom){
        view.animate({
            zoom: zoomMax,        
            duration: tempsAnimation,     
            easing: ol.easing.easeOut  
            });

        // Ensuite, mettre en place le setInterval pour les itérations suivantes
        setInterval(function () {
            var point = generateRandomPointInPolygon(auvergneRhonesAlpes);
            var pointCoords = ol.proj.fromLonLat(point);

            // Centrer la carte sur les nouvelles coordonnées
            view.setZoom(zoomMin);
            view.setCenter(pointCoords);

            // Lancer l'animation du zoom du zoomMin vers le zoomMax
            view.animate({
                zoom: zoomMax,        
                duration: tempsAnimation,       
                easing: ol.easing.easeOut  
            });

            // Après l'animation, revenir au zoomMin
        }, tempsAvantNouvelleAnimation);  
    }
}

var randomPoint = generateRandomPointInPolygon(auvergneRhonesAlpes);
var map = createMainMap(randomPoint,elementId,flag);
