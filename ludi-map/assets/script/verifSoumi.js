$(document).ready(function() {
    $("*[id='retourEmail']").hide();
    $("*[id='retourPseudo']").hide();
    try {
        $("*[id='retourMotDePasse']").hide();
        $("*[id='conteneurMotDePasseSecondaire']").hide();
        $("*[id='retourMotDePasseSecondaire']").hide();
    } catch (e) {
        console.log(e);
    }
    // document.getElementById("formulaire").addEventListener("submit", verification);
    document.getElementById("email").addEventListener("input", controleValiditeEmail);
});

/**
 * Vérifie la validité du formulaire
 * @returns {boolean} renvoie true si le formulaire est valide et peut donc être soumis
 */
function verification() {
    const password = document.getElementById("motDePassePrincipale").value;
    /* // Vérification du pseudo
    const feedback = document.getElementById("retourPseudo");
    const username = document.getElementById("pseudo").value;
    let userValid = false;
    if (username.length <= 3) {
        feedback.textContent = "Le pseudo doit contenir au moins 3 caractères";
        feedback.style.color = "#EC2626";
    }

    // Appel AJAX
    fetch(`?ctrl=register&username=${encodeURIComponent(username)}`)
        .then(response => response.json())
        .then(data => {
            if (data.available) {
                feedback.textContent = data.message; // "Pseudo disponible"
                feedback.style.color = "#3E8E41";
                userValid = true;
            } else {
                feedback.textContent = data.message; // "Pseudo indisponible"
                feedback.style.color = "#EC2626";
            }
        })
        .catch(error => {
            feedback.textContent = "Une erreur est survenue. Veuillez réessayer.";
            feedback.style.color = "#EC2626";
            console.error('Erreur AJAX :', error);
        });

    var formvalid = userValid
        && emailValide();*/


    return emailValide() && mdpValide() && pseudoValide();
}

/**
 * Vérifie la validité de l'adresse e-mail
 * @returns {boolean}
 */
function emailValide() {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailPattern.test(document.querySelector('#email').value)
}

/**
 * Affiche le feedback en fonction de la validité de l'adresse e-mail
 */
function controleValiditeEmail() {
    document.getElementById("retourEmail").innerHTML =
        `<img src="assets/img/${emailValide() ? "valide.svg" : "invalide.svg"}">
        <p style="color: ${emailValide() ? "#3E8E41" : "#EC2626"}">Adresse e-mail valide</p>`;
    $("*[id='retourEmail']").show();
}

/**
 * Vérifie si le mot de passe est valide
 * @returns {boolean}
 */
function mdpValide() {
    const password = document.getElementById("motDePassePrincipale").value;
    const egal = password === document.getElementById('motDePasseSecondaire').value;
    const allValid = /[A-Z]/.test(password)
        && /[a-z]/.test(password)
        && /[0-9]/.test(password)
        && /[-_!@#$%^&*(),.?":{}|<>]/.test(password)
        && password.length >= 8;
    return egal && allValid;
}
/**
 * Vérifie si le pseudo est valide
 * @returns {boolean}
 */
function pseudoValide() {
    const username = document.getElementById("pseudo").value;
    return !/ /.test(username);
}
