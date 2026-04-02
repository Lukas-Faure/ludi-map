// Import de scripts qui contiennent des fonctions utiles au bon déroulé du code
import * as Utils from './utils.js';
import * as Graphic from './graphicHelper.js';
import * as mapHelper from './mapHelper.js';

// Polygon qui délimite la zone de jeu
var polygonDelimitedCoordinates = mapHelper.getDepartementPolygonSelected(parseInt(departementNumeroSelected, 10));

// Créer un objet Polygon avec openLayer
var departementSelected = new ol.geom.Polygon([polygonDelimitedCoordinates]);

// Générer un point aléatoire dans la zone de jeu choisis, ce sera le point d'apparition 
var randomSpawnPoint = Utils.generateRandomPointInPolygon(departementSelected);

// Variable qui permet de savoir le si le joueur a jouer et tenter de trouver un isFound 
var isFound = false;
var timerPourTrouverMonument = Utils.createCountTime(); 

// Si on est en challenge on affiche le timer et initialise les variables correctement
if(isChallenge) {
    var monumentsArray = Object.values(monuments);

    // Accéder aux coordonnées du premier monument
    pointCoord = [monumentsArray[tourActuel-1].longitude, monumentsArray[tourActuel-1].latitude];

    // Afficher le nombre de point en haut à droite de l'écran
    document.getElementById("numberPoint").style.display = 'block';
    document.getElementById("numberPoint").textContent = tourActuel+"/" + monumentsArray.length;
    
    // Si le temps est compris entre tempsMin et tempsMax alors on active le timer et on l'affiche
    if(timer < tempsMax && timer >= tempsMin) {
        document.getElementById("timer").style.display = 'block';
        var timerControl = Utils.timer(document.getElementById("timer"), timer, () => endTimer(timer));
    }
}
else {
    // On est en mode histoire donc on n'affiche pas le timer et le nombre de points à trouver
    document.getElementById("timer").style.display = 'none';
    document.getElementById("numberPoint").style.display = 'none';

    // Le cas où on est dans le visualisateur de points
    if(isPrintAllPoint) {
        pointCoord = [0.0, 0.0];
    }
}

// Déclaration des variables principales

// Création de la carte principale
var map = createMainMap(randomSpawnPoint, pointCoord); 

if(!isPrintAllPoint) {
    var miniMap = createMiniMap(); // Mini-carte avec point à trouver
}
var responsiveMiniMap; // Carte pour l'affichage mobile
var mapResult; // Carte avec le résultat 

var isEndGame = false; // Savoir si on est en fin de partie 
var isMobile = window.innerWidth < 769; // Savoir si on est sur mobile 

// style qui permet de définir le point sur la carte posé par l'utilisateur
var graphicUserPoint = Graphic.createCircleStyle(6, 'red', 'black', 1);

////////////////////
//
// PERMET DE GERER LE COTE RESPONSIVE DU JEU ET LAFFICHAGE DU MINI-MAP CORRECT EN FONCTION DE LA TAILLE DECRAN
//
////////////////////
if(!isPrintAllPoint) {
    document.addEventListener("DOMContentLoaded", function () {
        const showMapButton = document.getElementById("showMapButton");
        const miniMapOpened = document.getElementById("miniMapOpened");
        const closeMiniMap = document.getElementById("closeMiniMap");
        const confirmButton = document.getElementById("confirmButton");
    
    
    
        // Permet d'ajouter un écouteur de click sur le bouton pour afficher la map et l'affiché
        showMapButton.addEventListener("click", function () {
            miniMapOpened.style.display = "block";
            showMapButton.style.display = "none";
            confirmButton.style.bottom = "230px";
            responsiveMiniMap = createResponsiveMiniMap();
        });
    
        // Permet d'ajouter un écouteur de click sur le bouton pour fermer la map la fermer
        closeMiniMap.addEventListener("click", function () {
            miniMapOpened.style.display = "none";
            showMapButton.style.display = "block";
            confirmButton.style.bottom = "70px";
            mapHelper.destroyResponsiveMiniMap(responsiveMiniMap);
            mapHelper.updateMiniMapDisplay(isEndGame, miniMap);
        });
    
        // Permet d'avoir un écouteur d'évenement de redimensionnement
        window.addEventListener('resize', function() {
            mapHelper.updateMiniMapDisplay(isEndGame, miniMap);
        });
    
        // Permet de mettre l'affichage à jour
        mapHelper.updateMiniMapDisplay(isEndGame, miniMap);
    });
}

