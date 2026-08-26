CREATE DATABASE IF NOT EXISTS projetweb;
USE projetweb;

-- --------------------------------------------------------
-- 1. Table Utilisateur
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client', 'agent', 'responsable') NOT NULL DEFAULT 'client',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- 2. Table Categorie
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom_categorie VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

-- --------------------------------------------------------
-- 3. Table Equipement
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS equipement (
    id_equipement INT AUTO_INCREMENT PRIMARY KEY,
    id_categorie INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    prix_journalier DECIMAL(10,2) NOT NULL,
    stock_actuel INT NOT NULL DEFAULT 0,
    seuil_alerte INT NOT NULL DEFAULT 0,
    etat ENUM('disponible', 'en location', 'maintenance', 'endommagé') NOT NULL DEFAULT 'disponible',
    FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- --------------------------------------------------------
-- 4. Table Location
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS location (
    id_location INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    date_demande DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    statut ENUM('en attente', 'validée', 'terminée', 'annulée') NOT NULL DEFAULT 'en attente',
    montant_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    frais_additionnels DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    date_retour_effective DATE NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- --------------------------------------------------------
-- 5. Table de liaison Ligne_Location
-- (Pour relier plusieurs équipements à une même location)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS ligne_location (
    id_location INT NOT NULL,
    id_equipement INT NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id_location, id_equipement),
    FOREIGN KEY (id_location) REFERENCES location(id_location) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_equipement) REFERENCES equipement(id_equipement) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- --------------------------------------------------------
-- Insertion de données de test (Utilisateurs)
-- Mots de passe hashés par défaut (ici le mot de passe est 'password')
-- --------------------------------------------------------
INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role) VALUES 
('Admin', 'Responsable', 'responsable@projetweb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'responsable'),
('Agent', 'Location', 'agent@projetweb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent'),
('Client', 'Test', 'client@projetweb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client');

-- --------------------------------------------------------
-- Insertion de données de test (Catégories)
-- --------------------------------------------------------
INSERT INTO categorie (nom_categorie, description) VALUES 
('Informatique', 'Ordinateurs, tablettes, serveurs'),
('Audiovisuel', 'Caméras, micros, projecteurs'),
('Mobilier', 'Bureaux, chaises, stands');

-- --------------------------------------------------------
-- Insertion de données de test (Equipements)
-- --------------------------------------------------------
INSERT INTO equipement (id_categorie, nom, description, prix_journalier, stock_actuel, seuil_alerte, etat) VALUES 
(1, 'MacBook Pro M2', 'Ordinateur portable performant, 16Go RAM', 50.00, 10, 2, 'disponible'),
(2, 'Caméra Sony A7III', 'Caméra plein format 4K, sans objectif', 75.00, 5, 1, 'disponible'),
(3, 'Chaise Ergonomique', 'Chaise de bureau réglable pour longue durée', 10.00, 20, 5, 'disponible');
