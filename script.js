// ============================================
// FICHIER : script.js
// Role : petites actions interactives sur le site
// On n'utilise que le strict necessaire en JS
// ============================================

// Fonction pour afficher ou cacher le formulaire d'ajout
// On appelle cette fonction avec le bouton "Ajouter"
function afficherFormulaire(idElement) {
    var zone = document.getElementById(idElement);

    // Si la zone est cachee, on l'affiche. Sinon on la cache.
    if (zone.style.display === "none" || zone.style.display === "") {
        zone.style.display = "block";
    } else {
        zone.style.display = "none";
    }
}

// Fonction pour confirmer une action importante avant de continuer
// Retourne true si l'utilisateur confirme, false sinon
function confirmerAction(message) {
    return confirm(message);
}