////////////////////
//
// PARTIE QUI PERMET DE GERER LE JEU 
//
////////////////////

/**
 * Fonction qui permet de dire quoi faire quand le timer se termine
 * @param timer 
 */
function endTimer(timer) {
    if(isChallenge) {
        var isFound = false;
        if (tourActuel < monumentsArray.length) {
            sendChallengeData('./index.php?ctrl=challengeGame', isFound, 400, 0, timer, timer);
        }
        else {
            // Allez à la page de fin de partie
            sendChallengeData('./index.php?ctrl=challengeEndGame', isFound, 400, 0, timer, timer);
        }
        
    }
}

/**
 * Fonction exécutée après l'initialisation de la carte principale
 * Lancement des écouteurs d'événements et du déroulé du jeu côté client
 * @param pointCoord coordonnée du monument
 */
function afterInitMap(pointCoord) {
    var libMap = map.getLibMap(); // Accéder à la carte OpenLayers principale
    var view = libMap.getView();  // Récupérer la vue de la carte

    // Permet de supprimer les boutons de zoom et de dézoom
    Utils.deleteZoomButonOnMap(libMap);

    // Définir les zoom max et min
    view.setMinZoom(8); 
    view.setMaxZoom(15);  

    ////////////////////////////////////////////////////////////////
    // Dans le cas où on est sur le visualisateur de point
    if (isPrintAllPoint) {
        var vectorSource = new ol.source.Vector();

        // Boucle pour créer les features à partir des données
        allMonuments.forEach(function(coord) {
            var feature = new ol.Feature({
                geometry: new ol.geom.Point(ol.proj.fromLonLat([coord.longitude, coord.latitude]))
            });
            vectorSource.addFeature(feature);
        });
        
        // Créer la couche avec le style bleu
        var pointStyle = Graphic.createCircleStyle(4, 'blue', 'black', 1);
        var mapLayer = new ol.layer.Vector({
            source: vectorSource,
            style: pointStyle,
            zIndex: 2
        });
        
        // Ajouter la couche à la carte
        libMap.addLayer(mapLayer);
    }
    // Fin du visualisateur de point
    ////////////////////////////////////////////////////////////////
    
    // Création de la couche pour la ligne entre les points
    var lineLayer = new ol.layer.Vector({
        source: new ol.source.Vector()
    });
    lineLayer.setZIndex(1); 
    libMap.addLayer(lineLayer);

    // Création de la couche pour la carte principale
    var mapLayer = new ol.layer.Vector({
        source: new ol.source.Vector()
    });
    mapLayer.setZIndex(2); 
    libMap.addLayer(mapLayer);

    // Création de la couche pour le masque de la zone grisée en dehors du polygone
    Graphic.addMaskLayer(libMap, polygonDelimitedCoordinates);

    // Ajouter les lignes de délimitation de l'Auvergne Rhône-Alpes à la carte
    Graphic.addFrontierLineLayer(libMap, polygonDelimitedCoordinates);

    // Ajouter l'événement de clic sur la carte pour ajouter ou déplacer un point, si on est pas dans la vue qui permet d'afficher tout les points
    var coords;
    var clickListener;
    if(!isPrintAllPoint) {
        libMap.on('singleclick', clickListener = function (event) {
            coords = ol.proj.toLonLat(event.coordinate); // Convertir les coordonnées en longitude/latitude
            mapHelper.addOrMovePoint(mapLayer, lineLayer, coords[0], coords[1], graphicUserPoint);
            document.getElementById('confirmButton').style.display = 'block';
        });
    
        // Ajouter un événement au bouton de confirmation pour recentrer sur le point à trouver
        document.getElementById('confirmButton').addEventListener('click', function () {
            // Désactiver l'écouteur de clic
            libMap.un('singleclick', clickListener);
            isEndGame = true;
            // Fin du jeu et lancement de la partie correspondante
            isFound = true;
            endGame(pointCoord, coords);
        });
    }
    else {
        // Sinon on affiche rien pour éviter de jouer
        document.getElementById('title').style.zIndex = '1001';
    }
    
}



