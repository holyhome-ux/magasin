<?php
// ============================================
// FICHIER : inscription.php
// Role : permettre a un nouvel utilisateur de creer un compte
// ============================================

// On inclut le fichier de connexion a la base de donnees
include("connexion_bd.php");

// Variable pour stocker un message a afficher
$message = "";

// On verifie si le formulaire a ete envoye (bouton clique)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // On recupere ce que l'utilisateur a tape dans les champs
    $login = $_POST["login"];
    $mot_de_passe = $_POST["mot_de_passe"];
    $confirmation = $_POST["confirmation"];

    // On verifie que les champs ne sont pas vides
    if (empty($login) || empty($mot_de_passe) || empty($confirmation)) {
        $message = "erreur:Veuillez remplir tous les champs.";

    // On verifie que les deux mots de passe correspondent
    } elseif ($mot_de_passe !== $confirmation) {
        $message = "erreur:Les deux mots de passe ne correspondent pas.";

    } else {
        // Vérifier que la connexion BD est établie
        if (!$connexion) {
            $message = "erreur:Erreur de connexion à la base de données.";
        } else {
            // On verifie si le login existe deja dans la base de donnees (avec requete preparee)
            $requete_verif = $connexion->prepare("SELECT id_user FROM users WHERE login = ?");
            $requete_verif->bind_param("s", $login);
            $requete_verif->execute();
            $resultat_verif = $requete_verif->get_result();

            if ($resultat_verif->num_rows > 0) {
                // Ce login est deja pris
                $message = "erreur:Ce login est deja utilise. Choisissez-en un autre.";
            } else {
                // On chiffre le mot de passe avant de le stocker (securite de base)
                $mot_de_passe_chiffre = password_hash($mot_de_passe, PASSWORD_DEFAULT);

                // On insere le nouvel utilisateur dans la table users (avec requete preparee)
                $requete_insertion = $connexion->prepare("INSERT INTO users (login, mot_de_passe) VALUES (?, ?)");
                $requete_insertion->bind_param("ss", $login, $mot_de_passe_chiffre);
                $resultat = $requete_insertion->execute();

                if ($resultat) {
                    // Inscription reussie - redirection automatique vers la connexion apres 2 secondes
                    header("refresh:2;url=connexion.php");
                    $message = "succes:Compte cree avec succes ! Redirection vers la connexion...";
                } else {
                    $message = "erreur:Une erreur s'est produite. Reessayez.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Magasin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- En-tete de la page -->
    <div class="entete">
        <img src="uac.jpg" alt="logo gauche" class="logo">
        <div class="titre-principal">BIENVENU SUR LE MAGASIN</div>
        <img src="eneam.jpeg" alt="logo droite" class="logo">
    </div>

    <!-- Contenu principal -->
    <div class="contenu">
        <h1>Creer un compte</h1>

        <?php
        // On affiche le message s'il existe
        if ($message !== "") {
            // On separe le type du texte avec les deux points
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

        <!-- Formulaire d'inscription -->
        <div class="formulaire">
            <form method="POST" action="inscription.php">

                <div class="champ">
                    <label for="login">Login :</label>
                    <input type="text" id="login" name="login" placeholder="Choisissez un login">
                </div>

                <div class="champ">
                    <label for="mot_de_passe">Mot de passe :</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Choisissez un mot de passe">
                </div>

                <div class="champ">
                    <label for="confirmation">Confirmer le mot de passe :</label>
                    <input type="password" id="confirmation" name="confirmation" placeholder="Repetez le mot de passe">
                </div>

                <button type="submit" class="bouton-valider">Creer mon compte</button>
            </form>
        </div>

        <!-- Lien vers la connexion -->
        <p>Vous avez deja un compte ? <a href="connexion.php" class="lien-retour">Se connecter</a></p>
    </div>

</body>
</html>