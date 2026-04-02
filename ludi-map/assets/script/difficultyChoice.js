/**
 * Initialisation au chargement de la page
 */
window.addEventListener('DOMContentLoaded', () => {
    initRadios();
    initSliders();
    initButtonListeners();
    setInitialDifficulty();
});

/**
 * Permet d'enlever l'attribut disabled de tout les éléments du formulaire afin de passer correctement les informations au controller
 */
document.getElementById('parametres').addEventListener('submit', function(event) {
    
    // Activer les sliders et les boutons de taille avant la soumission
    document.getElementById('sliderTemps').removeAttribute('disabled');
    document.getElementById('sliderLieux').removeAttribute('disabled');
    document.getElementById('grandi').removeAttribute('disabled');
    document.getElementById('moyeni').removeAttribute('disabled');
    document.getElementById('petiti').removeAttribute('disabled');

    // Activer tous les autres éléments
    const formElements = document.querySelectorAll('#parametres input, #parametres select, #parametres textarea');
    formElements.forEach(element => {
        element.removeAttribute('disabled');
    });

});



/**
 * Permet de mettre en couleur le bouton préselectionner par défaut
 */
function setInitialDifficulty() {
    // On récupère le niveau de difficulté selectionné par défaut
    const defaultDifficulty = document.querySelector('input[name="difficulty"]:checked');
    
    // Si un niveau de difficulté est selectionne, on applique les paramètres et les styles
    if (defaultDifficulty) {
        handleDifficultyChange(defaultDifficulty.id);
    }
}

/**
 * Permet d'initialiser les boutons radios
 */
function initRadios() {
    const defaultChecked = document.querySelector('input[type="radio"]:checked');
    if (defaultChecked) {
        defaultChecked.dispatchEvent(new Event('change'));
    }
}

/**
 * Permet d'initialiser les sliders
 */
function initSliders() {
    // Récupération des éléments sliders
    const sliderTemps = document.getElementById('sliderTemps');
    const sliderLieux = document.getElementById('sliderLieux');

    // Vérifier que le slider existe
    if (sliderTemps) {
        afficherValeurSlider(sliderTemps.value, 'sliderTempsValeur', timeUnit);
        // Lancer l'écouteur d'évenement du slider
        sliderTemps.addEventListener('input', () => {
            afficherValeurSlider(sliderTemps.value, 'sliderTempsValeur', timeUnit);
        });
    }

    // Vérifier que le slider existe
    if (sliderLieux) {
        afficherValeurSlider(sliderLieux.value, 'sliderLieuxValeur', pointUnit);
        // Lancer l'écouteur d'évenement du slider
        sliderLieux.addEventListener('input', () => {
            afficherValeurSlider(sliderLieux.value, 'sliderLieuxValeur', pointUnit);
        });
    }
}

/**
 * Permet d'initialiser les écouteurs des boutons
 */
function initButtonListeners() {
    // Écouteurs pour les niveaux de difficulté
    difficultiesName.forEach(difficulty => {
        const difficultyRadio = document.getElementById(difficulty);
        if (difficultyRadio) {
            difficultyRadio.addEventListener('change', () => handleDifficultyChange(difficulty));
        }
    });

    // Écouteur pour paramètre custom
    const personalizeCheckbox = document.querySelector('#personalise');
    if (personalizeCheckbox) {
        // Si checkbox de custom mode activé alors on active les éléments qui sont éditable
        personalizeCheckbox.addEventListener('change', () => togglePersonalization(personalizeCheckbox));
    }
}

/**
 * Gestion des changements de niveau de difficulté
 * @param difficulty 
 */
function handleDifficultyChange(difficulty) {

    // Permet de mettre les parametres en fonction de la difficulté en paramètre
    const {temps, lieux, tailleId } = difficultyMap[difficulty];
    document.querySelector('.perso').classList.add('masquer');

    // Afficher les paramètres
    afficherValeurSlider(temps, 'sliderTempsValeur', timeUnit);
    afficherValeurSlider(lieux, 'sliderLieuxValeur', pointUnit);

    // Sélectionne le bouton radio
    updateTailleChecked(difficulty, tailleId);
    cacherEtBloquer();
}

/**
 * Met à jour les styles de difficulté et des boutons radio
 * @param difficulty 
 * @param taille 
 */
function updateTailleChecked(difficulty, taille) {

    const tailleInputs = document.querySelectorAll('.perso input[type="radio"]');
    tailleInputs.forEach(input => input.checked = false);
    document.getElementById(`${taille}i`).checked = true;
}

/**
 * Active ou désactive la personnalisation
 * @param checkbox 
 */
function togglePersonalization(checkbox) {
    // Récupération des éléments
    const listeDiv = document.querySelector('.perso');
    const tailleInputs = listeDiv.querySelectorAll('input[type="radio"]');

    // Si la box est coché alors on active les éléments éditable par l'utilisateur
    if (checkbox.checked) {
        listeDiv.classList.remove('masquer');
        tailleInputs.forEach(input => input.disabled = false);

        enableSlider('sliderTemps');
        enableSlider('sliderLieux');
    }
}

/**
 *  Désactive les sliders et les options
 */
function cacherEtBloquer() {
    const listeDiv = document.querySelector('.perso');

    disableSlider('sliderTemps');
    disableSlider('sliderLieux');

    const tailleInputs = listeDiv.querySelectorAll('input[type="radio"]');
    tailleInputs.forEach(input => input.disabled = true);
}

/**
 * Affiche la valeur d'un slider
 * @param valeur la valeur à afficher
 * @param elementId l'id de l'élément
 * @param unit l'unité de la valeur
 */
function afficherValeurSlider(valeur, elementId, unit) {
    // Récupération de la valeur du slider
    const sliderValueDisplay = document.getElementById(elementId);
    
    // Cas où on est sur le slider du timer
    if (unit === timeUnit) {
        var formattedValue = '';
        if (valeur < 60) {
            // Si la valeur est inférieure à une minute, afficher en secondes
            formattedValue = `${valeur} sec`;
        }
        else if (valeur >= tempsMax) {
            // Si la valeur est égale à temps max seconde, afficher "Pas de limite de temps"
            formattedValue = "Pas de limite de temps";
        } 
        else {
            // Sinon afficher en minutes
            const minutes = Math.floor(valeur / 60);
            const seconds = valeur % 60;
            formattedValue = seconds === 0 
                ? `${minutes} min` 
                : `${minutes} min ${seconds} sec`;
        }
    
        sliderValueDisplay.textContent = formattedValue;
    } 
    // Sinon on est sur un slider autre
    else {
        sliderValueDisplay.textContent = `${valeur} ${unit}`;
    }
    document.getElementById(elementId.replace('Valeur', '')).value = valeur;
}

/**
 * // Active un slider par son ID
 * @param id 
 */
function enableSlider(id) {
    const slider = document.getElementById(id);
    if (slider) slider.removeAttribute('disabled');
}

/**
 * Désactive un slider par son ID
 * @param id 
 */
function disableSlider(id) {
    const slider = document.getElementById(id);
    if (slider) slider.setAttribute('disabled', 'disabled');
}
