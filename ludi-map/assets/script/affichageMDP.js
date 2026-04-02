const eyeButtons = document.getElementsByClassName("eyeButton");

// Fonction pour gérer le changement d'état de l'oeil
function toggleEyeState(event) {
    const eyeButton = event.target;
    const fieldset = eyeButton.closest("fieldset");
    const password = fieldset.querySelector("input");
    const eyeIcons = fieldset.getElementsByClassName("eye");

    Array.from(eyeIcons).forEach(eyeIcon => {
        
        if (eyeIcon.style.display == "none") {

            eyeIcon.style.display = "block";
    
        } else {
    
            eyeIcon.style.display = "none";
        }
    });

    if (password.type == "password") {

        password.type = "text";

    } else {

        password.type = "password";
    }
}

// Ajouter l'écouteur d'événements pour les boutons oeil
Array.from(eyeButtons).forEach(eyeButton => eyeButton.addEventListener("click", toggleEyeState));
