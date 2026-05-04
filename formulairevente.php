<?php
// ============================================
// FICHIER : formulairevente.php
// Role : effectuer une vente en choisissant un client, un article et une quantite
// ============================================

include("verifier_session.php");
include("connexion_bd.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["effectuer_vente"])) {
    $id_client = isset($_POST["id_client"]) ? intval($_POST["id_client"]) : 0;
    $id_article = isset($_POST["id_article"]) ? intval($_POST["id_article"]) : 0;
    $quantite = isset($_POST["quantite"]) ? intval($_POST["quantite"]) : 0;
    $date = date("Y-m-d");

    if ($id_client <= 0 || $id_article <= 0 || $quantite <= 0) {
        $message = "erreur:Veuillez choisir un client, un article et une quantite valide.";
    } else {
        mysqli_begin_transaction($connexion);

        $requete_commande = $connexion->prepare("INSERT INTO commande (id_client, date) VALUES (?, ?)");
        $requete_commande->bind_param("is", $id_client, $date);
        $commande_ok = $requete_commande->execute();

        if ($commande_ok) {
            $id_comm = $connexion->insert_id;
            $requete_ligne = $connexion->prepare("INSERT INTO ligne (id_comm, id_article, quantite) VALUES (?, ?, ?)");
            $requete_ligne->bind_param("iii", $id_comm, $id_article, $quantite);
            $ligne_ok = $requete_ligne->execute();

            if ($ligne_ok) {
                mysqli_commit($connexion);
                $message = "succes:Vente enregistre avec succes.";
            } else {
                mysqli_rollBack($connexion);
                $message = "erreur:Impossible d'enregistrer la ligne de vente.";
            }
        } else {
            mysqli_rollBack($connexion);
            $message = "erreur:Impossible de creer la commande.";
        }
    }
}

// Recuperation des clients et des articles pour les listes deroulantes
$liste_clients = mysqli_query($connexion, "SELECT id_client, nom, prenom FROM client ORDER BY nom ASC");
$liste_articles = mysqli_query($connexion, "SELECT id_article, design, prix FROM article ORDER BY design ASC");

$nombre_clients = $liste_clients ? mysqli_num_rows($liste_clients) : 0;
$nombre_articles = $liste_articles ? mysqli_num_rows($liste_articles) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Effectuer une vente - Magasin</title>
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
        <h1>Effectuer une vente</h1>

        <?php
        if ($message !== "") {
            $parties = explode(":", $message, 2);
            $type = $parties[0];
            $texte = $parties[1];

            if ($type === "succes") {
                echo '<div class="message-succes">' . $texte . '</div>';
            } else {
                echo '<div class="message-erreur">' . $texte . '</div>';
            }
        }
        ?>

        <?php if ($nombre_clients == 0 || $nombre_articles == 0): ?>
            <div class="message-erreur">
                <?php if ($nombre_clients == 0): ?>Aucun client disponible. Ajoutez des clients d'abord.<?php endif; ?>
                <?php if ($nombre_articles == 0): ?>Aucun article disponible. Ajoutez des articles d'abord.<?php endif; ?>
            </div>
        <?php else: ?>
            <div class="formulaire">
                <form method="POST" action="formulairevente.php">

                    <div class="champ">
                        <label for="id_client">Client :</label>
                        <select id="id_client" name="id_client">
                            <option value="0">-- Choisissez un client --</option>
                            <?php while ($client = mysqli_fetch_assoc($liste_clients)): ?>
                                <option value="<?php echo $client['id_client']; ?>"><?php echo htmlspecialchars($client['nom'] . ' ' . $client['prenom']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="champ">
                        <label for="id_article">Article :</label>
                        <select id="id_article" name="id_article">
                            <option value="0">-- Choisissez un article --</option>
                            <?php while ($article = mysqli_fetch_assoc($liste_articles)): ?>
                                <?php $prix_cfa = number_format($article['prix'], 0, ',', ' ') . ' FCFA'; ?>
                                <option value="<?php echo $article['id_article']; ?>"><?php echo htmlspecialchars($article['design'] . ' (' . $prix_cfa . ')'); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="champ">
                        <label for="quantite">Quantité :</label>
                        <input type="number" id="quantite" name="quantite" min="1" value="1">
                    </div>

                    <input type="hidden" name="effectuer_vente" value="1">
                    <button type="submit" class="bouton-valider">Enregistrer la vente</button>
                </form>
            </div>
        <?php endif; ?>

        <p><a href="accueil.php" class="lien-retour">Retour à l'accueil</a></p>
    </div>

</body>
</html>
