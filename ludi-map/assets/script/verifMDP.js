
$(document).ready(function() {
    $("*[id='retourMotDePasse']").hide();
    $("*[id='conteneurMotDePasseSecondaire']").hide();
    $("*[id='retourMotDePasseSecondaire']").hide();
    document.getElementById("motDePassePrincipale").addEventListener("input", controle);
    document.getElementById("motDePasseSecondaire").addEventListener("input", controleEgalite);
    function controle() {
        const password = document.getElementById("motDePassePrincipale").value;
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
                    <img src="assets/img/${rule.test ? "valide.svg" : "invalide.svg"}">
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
    function controleEgalite() {
        document.getElementById('retourMotDePasseSecondaire').innerHTML = `<img src="assets/img/${mdpCorrespondant() ? "valide.svg" : "invalide.svg"}"><p style="color: ${mdpCorrespondant() ? "#3E8E41" : "#EC2626"}">Correspondence des mots de passe</p>`;
        $("*[id='retourMotDePasseSecondaire']").show();
    }
    function mdpCorrespondant() {
        return document.getElementById('motDePassePrincipale').value === document.getElementById('motDePasseSecondaire').value;
    }

});
