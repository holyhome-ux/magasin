<?php
// ============================================
// FICHIER : listeclient.php
// Role : afficher la liste des clients et permettre d'en ajouter
// ============================================

// On verifie que l'utilisateur est connecte
include("verifier_session.php");

// On se connecte a la base de donnees
include("connexion_bd.php");

// Variable pour les messages
$message = "";

// On verifie si le formulaire d'ajout de client a ete envoye
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ajouter_client"])) {

    // On recupere les valeurs du formulaire
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $age = $_POST["age"];
    $adresse = $_POST["adresse"];
    $ville = $_POST["ville"];
    $mail = $_POST["mail"];

    // On verifie que les champs obligatoires sont remplis
    if (empty($nom) || empty($prenom)) {
        $message = "erreur:Le nom et le prenom du client sont obligatoires.";
    } else {
        // On insere le nouveau client dans la base de donnees
        $requete = "INSERT INTO client (nom, prenom, age, adresse, ville, mail) 
                    VALUES ('$nom', '$prenom', '$age', '$adresse', '$ville', '$mail')";
        $resultat = mysqli_query($connexion, $requete);

        if ($resultat) {
            $message = "succes:Client ajoute avec succes.";
        } else {
            $message = "erreur:Erreur lors de l'ajout du client.";
        }
    }
}

// On recupere tous les clients dans la base de donnees
$requete_liste = "SELECT * FROM client ORDER BY nom ASC";
$liste_clients = mysqli_query($connexion, $requete_liste);

// On compte le nombre de clients
$nombre_clients = mysqli_num_rows($liste_clients);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients - Magasin</title>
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
        <h1>Liste des clients</h1>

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
        // Si aucun client, on invite a en ajouter
        if ($nombre_clients == 0) {
            echo '<div class="message-erreur">Aucun client trouve. Veuillez ajouter des clients.</div>';
        }
        ?>

        <!-- Bouton pour afficher ou cacher le formulaire d'ajout -->
        <button class="bouton-afficher" onclick="afficherFormulaire('formulaire-client')">
            Ajouter un client
        </button>

        <!-- Formulaire d'ajout de client (cache par defaut) -->
        <div id="formulaire-client" class="zone-formulaire-ajout">
            <div class="formulaire">
                <h2>Nouveau client</h2>
                <form method="POST" action="listeclient.php">

                    <div class="champ">
                        <label for="nom">Nom :</label>
                        <input type="text" id="nom" name="nom" placeholder="Nom de famille">
                    </div>

                    <div class="champ">
                        <label for="prenom">Prenom :</label>
                        <input type="text" id="prenom" name="prenom" placeholder="Prenom">
                    </div>

                    <div class="champ">
                        <label for="age">Age :</label>
                        <input type="number" id="age" name="age" placeholder="Age" min="0">
                    </div>

                    <div class="champ">
                        <label for="adresse">Adresse :</label>
                        <input type="text" id="adresse" name="adresse" placeholder="Adresse">
                    </div>

                    <div class="champ">
                        <label for="ville">Ville :</label>
                        <input type="text" id="ville" name="ville" placeholder="Ville">
                    </div>

                    <div class="champ">
                        <label for="mail">Email :</label>
                        <input type="email" id="mail" name="mail" placeholder="email@exemple.com">
                    </div>

                    <!-- Champ cache pour identifier ce formulaire -->
                    <input type="hidden" name="ajouter_client" value="1">

                    <button type="submit" class="bouton-valider">Enregistrer le client</button>
                </form>
            </div>
        </div>

        <?php
        // On affiche le tableau seulement s'il y a des clients
        if ($nombre_clients > 0) {
        ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Age</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // On parcourt chaque client et on l'affiche dans une ligne du tableau
                while ($client = mysqli_fetch_assoc($liste_clients)) {
                    echo "<tr>";
                    echo "<td>" . $client['id_client'] . "</td>";
                    echo "<td>" . $client['nom'] . "</td>";
                    echo "<td>" . $client['prenom'] . "</td>";
                    echo "<td>" . $client['age'] . "</td>";
                    echo "<td>" . $client['adresse'] . "</td>";
                    echo "<td>" . $client['ville'] . "</td>";
                    echo "<td>" . $client['mail'] . "</td>";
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
        <a href="voirarticles.php">Articles</a>
        <a href="listeventes.php">Ventes</a>
        <a href="formulairevente.php">Effectuer une vente</a>
        <a href="deconnexion.php">Deconnexion</a>
    </div>

</body>
</html>