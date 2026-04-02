document.getElementById("btnSupprimer").addEventListener("click", function(event) {
    event.preventDefault(); // Empêcher la redirection

    // Cacher le bouton supprimer
    document.getElementById("btnSupprimer").style.display = "none";

    // Affiche la pop-up de confirmation
    document.querySelector(".supprimer-compte-confirmation").style.display = "flex";

    // Ecouter si on click sur annulé
    document.querySelector(".lien-reprendre").addEventListener("click", function() {
        // Cacher la popUp
        document.querySelector(".supprimer-compte-confirmation").style.display = "none";
        // Réafficher le bouton 
        document.getElementById("btnSupprimer").style.display = "block";
    });

    // Ecouter si on click sur supprimé
    document.querySelector(".lien-su").addEventListener("click", function() {
        // On redirige vers la page principale
        window.location.href = "./?ctrl=suprim"; 
    });
});

// Si l'utilisateur click en dehors de la popUp on la ferme
window.addEventListener("click", function(event) {
    var popUp = document.querySelector(".supprimer-compte-confirmation");
    
    // Vérifie si la popUp est affichée
    var popUpStyle = window.getComputedStyle(popUp);
    
    // Si la popUp est visible et que l'utilisateur click en dehors
    if (popUpStyle.display === "flex" && !popUp.contains(event.target) && !event.target.closest('#btnSupprimer')) {
        // Ferme la popUp et on affiche de nouveau le bouton supprimer
        popUp.style.display = "none";
        document.getElementById("btnSupprimer").style.display = "block";
    }
});