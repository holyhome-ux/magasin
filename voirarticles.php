<?php
// ============================================
// FICHIER : voirarticles.php
// Role : afficher la liste des articles et permettre d'en ajouter
// ============================================

// On verifie que l'utilisateur est connecte
include("verifier_session.php");

// On se connecte a la base de donnees
include("connexion_bd.php");

// Variable pour les messages
$message = "";

// On verifie si le formulaire d'ajout d'article a ete envoye
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ajouter_article"])) {

    // On recupere les valeurs du formulaire
    $design = $_POST["design"];
    $prix = $_POST["prix"];
    $categorie = $_POST["categorie"];

    // On verifie que les champs obligatoires sont remplis
    if (empty($design) || empty($prix)) {
        $message = "erreur:Le nom et le prix de l'article sont obligatoires.";
    } else {
        // On insere le nouvel article dans la base de donnees
        $requete = "INSERT INTO article (design, prix, categorie) VALUES ('$design', '$prix', '$categorie')";
        $resultat = mysqli_query($connexion, $requete);

        if ($resultat) {
            $message = "succes:Article ajoute avec succes.";
        } else {
            $message = "erreur:Erreur lors de l'ajout de l'article.";
        }
    }
}

// On recupere tous les articles dans la base de donnees
$requete_liste = "SELECT * FROM article ORDER BY id_article DESC";
$liste_articles = mysqli_query($connexion, $requete_liste);

// On compte combien d'articles il y a
$nombre_articles = mysqli_num_rows($liste_articles);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Articles - Magasin</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <!-- En-tete -->
    <div class="entete">
        <img src="uac.jpg" alt="logo gauche" class="logo">
        <div class="titre-principal">BIENVENU SUR LE MAGASIN</div>
        <img src="eneam.jpeg" alt="logo droite" class="logo">
    </div>

    <!-- Contenu -->
    <div class="contenu">
        <h1>Liste des articles</h1>

        <?php
        // Affichage du message s'il existe
        if ($message !== "") {
            $parties = explode(":", $message, 2);
            if ($parties[0] === "succes") {
                echo '<div class="message-succes">' . $parties[1] . '</div>';
            } else {
                echo '<div class="message-erreur">' . $parties[1] . '</div>';
            }
        }
        ?>

        <?php
        // Si aucun article dans la base, on affiche un message et invite a en ajouter
        if ($nombre_articles == 0) {
            echo '<div class="message-erreur">Aucun article trouve. Veuillez ajouter des articles.</div>';
        }
        ?>

        <!-- Bouton pour afficher ou cacher le formulaire d'ajout -->
        <button class="bouton-afficher" onclick="afficherFormulaire('formulaire-ajout')">
            Ajouter un article
        </button>

        <!-- Formulaire d'ajout d'article (cache par defaut) -->
        <div id="formulaire-ajout" class="zone-formulaire-ajout">
            <div class="formulaire">
                <h2>Nouvel article</h2>
                <form method="POST" action="voirarticles.php">

                    <div class="champ">
                        <label for="design">Nom de l'article :</label>
                        <input type="text" id="design" name="design" placeholder="Ex: Stylo bille">
                    </div>

                    <div class="champ">
                        <label for="prix">Prix (FCFA) :</label>
                        <input type="number" id="prix" name="prix" placeholder="Ex: 500 FCFA" step="0.01" min="0">
                    </div>

                    <div class="champ">
                        <label for="categorie">Categorie :</label>
                        <input type="text" id="categorie" name="categorie" placeholder="Ex: Fourniture">
                    </div>

                    <!-- Ce champ cache permet de savoir que c'est ce formulaire qui a ete envoye -->
                    <input type="hidden" name="ajouter_article" value="1">

                    <button type="submit" class="bouton-valider">Enregistrer l'article</button>
                </form>
            </div>
        </div>

        <?php
        // On affiche le tableau seulement s'il y a des articles
        if ($nombre_articles > 0) {
        ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prix (FCFA)</th>
                    <th>Categorie</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // On parcourt chaque article et on l'affiche dans une ligne du tableau
                while ($article = mysqli_fetch_assoc($liste_articles)) {
                    $prix_cfa = number_format($article['prix'], 0, ',', ' ') . ' FCFA';
                    echo "<tr>";
                    echo "<td>" . $article['id_article'] . "</td>";
                    echo "<td>" . $article['design'] . "</td>";
                    echo "<td>" . $prix_cfa . "</td>";
                    echo "<td>" . $article['categorie'] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <?php } ?>

    </div>

    <!-- Navigation en bas de page -->
    <div class="navigation">
        <a href="accueil.php">Accueil</a>
        <a href="listeclient.php">Clients</a>
        <a href="listeventes.php">Ventes</a>
        <a href="formulairevente.php">Effectuer une vente</a>
        <a href="deconnexion.php">Deconnexion</a>
    </div>

</body>
</html>