/**
 * Permet de lancer la fin du jeu et afficher les résultats à l'utilisateur
 * @param pointCoord les coordonnées du point à trouver
 * @param coords les coordonnées du point posé par le joueur
 */
function endGame(pointCoord, coords) {
    // Si on est sur mobile alors on n'affiche pas le titre résultat (pour gagner en lisibilité)
    if(!isMobile) {
        document.getElementById('title').textContent = 'Résultats';
        document.getElementById('title').style.zIndex = '1001';
    } 
    else {
        document.getElementById('title').style.display = 'none';
    }
    
    // dans le cas du challenge, il faut penser à arrêter le timer, récupérer le temps restants et le masquer
    if (isChallenge) {
        var remainingTime;
        document.getElementById('timer').style.display = 'none';
        // Désactiver le timer
        clearInterval(timerControl.intervalId); // Désactiver le timer
        remainingTime = timerControl.getRemainingTime(); // Récup du temps restant en seconde
    }

    // Masquer toutes les informations de jeu
    document.getElementById('confirmButton').style.display = 'none';
    document.getElementById('miniMap').style.display = 'none';
    document.getElementById('quitButton').style.display = 'none';
    document.getElementById('quitButton').style.display = 'none';
    document.getElementById('showMapButton').style.display = 'none';
    document.getElementById('miniMapOpened').style.display = 'none';
    document.getElementById('helpButton').style.display = 'none';
    document.getElementById('greyDiv').style.display = 'block';
    document.getElementById('mapResult').style.display = 'block';
    document.getElementById('pointResult').style.display = 'block';

    // Initialisation de la carte Result
    mapResult = createMapResult(pointCoord, coords);

    // Calcul de la distance entre les deux points
    var distance = Utils.haversine(pointCoord[1], pointCoord[0], coords[1], coords[0]);

    // Récupération du temps écoulé
    var tempsEcoule = timerPourTrouverMonument.getCountTime();
    timerPourTrouverMonument.stop();

    // Envois d'une requète vers PHP pour enregistré les informations de la partie et récupérer le score effectué
    var score; 
    fetch('./index.php?ctrl=historyGame', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ distance: distance, monumentId: monumentId, isJs: true, tempsPourTrouverMonumenet: tempsEcoule}),
    })
        .then(response => response.text())
        .then(data => {
            // S'assurer qu'on récupère exactement ce qu'on veut du JSON
            // Trouver la position de la première accolade ouvrante {
            const positionStart = data.indexOf('{');
            // Trouver la position de la première accolade fermante }
            const positionEnd = data.indexOf('}');
            if (positionStart !== -1 && positionEnd !== -1 && positionStart < positionEnd) {
                // Extraire tout le contenu compris entre { et }
                const contentBetweenBraces = data.slice(positionStart, positionEnd + 1);

                // Parse le contenu extrait comme JSON
                const pData = JSON.parse(contentBetweenBraces);
                if (pData.score) {
                    var targetScore;
                    if (pData.score == 1) {
                        targetScore = pData.score;
                    }
                    else {
                        targetScore = pData.score;
                    }
                    Graphic.animateScore(targetScore);
                    score = pData.score;
                } else {
                    console.error('Erreur:', pData.error);
                    document.getElementById('pointResult').textContent = "Erreur";
                }
            }})
            .catch(error => console.error('Erreur:', error));
    

    // Affichage du bouton pour continuer
    document.getElementById('continueButton').style.display = 'block';
    
    // Ajouter un événement de click au bouton continuer
    document.getElementById('continueButton').addEventListener('click', function () {

        // Quand on click sur continuer on masque les éléments du résultat
        document.getElementById('continueButton').style.display = 'none';
        document.getElementById('pointResult').style.display = 'none';

        // Si on est en challenge on envois les données concernant la partie et on relance soit une nouvelle manche soit la fin de partie
        if (isChallenge) {
            if (tourActuel < monumentsArray.length) {
                sendChallengeData('./index.php?ctrl=challengeGame', isFound, distance, score, remainingTime, timer);
            } else {
                sendChallengeData('./index.php?ctrl=challengeEndGame', isFound, distance, score, remainingTime, timer);
            }
        }
        // Si on est pas en mode challenge on va sur la page de fin de partie
        else {
            // Allez à la page de fin de partie
            document.location.href = './index.php?ctrl=historyEndGame';
        }
    });
}

