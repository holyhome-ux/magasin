<?php
// ============================================
// FICHIER : connexion.php
// Role : permettre a un utilisateur de se connecter
// ============================================

// On demarre la session pour pouvoir stocker des variables de session
session_start();

// Si l'utilisateur est deja connecte, on le renvoie directement a l'accueil
if (isset($_SESSION['connecte']) && $_SESSION['connecte'] === true) {
    header("Location: accueil.php");
    exit();
}

// On inclut le fichier de connexion a la base de donnees
include("connexion_bd.php");

// Variable pour stocker un message a afficher
$message = "";

// On verifie si le formulaire a ete envoye
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // On recupere ce que l'utilisateur a saisi
    $login = $_POST["login"];
    $mot_de_passe = $_POST["mot_de_passe"];

    // On verifie que les champs ne sont pas vides
    if (empty($login) || empty($mot_de_passe)) {
        $message = "erreur:Veuillez remplir tous les champs.";
    } else {
        // Vérifier que la connexion BD est établie
        if (!$connexion) {
            $message = "erreur:Erreur de connexion à la base de données.";
        } else {
            // On cherche l'utilisateur avec ce login dans la base de donnees (avec requete preparee)
            $requete = $connexion->prepare("SELECT id_user, login, mot_de_passe FROM users WHERE login = ?");
            $requete->bind_param("s", $login);
            $requete->execute();
            $resultat = $requete->get_result();

            if ($resultat->num_rows == 1) {
                // On recupere les donnees de l'utilisateur trouve
                $utilisateur = $resultat->fetch_assoc();

                // On verifie si le mot de passe saisi correspond au mot de passe stocke
                if (password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
                    // Mot de passe correct, on connecte l'utilisateur
                    $_SESSION['connecte'] = true;
                    $_SESSION['login'] = $utilisateur['login'];
                    $_SESSION['id_user'] = $utilisateur['id_user'];

                    // On redirige vers la page d'accueil
                    header("Location: accueil.php");
                    exit();
                } else {
                    // Mauvais mot de passe
                    $message = "erreur:Login ou mot de passe incorrect.";
                }
            } else {
                // Aucun utilisateur trouve avec ce login
                $message = "erreur:Login ou mot de passe incorrect.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Magasin</title>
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
        <h1>Se connecter</h1>

        <?php
        // On affiche le message si necessaire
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

        <!-- Formulaire de connexion -->
        <div class="formulaire">
            <form method="POST" action="connexion.php">

                <div class="champ">
                    <label for="login">Login :</label>
                    <input type="text" id="login" name="login" placeholder="Votre login">
                </div>

                <div class="champ">
                    <label for="mot_de_passe">Mot de passe :</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Votre mot de passe">
                </div>

                <button type="submit" class="bouton-valider">Se connecter</button>
            </form>
        </div>

        <!-- Lien vers inscription -->
        <p>Pas encore de compte ? <a href="inscription.php" class="lien-retour">S'inscrire</a></p>
    </div>

</body>
</html>