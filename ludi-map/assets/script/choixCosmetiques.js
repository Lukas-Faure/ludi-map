/**
 * Initialisation au chargement de la page
 */
window.addEventListener('DOMContentLoaded', () => {
    initializeRadioGroups();
    document.getElementById('btnReset').addEventListener('click',function reset() {
        resetRadioGroupStyles('avatar');
        resetRadioGroupStyles('decoration');
    });
});

/**
 * Initialise les styles pour chaque groupe de boutons radio
 */
function initializeRadioGroups() {
    // Gérer les radios pour le groupe Avatar
    setupRadioGroup('avatar');

    // Gérer les radios pour le groupe Décoration
    setupRadioGroup('decoration');
}

/**
 * Configure un groupe de boutons radio
 * @param {string} groupName - Le nom du groupe de boutons radio (attribut `name`)
 */
function setupRadioGroup(groupName) {
    // Sélectionne tous les boutons radio du groupe
    const radioButtons = document.querySelectorAll(`input[name="${groupName}"]`);

    // Ajoute un écouteur à chaque radio
    radioButtons.forEach(radio => {
        radio.addEventListener('change', () => {
            updateRadioGroupStyles(groupName, radio);
        });

        // Si un radio est sélectionné par défaut, applique le style
/*        if (radio.checked) {
            updateRadioGroupStyles(groupName, radio);
        }*/
    });
}

/**
 * Met à jour les styles d'un groupe de boutons radio
 * @param {string} groupName - Le nom du groupe de boutons radio
 * @param {HTMLElement} selectedRadio - Le bouton radio actuellement sélectionné
 */
function updateRadioGroupStyles(groupName, selectedRadio) {
    // Réinitialise les styles pour tout le groupe
    document.querySelectorAll(`input[name="${groupName}"]`).forEach(radio => {
        const parentLabel = radio.closest('label');
        if (parentLabel) {
            parentLabel.classList.remove('selected');
        }
    });

    // Ajoute la classe 'selected' au label associé au bouton sélectionné
    const parentLabel = selectedRadio.closest('label');
    if (parentLabel) {
        parentLabel.classList.add('selected');
    }
}
function resetRadioGroupStyles(groupName) {
    // Réinitialise les styles pour tout le groupe
    console.log('reset');
    document.querySelectorAll(`input[name="${groupName}"]`).forEach(radio => {
        const parentLabel = radio.closest('label');
        if (parentLabel) {
            parentLabel.classList.remove('selected');
        }
    });
}
