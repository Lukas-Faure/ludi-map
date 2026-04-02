$(document).ready(function() {
    $("*[id='retourEmail']").hide();
    $("*[id='retourMotDePasse']").hide();
    document.getElementById("motDePasseSecondaire").addEventListener("input", controle);
    document.getElementById("email").addEventListener("input", controleValiditeEmail);
    function controle() {
        const password = document.getElementById("motDePasseSecondaire").value;
        const feedback = document.getElementById("retourMotDePasse");

        // Règles à valider
        const rules = [
            {
                test: password.length >= 8,
                message: "Contient au moins 8 caractères",
            },
            {
                test: /[A-Z]/.test(password),
                message: "Contient au moins une majuscule",
            },
            {
                test: /[a-z]/.test(password),
                message: "Contient au moins une minuscule",
            },
            {
                test: /[0-9]/.test(password),
                message: "Contient au moins un chiffre",
            },
            {
                test: /[-_!@#$%^&*(),.?":{}|<>]/.test(password),
                message: "Contient au moins un caractère spécial",
            },
        ];

        // Générer dynamiquement les messages
        const errorMessages = `
        <ul>
            ${rules
            .map(
                (rule) => `
                <li style="color: ${rule.test ? "#3E8E41" : "#EC2626"}">
                    <img style="width: 0.9em; height: 0.9em;" src="assets/img/${rule.test ? "valide.svg" : "invalide.svg"}">
                    ${rule.message}
                </li>
            `
            )
            .join("")}
        </ul>
    `;
        // Afficher le feedback
        feedback.innerHTML = errorMessages;

        const allValid = /[A-Z]/.test(password)
            && /[a-z]/.test(password)
            && /[0-9]/.test(password)
            && /[-_!@#$%^&*(),.?":{}|<>]/.test(password)
            && password.length >= 8;
        if (allValid) {
            $("*[id='conteneurMotDePasseSecondaire']").show();
            $("*[id='retourMotDePasse']").hide();
        } else {
            $("*[id='conteneurMotDePasseSecondaire']").hide();
            $("*[id='retourMotDePasseSecondaire']").hide();
            $("*[id='retourMotDePasse']").show();
        }
    }

});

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
        `<img class="valid" src="assets/img/${emailValide() ? "valide.svg" : "invalide.svg"}">
        <p style="color: ${emailValide() ? "#3E8E41" : "#EC2626"}">Adresse e-mail valide</p>`;
    $("*[id='retourEmail']").show();
}

/**
 * Vérifie si le mot de passe est valide
 * @returns {boolean}
 */
function mdpValide() {
    const password = document.getElementById('motDePasseSecondaire').value;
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