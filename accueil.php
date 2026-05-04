<?php
// ============================================
// FICHIER : accueil.php
// Role : page principale du magasin avec le menu
// Accessible seulement si connecte
// ============================================

// On verifie que l'utilisateur est connecte
// Si non, il est redirige vers connexion.php
include("verifier_session.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Magasin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- En-tete avec logos et titre -->
    <div class="entete">
        <img src="uac.jpg" alt="logo gauche" class="logo">
        <div class="titre-principal">BIENVENU SUR LE MAGASIN</div>
        <img src="eneam.jpeg" alt="logo droite" class="logo">
    </div>

    <!-- Contenu principal : le menu du magasin -->
    <div class="contenu">

        <!-- Message d'accueil personnalise avec le login -->
        <p>Connecte en tant que : <strong><?php echo $_SESSION['login']; ?></strong></p>

        <!-- Les quatre options principales du magasin -->
        <!-- Chaque lien renvoie vers la page correspondante -->

        <h2><a href="voirarticles.php" class="menu-option">Articles</a></h2>

        <h2><a href="listeventes.php" class="menu-option">Ventes</a></h2>

        <h2><a href="formulairevente.php" class="menu-option">Effectuer une vente</a></h2>

        <h2><a href="listeclient.php" class="menu-option">Liste clients</a></h2>

        <!-- Lien de deconnexion -->
        <p style="margin-top: 30px;">
            <a href="deconnexion.php" class="lien-retour">Se deconnecter</a>
        </p>
    </div>

</body>
</html>