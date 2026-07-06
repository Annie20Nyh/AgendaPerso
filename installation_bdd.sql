-- Fichier d'installation complet pour l'Agenda Étudiant
-- Base de données : gestion_etudiante2

-- Création de la base si elle n'existe pas (optionnel mais sécurisé)
CREATE DATABASE IF NOT EXISTS `gestion_etudiante2` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `gestion_etudiante2`;

-- Suppression des anciennes tables pour repartir à zéro
DROP TABLE IF EXISTS `TACHE`;
DROP TABLE IF EXISTS `EVENEMENT`;
DROP TABLE IF EXISTS `ETUDIANT`;

-- 1. Table ETUDIANT
CREATE TABLE `ETUDIANT` (
  `idEtudiant` VARCHAR(10) NOT NULL,
  `nomEtudiant` VARCHAR(100) NOT NULL,
  `prenomEtudiant` VARCHAR(100) NOT NULL,
  `emailEtudiant` VARCHAR(150) NOT NULL,
  `motDePasse` VARCHAR(255) NOT NULL,
  `statOrganisation` DECIMAL(5,2) DEFAULT 0.00,
  `telephone` VARCHAR(20) DEFAULT NULL,
  `universite` VARCHAR(150) DEFAULT NULL,
  `filiere` VARCHAR(100) DEFAULT NULL,
  `niveau` VARCHAR(30) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT 'default.png',
  PRIMARY KEY (`idEtudiant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 2. Table EVENEMENT
CREATE TABLE `EVENEMENT` (
  `idEvent` VARCHAR(10) NOT NULL,
  `idEtudiant` VARCHAR(10) NOT NULL,
  `titreEvent` VARCHAR(150) NOT NULL,
  `typeEvent` VARCHAR(50) NOT NULL,
  `dateHeureDebutEvent` DATETIME NOT NULL,
  `dateHeureFinEvent` DATETIME NOT NULL,
  `lieuEvent` VARCHAR(150) DEFAULT NULL,
  PRIMARY KEY (`idEvent`),
  FOREIGN KEY (`idEtudiant`) REFERENCES `ETUDIANT`(`idEtudiant`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 3. Table TACHE
CREATE TABLE `TACHE` (
  `idTache` VARCHAR(10) NOT NULL,
  `idEtudiant` VARCHAR(10) NOT NULL,
  `nomTache` VARCHAR(150) NOT NULL,
  `typeTache` VARCHAR(50) NOT NULL,
  `prioriteTache` VARCHAR(20) NOT NULL,
  `deadlineTache` DATETIME NOT NULL,
  `tacheEstTerminer` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`idTache`),
  FOREIGN KEY (`idEtudiant`) REFERENCES `ETUDIANT`(`idEtudiant`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