/**
 * Fonction qui permet d'envoyer les données du mode challenge dans le tableau de session et relancer une manche ou finir la partie
 * @param redirectUrl 
 * @param isFound est ce que l'utilisateur a donnée une réponse (true / false)
 * @param distance 
 * @param score 
 * @param remainingTime 
 * @param totalTime 
 */
function sendChallengeData(redirectUrl, isFound, distance, score, remainingTime, totalTime) {
    // Préparer les données à envoyer
    const data = {
        isJs: true,
        isFound: isFound,
        distance: distance,
        score: score,
        remainingTime: remainingTime,
        totalTime: totalTime
    };

    // Envoyer la requête POST
    fetch('./index.php?ctrl=challengeGame', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(() => {
        // Rediriger vers la page spécifiée
        document.location.href = redirectUrl;
    })
    .catch(error => {
        console.error('Erreur lors de l\'envoi des données :', error);
    });
}


///////////////////////////////////
//
// PARTIE POUR CONSTRUIRE LES MAPS
//
///////////////////////////////////
 
/**
 * Permet de créer la carte principale du jeu
 * @param randomSpawnPoint point d'aparition qui est random
 * @param pointCoord point à trouver
 * @returns la carte principale
 */
function createMainMap(randomSpawnPoint, pointCoord) {
    // Initialisation de la carte principale
    return Gp.Map.load("mapDiv", {
        apiKey: "cartes,essentiels",
        center: { x: randomSpawnPoint[0], y: randomSpawnPoint[1], projection: "EPSG:4326" }, 
        zoom: 13,
        layersOptions: {
            "GEOGRAPHICALGRIDSYSTEMS.ETATMAJOR40": {}
        },
        mapEventsOptions: {
            mapLoaded: function() { 
                afterInitMap(pointCoord);  // Appel de la fonction après l'initialisation de la carte avec le paramètre
            }
        }
    });
}

/**
 * Fonction qui permet de charger la map résultat
 * @param pointCoord les coordonnées du monument
 * @param coords les coordonnées utilisées par l'utilisateur
 * @returns la map chargé
 */
function createMapResult(pointCoord, coords) {
    var midPoint = [
        (pointCoord[0] + coords[0]) / 2,
        (pointCoord[1] + coords[1]) / 2
    ];
    
    return Gp.Map.load("mapResult", {
        apiKey: "cartes,essentiels",
        center: { x: midPoint[0], y: midPoint[1], projection: "EPSG:4326" },
        zoom: 13,
        layersOptions: {
            "GEOGRAPHICALGRIDSYSTEMS.ETATMAJOR40": {}
        },
        mapEventsOptions: {
            mapLoaded: function () {
                var mapResultLib = mapResult.getLibMap();  
                var mapResultView = mapResultLib.getView();
                mapResultView.setZoom(13);

                // Désactiver toutes les interactions de la carte
                mapResultLib.getInteractions().forEach(interaction => interaction.setActive(false));

                // Création de la couche pour le masque de la zone grisée en dehors du polygone
                Graphic.addMaskLayer(mapResultLib, polygonDelimitedCoordinates);

                // Ajouter les lignes de délimitation de l'Auvergne Rhône-Alpes à la carte
                Graphic.addFrontierLineLayer(mapResultLib, polygonDelimitedCoordinates);

                // Afficher le text de la distance entre les deux points
                var distance = Utils.haversine(pointCoord[1], pointCoord[0], coords[1], coords[0]);
                var distanceUnit = "km";
                if(distance < 1) {
                    distance *= 1000;
                    distanceUnit = "m";
                }
                // Projeter le point médian
                var midPointProjected = ol.proj.fromLonLat(midPoint);

                // Ajouter le point médian avec texte de distance
                var midPointFeature = new ol.Feature(new ol.geom.Point(midPointProjected));
                var midPointStyle = new ol.style.Style({
                    text: new ol.style.Text({
                        text: `Vous êtes à ${distance.toFixed(2)} ${distanceUnit} du point`,
                        font: '15px Arial',
                        fill: new ol.style.Fill({ color: 'white' }),
                        backgroundFill: new ol.style.Fill({ color: 'rgba(0, 0, 0, 0.7)' }),
                        padding: [5, 5, 5, 5],
                        offsetY: -20
                    }),
                });
                midPointFeature.setStyle(midPointStyle);

                // Ajouter la couche
                var vectorLayer = new ol.layer.Vector({
                    source: new ol.source.Vector({
                        features: [midPointFeature]
                    }),
                    zIndex: 5
                });

                mapResultLib.addLayer(vectorLayer);

                // Suppression des contrôles de zoom de la mini-carte
                Utils.deleteZoomButonOnMap(mapResultLib);

                // Ajouter un point à la position où le joueur à cliquer
                var pointCoordinates = ol.proj.fromLonLat([coords[0], coords[1]]); 
                var point = new ol.geom.Point(pointCoordinates);
                var feature = new ol.Feature(point);

                // Définir le style du point (cercle rouge avec bordure noire)
                var stylePoint = Graphic.createCircleStyle(10, 'red', 'black', 2);
                var mapLayer = new ol.layer.Vector({
                    source: new ol.source.Vector({
                        features: [feature]
                    }),
                    style: stylePoint,
                    zIndex: 2
                });

                mapResultLib.addLayer(mapLayer);  // Ajouter la couche contenant le point

                // Style pour le cercle bleu
                var circleStyle = Graphic.createCircleStyle(10, 'blue', 'black', 2);
                mapHelper.centerOnPointToFound(mapResultLib, pointCoord, circleStyle, isMobile);
            }
        }
    });
}


/**
 * Permet de créer la miniMap 
 * @returns la miniMap
 */
function createMiniMap() {
    // Initialisation de la mini-carte
    return Gp.Map.load("miniMap", {
        apiKey: "cartes,essentiels",
        center: { x: pointCoord[0], y: pointCoord[1], projection: "EPSG:4326" },  // Coordonnée du point à afficher
        zoom: 13,
        layersOptions: {
            "ORTHOIMAGERY.ORTHOPHOTOS": {}
        },
        mapEventsOptions: {
            mapLoaded: afterInitMiniMap  // Appel de la fonction après l'initialisation de la mini-carte
        }
    });
}

/**
 * Permet de charger des options de la carte une fois initialisée
 */
function afterInitMiniMap() {
    var miniMapLib = miniMap.getLibMap();
    var miniMapView = miniMapLib.getView();

    // Définir les niveaux de zoom min et max
    var zoomMin = 13 - tailleCarteATrouver;
    var zoomMax = (tailleCarteATrouver != 0) ? 15 : 13;

    // Initialiser la carte avec le zoom maximal
    miniMapView.setMinZoom(zoomMin);
    miniMapView.setMaxZoom(zoomMax);
    miniMapView.setZoom(zoomMax);

    // Supprimer les contrôles de zoom par défaut
    Utils.deleteZoomButonOnMap(miniMapLib);

    // Désactiver le déplacement sur la carte (pas de drag)
    miniMapLib.getInteractions().forEach(function (interaction) {
        if (interaction instanceof ol.interaction.DragPan) {
            interaction.setActive(false);
        }
        if (interaction instanceof ol.interaction.MouseWheelZoom) {
            interaction.setActive(false);
        }
    });

    // Ajouter un point à la position du point qu'on recherche
    var pointCoordinates = ol.proj.fromLonLat([pointCoord[0], pointCoord[1]]);
    var point = new ol.geom.Point(pointCoordinates);
    var feature = new ol.Feature(point);

    var mapLayer = new ol.layer.Vector({
        source: new ol.source.Vector({
            features: [feature]
        }),
        style: graphicUserPoint
    });
    miniMapLib.addLayer(mapLayer);

    // Lancer l'animation de dézoom après un délai
    setTimeout(function () {
        miniMapView.animate(
            { zoom: zoomMin, duration: 2000 } // Animation vers le zoom minimal
        );
    }, 100); // Délai court pour laisser le temps à la carte de s'initialiser correctement

    // Afficher ou cacher le slider de zoom si on est autorisé a en utilser
    if (tailleCarteATrouver != 0 && !isMobile) {
        document.getElementById("zoomBarContainer").style.display = 'flex';
        Utils.setupZoomSlider(miniMapView, zoomMin, zoomMax);
    } else {
        document.getElementById("zoomBarContainer").style.display = 'none';
    }
}


/**
 * Permet de créer une map dédié pour le responsive
 * @returns une map responsive
 */
function createResponsiveMiniMap() {
        // Initialisation de la mini-carte
        return Gp.Map.load("miniMapOpened", {
            apiKey: "cartes,essentiels",
            center: { x: pointCoord[0], y: pointCoord[1], projection: "EPSG:4326" },  // Coordonnée du point à afficher
            zoom: 13,
            layersOptions: {
                "ORTHOIMAGERY.ORTHOPHOTOS": {}
            },
            mapEventsOptions: {
                mapLoaded: afterInitResponsiveMiniMap  // Appel de la fonction après l'initialisation de la mini-carte
            }
        });
    }
    
    function afterInitResponsiveMiniMap() {
        var responsiveMiniMapLib = responsiveMiniMap.getLibMap();
        var responsiveMiniMapView = responsiveMiniMapLib.getView();
        
        // Définir les niveaux de zoom min et max
        var zoomMin = 13 - tailleCarteATrouver;
        var zoomMax = (tailleCarteATrouver != 0) ? 15 : 13;
    
        // Initialiser la carte avec le zoom maximal
        responsiveMiniMapView.setMinZoom(zoomMin);
        responsiveMiniMapView.setMaxZoom(zoomMax);
        responsiveMiniMapView.setZoom(zoomMax);

        // Désactiver le déplacement sur la carte
        responsiveMiniMapLib.getInteractions().forEach(function (interaction) {
            if (interaction instanceof ol.interaction.DragPan) {
                interaction.setActive(false);
            }
        });
    
        // Ajouter un point à la mini-carte à la position de La Bastille
        var pointCoordinates = ol.proj.fromLonLat([pointCoord[0], pointCoord[1]]); // Coordonnées du point à chercher
        var point = new ol.geom.Point(pointCoordinates);
        var feature = new ol.Feature(point);
    
        // Définir le style du point (cercle rouge avec bordure noire)
        var mapLayer = new ol.layer.Vector({
            source: new ol.source.Vector({
                features: [feature]
            }),
            style: graphicUserPoint
        });
        responsiveMiniMapLib.addLayer(mapLayer);  // Ajouter la couche contenant le point
        
}

