<?php
// ============================================
// FICHIER : connexion_bd.php (meme se renommer connexion_db.php)
// Role : se connecter a la base de donnees
// Ce fichier est inclus dans tous les autres fichiers php
// ============================================

// Informations pour se connecter a MySQL
$hote = "localhost";       // adresse du serveur (toujours localhost en local)
$utilisateur = "magasin_user";     // nom d'utilisateur MySQL pour l'application
$mot_de_passe_bd = "Magasin@2026";     // mot de passe MySQL pour l'application
$base = "magasin";         // nom de la base de donnees

// On essaie de se connecter
try {
    $connexion = mysqli_connect($hote, $utilisateur, $mot_de_passe_bd, $base);
} catch (Exception $e) {
    $connexion = false;
    echo "<div style='background: red; color: white; padding: 10px;'>Erreur de connexion à la base de données : " . $e->getMessage() . "</div>";
}

// Si la connexion echoue, on affiche un message mais on continue (pour le debug)
if (!$connexion) {
    echo "<div style='background: red; color: white; padding: 10px;'>Erreur de connexion à la base de données : " . mysqli_connect_error() . "</div>";
    // die("Erreur de connexion a la base de donnees : " . mysqli_connect_error());
}

// Si on arrive ici, la connexion est reussie
// On configure l'encodage pour les caracteres speciaux (accents etc.)
if ($connexion) {
    mysqli_set_charset($connexion, "utf8");
}
?>