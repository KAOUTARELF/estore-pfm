-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 02 juin 2026 à 02:58
-- Version du serveur : 8.0.45
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `estore_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

DROP TABLE IF EXISTS `avis`;
CREATE TABLE IF NOT EXISTS `avis` (
  `id_avis` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_produit` int NOT NULL,
  `note` int NOT NULL,
  `commentaire` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_avis`),
  KEY `id_user` (`id_user`),
  KEY `id_produit` (`id_produit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id_categorie` int NOT NULL AUTO_INCREMENT,
  `nom_categorie` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id_categorie`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id_categorie`, `nom_categorie`, `description`) VALUES
(1, 'Parfums Femme', 'Parfums élégants et sophistiqués pour femme'),
(2, 'Parfums Homme', 'Parfums puissants et séduisants pour homme'),
(3, 'Parfums Mixte', 'Parfums unisexe tendances'),
(4, 'Eaux de Toilette', 'Fragrances légères du quotidien'),
(5, 'Coffrets Cadeaux', 'Coffrets de parfums et accessoires');

-- --------------------------------------------------------

--
-- Structure de la table `classifications_ai`
--

DROP TABLE IF EXISTS `classifications_ai`;
CREATE TABLE IF NOT EXISTS `classifications_ai` (
  `id_classification` int NOT NULL AUTO_INCREMENT,
  `id_produit` int NOT NULL,
  `categorie_predite` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `score_confiance` decimal(5,2) DEFAULT NULL,
  `date_classification` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_classification`),
  KEY `id_produit` (`id_produit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id_commande` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `statut` enum('en_attente','confirmee','expediee','livree','annulee') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'en_attente',
  `adresse_livraison` text COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mode_paiement` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_commande` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_commande`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id_commande`, `id_user`, `total`, `statut`, `adresse_livraison`, `telephone`, `mode_paiement`, `date_commande`) VALUES
(1, 3, 850.00, 'en_attente', 'vvvvvvvvvvvvvvvvv', NULL, NULL, '2026-06-02 02:11:41'),
(2, 3, 1200.00, 'en_attente', 'ggggg', NULL, NULL, '2026-06-02 02:13:42'),
(3, 3, 1540.00, 'en_attente', 'gggggggggggg', NULL, NULL, '2026-06-02 02:25:17'),
(4, 3, 1200.00, 'en_attente', 'hayfirdoaus', NULL, NULL, '2026-06-02 02:25:39'),
(5, 3, 1200.00, 'en_attente', 'llrllr', '0643522667', 'carte', '2026-06-02 02:28:00'),
(6, 3, 2050.00, 'en_attente', 'HAY EL FIRDAOUSS N 660 TEMARA', '0643522667', 'cash', '2026-06-02 02:32:56'),
(7, 3, 780.00, 'en_attente', 'HAY EL FIRDAOUSS N 660 TEMARA', '0643522667', 'carte', '2026-06-02 02:33:42'),
(8, 3, 1200.00, 'en_attente', 'HAY EL FIRDAOUSS N 660 TEMARA', '0643522667', 'cash', '2026-06-02 02:35:04'),
(9, 3, 780.00, 'en_attente', 'HAY EL FIRDAOUSS N 660 TEMARA', '0643522667', 'carte', '2026-06-02 02:35:47'),
(10, 4, 1200.00, 'en_attente', 'HAY EL FIRDAOUSS N 660 TEMARA', '0643522667', 'cash', '2026-06-02 02:41:24');

-- --------------------------------------------------------

--
-- Structure de la table `commande_items`
--

