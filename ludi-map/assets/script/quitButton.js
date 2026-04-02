document.getElementById("quitButton").addEventListener("click", function(event) {
    event.preventDefault(); // Empêcher la redirection

    // Cacher le bouton quitter
    document.getElementById("quitButton").style.display = "none";

    // Affiche la pop-up de confirmation
    document.querySelector(".quitter-partie-confirmation").style.display = "flex";

    // Ecouter si on click sur Reprendre
    document.querySelector(".lien-reprendre").addEventListener("click", function() {
        // Cacher la popUp
        document.querySelector(".quitter-partie-confirmation").style.display = "none";
        // Réafficher le bouton 
        document.getElementById("quitButton").style.display = "block";
    });

    // Ecouter si on click sur Quitter
    document.querySelector(".lien-quitter").addEventListener("click", function() {
        // On redirige vers la page principale
        window.location.href = "./index.php"; 
    });
});

// Si l'utilisateur click en dehors de la popUp on la ferme
window.addEventListener("click", function(event) {
    var popUp = document.querySelector(".quitter-partie-confirmation");
    
    // Vérifie si la popUp est affichée
    var popUpStyle = window.getComputedStyle(popUp);
    
    // Si la popUp est visible et que l'utilisateur click en dehors
    if (popUpStyle.display === "flex" && !popUp.contains(event.target) && !event.target.closest('#quitButton')) {
        // Ferme la popUp et on affiche de nouveau le bouton quitter
        popUp.style.display = "none";
        document.getElementById("quitButton").style.display = "block";
    }
});