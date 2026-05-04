<?php
// ============================================
// FICHIER : deconnexion.php
// Role : deconnecter l'utilisateur et detruire sa session
// ============================================

// On demarre la session pour pouvoir y acceder
session_start();

// On detruit toutes les variables de session
session_destroy();

// On renvoie l'utilisateur vers la page de connexion
header("Location: connexion.php");
exit();
?>