<?php
// ============================================
// FICHIER : listeventes.php
// Role : afficher la liste des ventes effectuees
// ============================================

include("verifier_session.php");
include("connexion_bd.php");

// Requete pour recuperer toutes les ventes avec les details
$requete_ventes = "
    SELECT
        c.id_comm,
        c.date,
        cl.nom,
        cl.prenom,
        a.design,
        l.quantite,
        a.prix,
        (l.quantite * a.prix) as total_ligne
    FROM commande c
    JOIN client cl ON c.id_client = cl.id_client
    JOIN ligne l ON c.id_comm = l.id_comm
    JOIN article a ON l.id_article = a.id_article
    ORDER BY c.date DESC, c.id_comm DESC
";

$resultat_ventes = mysqli_query($connexion, $requete_ventes);
$nombre_ventes = mysqli_num_rows($resultat_ventes);

// Calcul du total general
$total_general = 0;
if ($resultat_ventes) {
    mysqli_data_seek($resultat_ventes, 0); // Reset pointer
    while ($vente = mysqli_fetch_assoc($resultat_ventes)) {
        $total_general += $vente['total_ligne'];
    }
    mysqli_data_seek($resultat_ventes, 0); // Reset pointer again
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ventes - Magasin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- En-tete -->
    <div class="entete">
        <img src="uac.jpg" alt="logo gauche" class="logo">
        <div class="titre-principal">BIENVENU SUR LE MAGASIN</div>
        <img src="eneam.jpeg" alt="logo droite" class="logo">
    </div>

    <!-- Contenu principal -->
    <div class="contenu">
        <h1>Historique des ventes</h1>

        <?php if ($nombre_ventes == 0): ?>
            <div class="message-erreur">Aucune vente enregistree pour le moment.</div>
        <?php else: ?>
            <div style="margin-bottom: 20px;">
                <strong>Total des ventes : <?php echo number_format($total_general, 0, ',', ' ') . ' FCFA'; ?></strong>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Article</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Total ligne</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $current_commande = null;
                    while ($vente = mysqli_fetch_assoc($resultat_ventes)):
                        $prix_unitaire = number_format($vente['prix'], 0, ',', ' ') . ' FCFA';
                        $total_ligne = number_format($vente['total_ligne'], 0, ',', ' ') . ' FCFA';
                        $client_nom = htmlspecialchars($vente['nom'] . ' ' . $vente['prenom']);
                        $article_nom = htmlspecialchars($vente['design']);
                    ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($vente['date'])); ?></td>
                            <td><?php echo $client_nom; ?></td>
                            <td><?php echo $article_nom; ?></td>
                            <td><?php echo $vente['quantite']; ?></td>
                            <td><?php echo $prix_unitaire; ?></td>
                            <td><?php echo $total_ligne; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <p><a href="accueil.php" class="lien-retour">Retour à l'accueil</a></p>
    </div>

</body>
</html>