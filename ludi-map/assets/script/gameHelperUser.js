document.addEventListener('DOMContentLoaded', () => {
    const helpButton = document.getElementById('helpButton');
    const helpOverlay = document.getElementById('helpOverlay');
    const closeHelpButton = document.getElementById('closeHelpButton');

    // Id des éléments html qui doivent être ciblé par les aide
    const elements = {
        mapTooltip: document.getElementById('mapDiv'),
        miniMapTooltip: document.getElementById('miniMap'),
    };

    // Les id des text qui contiennent des informations d'aide
    const tooltips = {
        mapTooltip: document.getElementById('mapTooltip'),
        miniMapTooltip: document.getElementById('miniMapTooltip'),
    };

    // Si challenge alors on rajoute les aides pour timer et nombre de points
    if (isChallenge) {
        elements.timerTooltip = document.getElementById('timer');
        elements.nbPointsTooltip = document.getElementById('numberPoint');
        tooltips.timerTooltip = document.getElementById('timerTooltip');
        tooltips.nbPointsTooltip = document.getElementById('nbPointsTooltip');
    }

    /**
     * Fonction pour afficher la superposition et positionner les tooltips
     */
    function showHelpOverlay() {
        helpOverlay.style.display = 'block';

        // Positionner chaque tooltip au centre de son parent
        Object.keys(elements).forEach((key) => {
            const parent = elements[key]; 
            const tooltip = tooltips[key];

            // Obtenir les dimensions et la position de l'élément html qu'on cible
            const parentRect = parent.getBoundingClientRect();

            // Obtenir les dimensions du texte d'aide
            const tooltipWidth = tooltip.offsetWidth;
            const tooltipHeight = tooltip.offsetHeight;

            // Calculer la position pour centrer la tooltip dans l'élément parent (utile pour la carte et mini-carte)
            let left = parentRect.left + (parentRect.width / 2) - (tooltipWidth / 2);
            let top = parentRect.top + (parentRect.height / 2) - (tooltipHeight / 2);

            // Dans le cas du timer et du nombre de points on décale manuellement pour la visibilité
            if (key === 'timerTooltip') {
                top += 40; // + permet de descendre
            }

            if (key === 'nbPointsTooltip') {
                left -= 30; // - permet d'aller a gauche 
                top += 100; 
            }

            // Intervenir sur le style pour positionner
            tooltip.style.position = 'absolute';
            tooltip.style.left = `${left}px`;
            tooltip.style.top = `${top}px`;

            // Afficher l'aide
            tooltip.style.display = 'block';
        });
    }

    /**
     * Fonction pour masquer l'overlay d'aide
     */
    function hideHelpOverlay() {
        helpOverlay.style.display = 'none';

        Object.values(tooltips).forEach((tooltip) => {
            tooltip.style.display = 'none';
        });
    }

    // Afficher l'overlay au clic sur le bouton ?
    helpButton.addEventListener('click', showHelpOverlay);

    // Masquer la l'overlay au clic sur le bouton fermer
    closeHelpButton.addEventListener('click', hideHelpOverlay);

    // Masquer la l'overlay au clic en dehors des tooltips
    helpOverlay.addEventListener('click', (event) => {
        if (event.target === helpOverlay) {
            hideHelpOverlay();
        }
    });
});