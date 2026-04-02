
/**
 * Calculer la distance entre les deux points
 * @param lat1 latitude du premier point
 * @param lon1 longitude du premier point
 * @param lat2 latitude du second point
 * @param lon2 longitude du second point
 * @returns la distance en Km
 */
export function haversine(lat1, lon1, lat2, lon2) {
    const R = 6371;  // Rayon de la Terre en kilomètres
    const φ1 = lat1 * Math.PI / 180;  // Conversion des degrés en radians
    const φ2 = lat2 * Math.PI / 180;
    const Δφ = (lat2 - lat1) * Math.PI / 180;
    const Δλ = (lon2 - lon1) * Math.PI / 180;

    const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
              Math.cos(φ1) * Math.cos(φ2) *
              Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

    return R * c;  // La distance en kilomètres
}

/**
 * Permet de définir le zoom en fonction d'une distance
 * @param distanceHaversine distance a affiché pour laquelle il faut définir le zoom
 * @returns le zoom 
 */
export function calculZoomLevel(distanceHaversine, isMobile) {
    var zoomLevel;
    if(isMobile) {
        if (distanceHaversine < 2) {
            zoomLevel = 15; 
        } else if (distanceHaversine < 5) {
            zoomLevel = 14; 
        } else if (distanceHaversine < 9) {
            zoomLevel = 13; 
        } 
        else if (distanceHaversine < 19) {
            zoomLevel = 12; 
        }
        else if (distanceHaversine < 35) {
            zoomLevel = 11;
        }
        else if (distanceHaversine < 50) {
            zoomLevel = 10; 
        }
        else if (distanceHaversine < 100) {
            zoomLevel = 9; 
        }
        else if (distanceHaversine < 200) {
            zoomLevel = 8; 
        }
        else if (distanceHaversine < 300) {
            zoomLevel = 7; 
        }
        else {
            zoomLevel = 6; 
        }
    }
    else {
        if (distanceHaversine < 2) {
            zoomLevel = 14; 
        } else if (distanceHaversine < 5) {
            zoomLevel = 13; 
        } else if (distanceHaversine < 9) {
            zoomLevel = 12; 
        } 
        else if (distanceHaversine < 19) {
            zoomLevel = 11; 
        }
        else if (distanceHaversine < 35) {
            zoomLevel = 10;
        }
        else if (distanceHaversine < 50) {
            zoomLevel = 9; 
        }
        else if (distanceHaversine < 100) {
            zoomLevel = 8; 
        }
        else if (distanceHaversine < 200) {
            zoomLevel = 7; 
        }
        else if (distanceHaversine < 300) {
            zoomLevel = 6; 
        }
        else {
            zoomLevel = 5; 
        }
    }
    return zoomLevel
}

/**
 * Permet de supprimer les boutons zoom et dezoom de la map courante
 */
export function deleteZoomButonOnMap(libMap) {
    var controls = libMap.getControls();
    controls.forEach(function (control) {
        if (control instanceof ol.control.Zoom) {
            libMap.removeControl(control); // Supprimer les contrôles de zoom
        }
        
    });
}

/**
 * Permet de supprimer le bouton de rotation en haut a gauche de la map
 * @param libMap 
 */
export function deleteRotationControl(libMap) {
    libMap.getControls().forEach(function (control) {
        if (control instanceof ol.control.Rotate) {
            libMap.removeControl(control); // Supprime le contrôle de rotation
        }
    });
}

/**
 * Fonction qui permet de faire un timer du nombre passé en paramètre à 0
 * @param timerElement element timer qui cible l'élément HTML correspondant qui contient le timer
 * @param time le temps du timer en secondes
 * @param onEndCallback fonction à appeler lorsque le timer atteint 0
 * @return {Object} Un objet contenant l'identifiant de l'intervalle et une méthode pour récupérer le temps restant
 */
