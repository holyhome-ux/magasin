<?php
// ============================================
// FICHIER : connexion_bd.php (meme se renommer connexion_db.php)
// Role : se connecter a la base de donnees
// Ce fichier est inclus dans tous les autres fichiers php
// ============================================

// Informations pour se connecter a MySQL
$hote = "localhost";       // adresse du serveur (toujours localhost en local)
$utilisateur = "root";     // nom d'utilisateur MySQL (root par defaut en local)
$mot_de_passe_bd = "";     // mot de passe MySQL (vide par defaut avec XAMPP)
$base = "magasin";         // nom de la base de donnees

// On essaie de se connecter
$connexion = mysqli_connect($hote, $utilisateur, $mot_de_passe_bd, $base);

// Si la connexion echoue, on affiche un message et on arrete tout
if (!$connexion) {
    die("Erreur de connexion a la base de donnees : " . mysqli_connect_error());
}

// Si on arrive ici, la connexion est reussie
// On configure l'encodage pour les caracteres speciaux (accents etc.)
mysqli_set_charset($connexion, "utf8");
?>