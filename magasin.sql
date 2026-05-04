-- ============================================
-- BASE DE DONNEES : magasin
-- Auteur : débutant prudent
-- Description : création de toutes les tables
-- ============================================

-- On crée la base si elle n'existe pas encore
CREATE DATABASE IF NOT EXISTS magasin;

-- On sélectionne la base pour travailler dedans
USE magasin;

-- ============================================
-- TABLE : users
-- Contient les comptes pour se connecter au site
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

-- ============================================
-- TABLE : client
-- Contient les informations des clients du magasin
-- ============================================
CREATE TABLE IF NOT EXISTS client (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    age INT,
    adresse VARCHAR(255),
    ville VARCHAR(100),
    mail VARCHAR(150)
);

-- ============================================
-- TABLE : article
-- Contient les produits disponibles dans le magasin
-- ============================================
CREATE TABLE IF NOT EXISTS article (
    id_article INT AUTO_INCREMENT PRIMARY KEY,
    design VARCHAR(150) NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    categorie VARCHAR(100)
);

-- ============================================
-- TABLE : commande
-- Représente une vente passée par un client
-- id_client fait référence à la table client
-- ============================================
CREATE TABLE IF NOT EXISTS commande (
    id_comm INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    date DATE NOT NULL,
    FOREIGN KEY (id_client) REFERENCES client(id_client)
);

-- ============================================
-- TABLE : ligne
-- Représente les articles contenus dans une commande
-- Une commande peut avoir plusieurs lignes (plusieurs articles)
-- ============================================
CREATE TABLE IF NOT EXISTS ligne (
    id_comm INT NOT NULL,
    id_article INT NOT NULL,
    quantite INT NOT NULL,
    PRIMARY KEY (id_comm, id_article),
    FOREIGN KEY (id_comm) REFERENCES commande(id_comm),
    FOREIGN KEY (id_article) REFERENCES article(id_article)
);

-- ============================================
-- DONNEES DE TEST (optionnel, à supprimer si besoin)
-- Quelques données pour tester rapidement le site
-- ============================================

-- Un compte utilisateur de test (mot de passe : admin123)
INSERT INTO users (login, mot_de_passe) VALUES ('admin', '$2y$10$e0MYzXyjpJS7Pj4sm2xDvum4kC7mHxL6M5jJqHx.nFd7S8hGw6O.S');

-- Deux clients de test
INSERT INTO client (nom, prenom, age, adresse, ville, mail) VALUES
('Hounsinou', 'Oholiab', 21, 'Rue 10', 'Cotonou', 'holy@mail.com'),
('Doe', 'Jean', 30, 'Rue 5', 'Porto-Novo', 'jean@mail.com');

-- Deux articles de test
INSERT INTO article (design, prix, categorie) VALUES
('Stylo bille', 150.00, 'Fourniture'),
('Cahier 200 pages', 500.00, 'Fourniture');