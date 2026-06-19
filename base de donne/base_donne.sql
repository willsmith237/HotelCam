-- =========================================
-- CREATION DE LA BASE DE DONNEES HOTELCAM
-- =========================================
--DROP DATABASE hotelcam;
CREATE DATABASE hotelcam;
USE hotelcam;

-- =========================================
-- HOTEL
-- =========================================
--drop table if exists hotel;
CREATE TABLE hotel (
    id_hotel INT AUTO_INCREMENT PRIMARY KEY,
    nom_hotel VARCHAR(100),
    nombre_etoile VARCHAR(100),
    region VARCHAR(100),
    ville VARCHAR(100),
    descriptions TEXT,
    nombre_chambre INT,
    documents varchar(255),
    statut_hotel BOOLEAN default 1
);

-- =========================================
-- ADMIN HOTEL
-- =========================================
--drop table if exists admin_hotel;
CREATE TABLE admin_hotel (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    telephone VARCHAR(20),
    mot_passe VARCHAR(255),
    statut_admin_hotel BOOLEAN default 1,
    id_hotel INT UNIQUE,

    FOREIGN KEY (id_hotel)
    REFERENCES hotel(id_hotel)
);

-- =========================================
-- EMPLOYER
-- =========================================
--drop table if exists employer;

CREATE TABLE employer (
    id_employer INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    fonction VARCHAR(50),
    telephone VARCHAR(20),
    mot_passe VARCHAR(255),
    statut_employer BOOLEAN default 1,
    id_hotel INT,
    id_commande INT,
    id_reservation INT,

    FOREIGN KEY (id_hotel)
    REFERENCES hotel(id_hotel),
   
    FOREIGN KEY (id_reservation)
    REFERENCES reservation(id_reservation)
);

-- =========================================
-- CLIENT
-- =========================================
--drop table if exists clients;
CREATE TABLE clients (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    telephone VARCHAR(20),
    mot_passe VARCHAR(255),
    statut_client BOOLEAN default 1
);

-- =========================================
-- ABONNEMENT
-- =========================================
--drop table if exists abonnement;

CREATE TABLE abonnement (
    id_abonnement INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATE,
    date_fin DATE,
    formule ENUM('basic', 'basic', 'premium', 'gold'),
    prix DECIMAL(10,2),
    statut_abonnement BOOLEAN default 1,
    id_hotel INT,

    FOREIGN KEY (id_hotel)
    REFERENCES hotel(id_hotel)
);

-- =========================================
-- ESPACE
-- =========================================
--drop table if exists espace;

CREATE TABLE espace (
    id_espace INT AUTO_INCREMENT PRIMARY KEY,
    statut ENUM('disponible', 'occupe', 'maintenance'),
    statut_espace BOOLEAN default 1,
    id_hotel INT,

    FOREIGN KEY (id_hotel)
    REFERENCES hotel(id_hotel)
);

-- =========================================
-- CHAMBRE
-- =========================================
--drop table if exists chambre;

CREATE TABLE chambre (
    id_chambre INT AUTO_INCREMENT PRIMARY KEY,
    numero INT,
    prix DECIMAL(10,2),
    statuts VARCHAR(50),
    type_chambre VARCHAR(50),
    images VARCHAR(255),
    statut_chambre BOOLEAN default 1,
    id_espace INT UNIQUE,

    FOREIGN KEY (id_espace)
    REFERENCES espace(id_espace)
);

-- =========================================
-- SALLE
-- =========================================
--drop table if exists salle;

CREATE TABLE salle (
    id_salle INT AUTO_INCREMENT PRIMARY KEY,
    numero INT,
    prix DECIMAL(10,2),
    statuts VARCHAR(50),
    type_salle VARCHAR(50),
    categorie VARCHAR(100),
    images VARCHAR(255),
    statut_salle BOOLEAN default 1,
    id_espace INT UNIQUE,

    FOREIGN KEY (id_espace)
    REFERENCES espace(id_espace)
);

-- =========================================
-- TABLE RESTAURANT
-- =========================================
drop table if exists table_restaurant;

-- CREATE TABLE table_restaurant (
--     id_table INT AUTO_INCREMENT PRIMARY KEY,
--     numero_table INT,
--     images VARCHAR(255),
--     statut_table_restaurant BOOLEAN default 1,
--     id_espace INT UNIQUE,

--     FOREIGN KEY (id_espace)
--     REFERENCES espace(id_espace)
-- );


