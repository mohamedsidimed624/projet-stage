-- Création de la base de données
CREATE DATABASE IF NOT EXISTS entreprise_db;
USE entreprise_db;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);
-- Table : services
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_client VARCHAR(100),
    email_client VARCHAR(100),
    numero_telephone VARCHAR(20),
    titre VARCHAR(100) NOT NULL,
    description TEXT,
    type_id INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (type_id) REFERENCES types_services(id) ON DELETE CASCADE
);
-- Tables : demandes formations
CREATE TABLE demandes_formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT,
    id_formation INT,
    statut ENUM('en attente', 'validée', 'refusée') DEFAULT 'en attente',
    date_demande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur),
    FOREIGN KEY (id_formation) REFERENCES formations(id_formation)
);

-- Table : messages du formulaire de contact
CREATE TABLE messages_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table : utilisateur
CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    id_formation INT,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    numero_telephone VARCHAR(20),
    password VARCHAR(100),
    niveau VARCHAR(50),
    age VARCHAR(20),
    role ENUM('admin', 'utilisateur') DEFAULT 'utilisateur',
    FOREIGN KEY (id_formation) REFERENCES formations(id_formation)
);

-- Table : formations
CREATE TABLE formations (
    id_formation INT AUTO_INCREMENT PRIMARY KEY,
    nom_formation VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    frais DECIMAL(10,2),
    duree VARCHAR(50)
);


-- Table : paiement
CREATE TABLE paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT,
    frais DECIMAL(10,2),
    numero_telephone VARCHAR(20),
    methode_paiement VARCHAR(50),
    preuve_paiement VARCHAR(255),
    date_paiement DATE DEFAULT CURRENT_DATE,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur)
);

CREATE TABLE demandes_formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT,
    id_formation INT,
    statut ENUM('en attente', 'validée', 'refusée') DEFAULT 'en attente',
    date_demande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur),
    FOREIGN KEY (id_formation) REFERENCES formations(id_formation)
);
CREATE TABLE types_services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);