DROP TABLE IF EXISTS `commande_items`;
CREATE TABLE IF NOT EXISTS `commande_items` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_commande` int NOT NULL,
  `id_produit` int NOT NULL,
  `quantite` int NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_commande` (`id_commande`),
  KEY `id_produit` (`id_produit`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commande_items`
--

INSERT INTO `commande_items` (`id_detail`, `id_commande`, `id_produit`, `quantite`, `prix_unitaire`) VALUES
(1, 1, 1, 1, 850.00),
(2, 2, 2, 1, 1200.00),
(3, 3, 1, 1, 850.00),
(4, 3, 4, 1, 690.00),
(5, 4, 2, 1, 1200.00),
(6, 5, 2, 1, 1200.00),
(7, 6, 1, 1, 850.00),
(8, 6, 2, 1, 1200.00),
(9, 7, 3, 1, 780.00),
(10, 8, 2, 1, 1200.00),
(11, 9, 3, 1, 780.00),
(12, 10, 2, 1, 1200.00);

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

DROP TABLE IF EXISTS `paiements`;
CREATE TABLE IF NOT EXISTS `paiements` (
  `id_paiement` int NOT NULL AUTO_INCREMENT,
  `id_commande` int NOT NULL,
  `methode` enum('cash_livraison','carte') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'cash_livraison',
  `statut` enum('en_attente','paye','echec') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'en_attente',
  `date_paiement` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_paiement`),
  KEY `id_commande` (`id_commande`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paniers`
--

DROP TABLE IF EXISTS `paniers`;
CREATE TABLE IF NOT EXISTS `paniers` (
  `id_panier` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `statut` enum('actif','valide') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_panier`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `paniers`
--

INSERT INTO `paniers` (`id_panier`, `id_user`, `statut`, `created_at`) VALUES
(1, 1, 'actif', '2026-06-01 21:48:50'),
(2, 2, 'actif', '2026-06-01 22:45:30'),
(3, 3, 'actif', '2026-06-02 01:16:35'),
(4, 4, 'actif', '2026-06-02 02:38:02');

-- --------------------------------------------------------

--
-- Structure de la table `panier_items`
--

DROP TABLE IF EXISTS `panier_items`;
CREATE TABLE IF NOT EXISTS `panier_items` (
  `id_item` int NOT NULL AUTO_INCREMENT,
  `id_panier` int NOT NULL,
  `id_produit` int NOT NULL,
  `quantite` int NOT NULL DEFAULT '1',
  `prix_unitaire` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_item`),
  KEY `id_panier` (`id_panier`),
  KEY `id_produit` (`id_produit`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `panier_items`
--

INSERT INTO `panier_items` (`id_item`, `id_panier`, `id_produit`, `quantite`, `prix_unitaire`) VALUES
(16, 3, 3, 1, 780.00);

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `id_produit` int NOT NULL AUTO_INCREMENT,
  `nom_produit` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `prix` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `couleur` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `taille` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nouvelle_collection` tinyint(1) NOT NULL DEFAULT '0',
  `id_categorie` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_produit`),
  KEY `id_categorie` (`id_categorie`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id_produit`, `nom_produit`, `description`, `prix`, `stock`, `couleur`, `taille`, `image`, `nouvelle_collection`, `id_categorie`, `created_at`) VALUES
(1, 'Dior J\'adore', 'Fragrance florale emblématique aux notes de ylang-ylang, rose et jasmin.', 850.00, 22, 'Doré', '50ml', NULL, 1, 1, '2026-06-02 01:36:37'),
(2, 'Chanel N°5', 'Le parfum mythique aux notes de fleurs blanches et de vanille.', 1500.00, 9, 'Transparent', '100ml', NULL, 1, 1, '2026-06-02 01:36:37'),
(3, 'La Vie Est Belle Lancôme', 'Parfum gourmand à l\'iris, au patchouli et à la praline.', 780.00, 28, 'Rose', '50ml', NULL, 1, 1, '2026-06-02 01:36:37'),
(4, 'Good Girl Carolina Herrera', 'Parfum audacieux aux notes de café, jasmin et tonka.', 690.00, 19, 'Bleu', '80ml', NULL, 0, 1, '2026-06-02 01:36:37'),
(5, 'Si Armani', 'Fragrance moderne au cassis, fleur d\'oranger et vanille.', 720.00, 18, 'Noir', '50ml', NULL, 0, 1, '2026-06-02 01:36:37'),
(6, 'Miss Dior', 'Parfum floral-chypré aux notes de rose et de patchouli.', 650.00, 22, 'Rose poudré', '100ml', NULL, 1, 1, '2026-06-02 01:36:37'),
(7, 'Black Opium YSL', 'Parfum intense au café, vanille et fleur d\'oranger.', 890.00, 12, 'Noir', '50ml', NULL, 0, 1, '2026-06-02 01:36:37'),
(8, 'Flowerbomb Viktor&Rolf', 'Explosion florale au jasmin, patchouli et thé.', 950.00, 10, 'Multicolore', '100ml', NULL, 0, 1, '2026-06-02 01:36:37'),
(9, 'Sauvage Dior', 'Fragrance fraîche aux notes de bergamote, ambroxan et cèdre.', 750.00, 35, 'Bleu', '60ml', NULL, 1, 2, '2026-06-02 01:36:37'),
(10, 'Bleu de Chanel', 'Parfum boisé élégant aux notes de cèdre, santal et gingembre.', 820.00, 20, 'Bleu foncé', '100ml', NULL, 0, 2, '2026-06-02 01:36:37'),
(11, 'Acqua di Gio Giorgio Armani', 'Fragrance marine aux notes de bergamote, jasmin et romarin.', 580.00, 28, 'Vert', '75ml', NULL, 0, 2, '2026-06-02 01:36:37'),
(12, 'Le Male Jean Paul Gaultier', 'Parfum iconique à la menthe, vanille et cannelle.', 620.00, 25, 'Bleu', '125ml', NULL, 0, 2, '2026-06-02 01:36:37'),
(13, 'Invictus Paco Rabanne', 'Fragrance victorieuse au pamplemousse, laurier et ambergris.', 550.00, 30, 'Noir', '50ml', NULL, 1, 2, '2026-06-02 01:36:37'),
(14, '1 Million Paco Rabanne', 'Parfum intense aux notes de cuir, cannelle et mandarine.', 680.00, 15, 'Doré', '100ml', NULL, 0, 2, '2026-06-02 01:36:37'),
(15, 'Terre d\'Hermès', 'Fragrance terreuse aux notes de cèdre, vétiver et orange.', 790.00, 12, 'Orange', '75ml', NULL, 0, 2, '2026-06-02 01:36:37'),
(16, 'Ultra Male JPG', 'Parfum puissant à la poire, vanille et bergamote.', 640.00, 18, 'Noir', '125ml', NULL, 1, 2, '2026-06-02 01:36:37'),
(17, 'CK One Calvin Klein', 'Fragrance fraîche et unisexe aux notes d\'agrumes.', 450.00, 40, 'Transparent', '100ml', NULL, 0, 3, '2026-06-02 01:36:37'),
(18, 'Acqua Universalis Maison Francis', 'Parfum lumineux à l\'orange, jasmin et musc.', 1100.00, 8, 'Blanc', '70ml', NULL, 1, 3, '2026-06-02 01:36:37'),
(19, 'Wood Sage & Sea Salt Jo Malone', 'Fragrance marine aux notes de sauge, sel de mer et ambrette.', 980.00, 10, 'Transparent', '100ml', NULL, 0, 3, '2026-06-02 01:36:37'),
(20, 'Bal d\'Afrique Byredo', 'Parfum solaire aux notes de tagète, jasmin et ambre.', 1250.00, 6, 'Jaune', '50ml', NULL, 0, 3, '2026-06-02 01:36:37'),
(21, 'Tommy Hilfiger EDT', 'Eau de toilette fraîche aux notes de pomme, pamplemousse et menthe.', 350.00, 45, 'Bleu', '100ml', NULL, 0, 4, '2026-06-02 01:36:37'),
(22, 'Cool Water Davidoff', 'Parfum marin aux notes de lavande, menthe et santal.', 390.00, 38, 'Vert', '125ml', NULL, 0, 4, '2026-06-02 01:36:37'),
(23, 'Nautica Voyage', 'Fragrance océanique aux notes de pomme, mousse et ambre.', 320.00, 50, 'Bleu', '100ml', NULL, 0, 4, '2026-06-02 01:36:37'),
(24, 'Coffret Dior Découverte', 'Coffret avec 3 miniatures : J\'adore, Sauvage et Miss Dior.', 250.00, 12, 'Noir', 'Coffret', NULL, 1, 5, '2026-06-02 01:36:37'),
(25, 'Coffret Chanel Iconique', 'Coffret N°5 + Bleu + hydratant.', 350.00, 8, 'Noir', 'Coffret', NULL, 1, 5, '2026-06-02 01:36:37'),
(26, 'Coffret Paco Rabanne', 'Coffret 1 Million + Invictus + 2 déos.', 280.00, 10, 'Doré', 'Coffret', NULL, 0, 5, '2026-06-02 01:36:37'),
(27, 'Coffret Saint-Valentin', 'Coffret mixte Good Girl + Le Male + chocolats.', 320.00, 7, 'Rouge', 'Coffret', NULL, 1, 5, '2026-06-02 01:36:37'),
(28, 'Coffret Armani Collection', 'Coffret Si + Acqua di Gio + trousse voyage.', 380.00, 5, 'Noir', 'Coffret', NULL, 0, 5, '2026-06-02 01:36:37'),
(29, 'ri7a', 'nnnnnnnnnnnn', 49999.99, 50, 'rouge', '100ml', NULL, 1, 3, '2026-06-02 02:55:14');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `prenom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `adresse` text COLLATE utf8mb4_general_ci,
  `role` enum('admin','client') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'client',
  `statut` enum('actif','bloque') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `adresse`, `role`, `statut`, `created_at`) VALUES
(1, 'ahmed benalo', NULL, 'admin@gmail.com', '$2y$10$ExLZ/lwjfpN38MzehKLJlubq3trsuY5s0DAW4Nt1XtjyNu8nno/ua', NULL, NULL, 'client', 'actif', '2026-06-01 21:48:50'),
(2, 'Amghar', NULL, 'adminnn@gmail.com', '$2y$10$/xmjf.0nZU8eO3UcgDafGOrWZzUUG4v1GPPf1PQl80ZryNVLFWb1q', NULL, NULL, 'client', 'actif', '2026-06-01 22:45:30'),
(3, 'Amghar', 'Oumaima', 'amghar@gmail.com', '$2y$10$jChnuZ1bvMc8vZfPk4UaTujnMpEF7xZypucd4/ek1XHmmqFv162z.', '0643522667', 'HAY EL FIRDAOUSS N 660 TEMARA', 'client', 'actif', '2026-06-02 01:16:17'),
(4, 'Admin', 'E-STORE', 'admin@estore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0612345678', 'Casablanca, Maroc', 'admin', 'actif', '2026-06-02 02:37:25');

-- --------------------------------------------------------

--
-- Structure de la table `visites`
--

DROP TABLE IF EXISTS `visites`;
CREATE TABLE IF NOT EXISTS `visites` (
  `id_visite` int NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `page_visitee` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pays` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ville` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_visite` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_visite`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `fk_idproduit` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id_produit`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_iduser` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `classifications_ai`
--
ALTER TABLE `classifications_ai`
  ADD CONSTRAINT `fk_produitt` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id_produit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `fk_usr` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commande_items`
--
ALTER TABLE `commande_items`
  ADD CONSTRAINT `fk_comm` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_produit` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id_produit`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `fk_commande` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `paniers`
--
ALTER TABLE `paniers`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `panier_items`
--
ALTER TABLE `panier_items`
  ADD CONSTRAINT `fk_pan` FOREIGN KEY (`id_panier`) REFERENCES `paniers` (`id_panier`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prod` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id_produit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `fk_cat` FOREIGN KEY (`id_categorie`) REFERENCES `categories` (`id_categorie`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