--DROP TABLE IF EXISTS ligne_reservation;
create table  ligne_reservation (
    id_espace_reservation INT AUTO_INCREMENT PRIMARY KEY,
    prix_total DECIMAL(10,2),
    id_espace INT,
    id_reservation INT,

    FOREIGN KEY (id_espace)
    REFERENCES espace(id_espace),

    FOREIGN KEY (id_reservation)
    REFERENCES reservation(id_reservation)
);
-- =========================================
-- RESERVATION
-- =========================================
--drop table if exists reservation;

CREATE TABLE reservation (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,
    date_reservation DATE,
    date_arrive DATE,
    date_depart DATE,
    statut VARCHAR(50),
    statut_reservation BOOLEAN default 1,
    id_client INT,


    FOREIGN KEY (id_client)
    REFERENCES client(id_client)

);

-- Ajouter les colonnes manquantes dans la table reservation
ALTER TABLE reservation ADD COLUMN date_validation DATETIME NULL AFTER date_depart;
ALTER TABLE reservation ADD COLUMN statut_paiement ENUM('en_attente', 'paye', 'expire') DEFAULT 'en_attente' AFTER statut;
 ALTER TABLE reservation ADD COLUMN id_employer INT NULL AFTER id_client;

-- =======================================
-- MENU
-- =========================================
--drop table if exists menu;

-- CREATE TABLE menu (
--     id_menu INT AUTO_INCREMENT PRIMARY KEY,
--     nom VARCHAR(100),
--     descriptions TEXT,
--     prix_total DECIMAL(10,2),
--     type_menu ENUM('restaurant', 'bar', 'special'),
--     disponible BOOLEAN DEFAULT TRUE,
--     images VARCHAR(255),
--     date_ajoute DATE,
--     statut_menu BOOLEAN default 1,
--     id_hotel INT,

--     FOREIGN KEY (id_hotel)
--     REFERENCES hotel(id_hotel)
-- );

-- =========================================
-- PLAT / BOISSON
-- =========================================
--drop table if exists plat_boisson;
-- CREATE TABLE plat_boisson (
--     id_plat INT AUTO_INCREMENT PRIMARY KEY,
--     nom_plat VARCHAR(100),
--     descriptions TEXT,
--     prix_plat DECIMAL(10,2),
--     images VARCHAR(255),
--     statut_plat_boisson BOOLEAN default 1,
--     id_menu INT,

--     FOREIGN KEY (id_menu)
--     REFERENCES menu(id_menu)
-- );

-- =========================================
-- COMMANDE
-- =========================================
--drop table if exists commande;

-- CREATE TABLE commande (
--     id_commande INT AUTO_INCREMENT PRIMARY KEY,
--     date_commande DATE,
--     statut VARCHAR(50),
--     statut_commande BOOLEAN default 1,
--     id_client INT,
--     id_menu INT,

--     FOREIGN KEY (id_client)
--     REFERENCES clients(id_client),

--     FOREIGN KEY (id_menu)
--     REFERENCES menu(id_menu)
-- );

-- =========================================
-- PAIEMENT
-- =========================================
--drop table if exists paiement;

CREATE TABLE paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    montant DECIMAL(10,2),
    date_paiement DATE,
    mode_paiement ENUM('cash', 'orange_money', 'mobile_money', 'carte_bancaire'),
    statut_paiement BOOLEAN default 1,
    id_reservation INT NULL,

    FOREIGN KEY (id_reservation)
    REFERENCES reservation(id_reservation)
    ON DELETE SET NULL
);

-- =========================================
-- NOTIFICATION
-- =========================================
--drop table if exists super_admin;

CREATE Table super_admin(
    id_super INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100)UNIQUE,
    prenom VARCHAR(100)UNIQUE,
    email VARCHAR(100) UNIQUE,
    telephone VARCHAR(20)UNIQUE,
    mot_passe VARCHAR(255),
    statut_super_admin BOOLEAN default 1
    
);

-- =========================================
-- NOTIFICATION
-- =========================================
--drop table if exists notifications;

CREATE TABLE notifications (
    id_notification INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150),
    messages TEXT,
    type_notification ENUM('reservation', 'commande', 'paiement', 'systeme'),
    statut ENUM('lu', 'non_lu'),
    date_notification DATETIME,
    priorite ENUM('faible', 'moyenne', 'haute'),
    statut_notifications BOOLEAN default 1,

    id_client INT NULL,
    id_paiement INT NULL,
    id_reservation INT NULL,
    id_hotel INT NULL,

    FOREIGN KEY (id_client)
    REFERENCES client(id_client),

    FOREIGN KEY (id_paiement)
    REFERENCES paiement(id_paiement),

    FOREIGN KEY (id_reservation)
    REFERENCES reservation(id_reservation),

    FOREIGN KEY (id_hotel)
    REFERENCES hotel(id_hotel)
);