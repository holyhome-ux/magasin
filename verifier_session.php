<?php
// ============================================
// FICHIER : verifier_session.php
// Role : verifier si l'utilisateur est connecte
// Si non connecte, on le renvoie vers la page de connexion
// Ce fichier est inclus au debut de chaque page protegee
// ============================================

// On demarre la session pour acceder aux variables de session
session_start();

// On verifie si la variable "connecte" existe dans la session
// Cette variable est creee lors de la connexion reussie
if (!isset($_SESSION['connecte']) || $_SESSION['connecte'] !== true) {
    // L'utilisateur n'est pas connecte, on le renvoie a la connexion
    header("Location: connexion.php");
    exit(); // Tres important : on arrete le reste du code
}
?>