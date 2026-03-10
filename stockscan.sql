-- ============================================================
-- StockScan - Base de données
-- ============================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `stockscan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `stockscan`;

-- --------------------------------------------------------
-- Table: utilisateur (admin + formateurs)
-- --------------------------------------------------------
CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `telephone` varchar(20) DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('admin','formateur') NOT NULL DEFAULT 'formateur',
  `statut` enum('actif','inactif','en_attente') NOT NULL DEFAULT 'en_attente',
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: categorie_article
-- --------------------------------------------------------
CREATE TABLE `categorie_article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `libelle_categorie` varchar(60) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: article
-- --------------------------------------------------------
CREATE TABLE `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code_barre` varchar(100) NOT NULL UNIQUE,
  `nom_article` varchar(100) NOT NULL,
  `id_categorie` int(11) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `images` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_categorie` (`id_categorie`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: demande (formateur demande article)
-- --------------------------------------------------------
CREATE TABLE `demande` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_formateur` int(11) NOT NULL,
  `id_article` int(11) NOT NULL,
  `quantite_demandee` int(11) NOT NULL,
  `motif` text DEFAULT NULL,
  `statut` enum('en_attente','acceptee','refusee') NOT NULL DEFAULT 'en_attente',
  `date_demande` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_traitement` timestamp NULL DEFAULT NULL,
  `commentaire_admin` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_formateur` (`id_formateur`),
  KEY `id_article` (`id_article`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: prise_en_charge (générée après acceptation)
-- --------------------------------------------------------
CREATE TABLE `prise_en_charge` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_demande` int(11) NOT NULL,
  `id_formateur` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `id_article` int(11) NOT NULL,
  `quantite` int(11) NOT NULL,
  `signature_formateur` tinyint(1) NOT NULL DEFAULT 0,
  `date_prise` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_demande` (`id_demande`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: mouvement_stock
-- --------------------------------------------------------
CREATE TABLE `mouvement_stock` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_article` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `type_mouvement` enum('entree','sortie') NOT NULL,
  `quantite` int(11) NOT NULL,
  `motif` varchar(255) DEFAULT NULL,
  `date_mouvement` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Index & contraintes
-- --------------------------------------------------------
ALTER TABLE `utilisateur` ADD PRIMARY KEY (`id`);
ALTER TABLE `article` ADD CONSTRAINT `fk_art_cat` FOREIGN KEY (`id_categorie`) REFERENCES `categorie_article`(`id`);
ALTER TABLE `demande` ADD CONSTRAINT `fk_dem_form` FOREIGN KEY (`id_formateur`) REFERENCES `utilisateur`(`id`);
ALTER TABLE `demande` ADD CONSTRAINT `fk_dem_art` FOREIGN KEY (`id_article`) REFERENCES `article`(`id`);
ALTER TABLE `prise_en_charge` ADD CONSTRAINT `fk_pec_dem` FOREIGN KEY (`id_demande`) REFERENCES `demande`(`id`);

-- --------------------------------------------------------
-- Données initiales
-- --------------------------------------------------------
INSERT INTO `utilisateur` (`nom`, `prenom`, `email`, `mot_de_passe`, `role`, `statut`) VALUES
('Admin', 'Chef de Pole', 'admin@stockscan.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'actif');
-- Mot de passe par défaut : password

INSERT INTO `categorie_article` (`libelle_categorie`) VALUES
('Informatique'), ('Réseau'), ('Accessoire'), ('Mobilier'), ('Outillage');

INSERT INTO `article` (`code_barre`, `nom_article`, `id_categorie`, `quantite`, `description`) VALUES
('1234567890128', 'Ordinateur HP ProBook', 1, 10, 'Laptop HP ProBook 450 G8'),
('9780140449136', 'Switch 24 ports', 2, 5, 'Switch Cisco 24 ports RJ45'),
('5901234123457', 'Câble HDMI 2m', 3, 20, 'Câble HDMI haute vitesse'),
('4006381333931', 'Souris sans fil', 3, 15, 'Souris Logitech M185'),
('8710103556190', 'Clavier USB', 3, 12, 'Clavier Azerty filaire');

COMMIT;
