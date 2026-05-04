# Système de gestion de magasin

Projet web en PHP/MySQL pour gérer un petit magasin.



<img src="1.png" alt="">
<img src="2.png" alt="">
<img src="3.png" alt="">
<img src="4.png" alt="">

## Description

L’application permet de gérer :

* les utilisateurs (inscription / connexion)
* les clients
* les articles
* les ventes
* l’historique des ventes

## Fonctionnalités

* Authentification avec mot de passe haché
* Ajout et liste des clients
* Ajout et liste des articles (prix en FCFA)
* Création de ventes (client + article + quantité)
* Historique des ventes avec total général

## Structure rapide

* `connexion_bd.php` : connexion à la base
* `connexion.php` : login
* `inscription.php` : création de compte
* `accueil.php` : menu principal
* `listeclient.php` : clients
* `voirarticles.php` : articles
* `formulairevente.php` : vente
* `listeventes.php` : historique
* `magasin.sql` : base de données

## Base de données

Tables principales :

* `users`
* `client`
* `article`
* `commande`
* `ligne`

---