export function timer(timerElement, time, onEndCallback) {
    // Convertir le temps initial en minutes et secondes
    var minutes = Math.floor(time / 60);
    var seconds = time % 60;

    // Mettre à jour l'affichage du temps
    timerElement.textContent = formatTime(minutes, seconds);

    // Variable pour stocker le temps restant
    let remainingTime = time;

    // Créer un intervalle pour mettre à jour le timer chaque seconde
    var interval = setInterval(function() {
        remainingTime--;

        // Convertir le nouveau temps en minutes et secondes
        minutes = Math.floor(remainingTime / 60);
        seconds = remainingTime % 60;
        timerElement.textContent = formatTime(minutes, seconds);

        // Lorsque le temps est <= à 10sec alors on passe le timer en rouge
        if (remainingTime === 10) {
            timerElement.style.color = "red";
            timerElement.classList.add("shake");
        }

        if (remainingTime === 9) {
            timerElement.classList.remove("shake");
        }

        // Lorsque le temps est à 0, arrêter le timer
        if (remainingTime <= 0) {
            clearInterval(interval);
            timerElement.textContent = "00:00";

            // Appeler la fonction callback
            if (typeof onEndCallback === 'function') {
                onEndCallback();
            }
        }
    }, 1000); // Mise à jour toutes les secondes

    // Retourne un objet contenant l'identifiant de l'intervalle et une méthode pour récupérer le temps restant
    return {
        intervalId: interval,
        getRemainingTime: function() {
            return remainingTime;
        }
    };
}

/**
 * Fonction pour démarrer un timer qui compte les secondes écoulées depuis son lancement
 * @return Un objet avec une méthode pour récupérer le temps écoulé et arrêter le timer
 */
export function createCountTime() {
    let startTime = new Date(); // Stocker l'heure de début
    let intervalId = setInterval(() => {}, 1000); // Intervalle qui tourne inutilement, si besoin pour stopper manuellement

    return {
        /**
         * Récupère le temps écoulé en secondes
         * @return Temps écoulé en secondes
         */
        getCountTime: function() {
            let currentTime = new Date();
            return Math.floor((currentTime - startTime) / 1000);
        },
        /**
         * Arrête le timer
         */
        stop: function() {
            clearInterval(intervalId); // Arrêter l'intervalle
        }
    };
}



/**
 * Fonction pour formater le temps sous forme 'mm:ss'
 * @param minutes nombre de minutes 
 * @param seconds nombre de second
 * @returns 
 */
export function formatTime(minutes, seconds) {
    return (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
}



/**
* Fonction pour vérifier si un point est dans un polygone
* @param point point qu'on veut vérifier
* @param polygon polygon dans lequel on vérifie
* @returns vrai si le point est dans le polygon faux sinon
*/
function isPointInPolygon(point, polygon) {
    return polygon.intersectsCoordinate(point);
}

/**
* Génère un point aléatoire à l'intérieur d'un polygone.
*
* @param polygon - Le polygone dans lequel générer le point.
* @returns Le point généré sous forme de [longitude, latitude].
*/
export function generateRandomPointInPolygon(polygon) {
    // Définir les limites du polygone (min et max en latitude et longitude)
    var extent = polygon.getExtent();
    var minLon = extent[0];
    var minLat = extent[1];
    var maxLon = extent[2];
    var maxLat = extent[3];

    var randomLon, randomLat;

    // Générer un point aléatoire
    do {
        randomLon = minLon + Math.random() * (maxLon - minLon);
        randomLat = minLat + Math.random() * (maxLat - minLat);
    } while (!isPointInPolygon([randomLon, randomLat], polygon));

    return [randomLon, randomLat];
}

/**
 * Fonction qui permet de setup le slider de zoom et permet de modifier le zoom
 * @param Vue 
 * @param zoomMin 
 * @param zoomMax 
 */
export function setupZoomSlider(view, zoomMin, zoomMax) {
    const zoomSlider = document.getElementById("zoomSlider");

    // Mise à jour du zoom de la carte en fonction de la position du slider
    zoomSlider.addEventListener("input", function () {
        const percentage = parseInt(zoomSlider.value, 10) / 100;
        const newZoom = zoomMin + percentage * (zoomMax - zoomMin);

        // Mettre à jour le zoom de la carte
        view.setZoom(newZoom);
    });

    // Synchroniser le slider avec le zoom initial de la carte
    function updateSliderPosition(currentZoom) {
        const percentage = ((currentZoom - zoomMin) / (zoomMax - zoomMin)) * 100;
        zoomSlider.value = percentage;
    }

    // Mettre à jour le slider à chaque changement de résolution
    view.on("change:resolution", function () {
        updateSliderPosition(view.getZoom());
    });

    // Initialiser la position du slider
    updateSliderPosition(view.getZoom());
}
