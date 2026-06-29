-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 28 juin 2026 à 18:44
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `budget_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `table_cible` varchar(50) DEFAULT NULL,
  `date_heure` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `utilisateur_id`, `action`, `table_cible`, `date_heure`) VALUES
(1, 1, 'Connexion à la plateforme', 'utilisateurs', '2026-06-26 17:05:07'),
(2, 1, 'Connexion', 'utilisateurs', '2026-06-26 17:33:52'),
(3, 1, 'Déconnexion de la plateforme', 'utilisateurs', '2026-06-26 17:41:01'),
(4, 1, 'Connexion', 'utilisateurs', '2026-06-26 17:41:05'),
(5, 1, 'Ajout du budget salaire (6/2026)', 'budgets', '2026-06-26 17:56:28'),
(6, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:01:47'),
(7, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:15:47'),
(8, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:24:09'),
(9, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:26:56'),
(10, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:28:13'),
(11, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:30:23'),
(12, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:37:44'),
(13, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:41:28'),
(14, 1, 'Connexion', 'utilisateurs', '2026-06-26 18:44:00'),
(15, 1, 'Connexion', 'utilisateurs', '2026-06-26 19:27:02'),
(16, 1, 'Connexion', 'utilisateurs', '2026-06-26 19:32:28'),
(17, 1, 'Connexion', 'utilisateurs', '2026-06-26 19:36:25'),
(18, 1, 'Connexion', 'utilisateurs', '2026-06-26 19:50:44'),
(19, 1, 'Connexion', 'utilisateurs', '2026-06-26 19:53:32'),
(20, 1, 'Connexion', 'utilisateurs', '2026-06-26 19:57:29'),
(21, 1, 'Connexion', 'utilisateurs', '2026-06-26 20:23:10'),
(22, 1, 'Connexion', 'utilisateurs', '2026-06-26 20:29:59'),
(23, 1, 'Ajout du budget Matières première  (1/2026)', 'budgets', '2026-06-26 20:31:05'),
(24, 4, 'Connexion', 'utilisateurs', '2026-06-26 20:33:21'),
(25, 4, 'Changement de statut du budget ID 4 vers \'soumis\'', 'budgets', '2026-06-26 20:33:38'),
(26, 4, 'Connexion', 'utilisateurs', '2026-06-26 20:34:26'),
(27, 2, 'Connexion', 'utilisateurs', '2026-06-26 20:36:09'),
(28, 2, 'Connexion', 'utilisateurs', '2026-06-26 20:50:41'),
(29, 1, 'Connexion', 'utilisateurs', '2026-06-26 20:50:54'),
(30, 1, 'Connexion', 'utilisateurs', '2026-06-26 20:56:56'),
(31, 1, 'Connexion', 'utilisateurs', '2026-06-26 21:11:45'),
(32, 1, 'Connexion', 'utilisateurs', '2026-06-26 21:49:47');

-- --------------------------------------------------------

--
-- Structure de la table `budgets`
--

CREATE TABLE `budgets` (
  `id` int(11) NOT NULL,
  `centre_id` int(11) NOT NULL,
  `mois` int(2) NOT NULL,
  `annee` int(4) NOT NULL,
  `nature_charge` varchar(100) NOT NULL,
  `montant_prevu` decimal(15,2) NOT NULL,
  `statut` enum('brouillon','soumis','valide_controleur','approuve_direction') DEFAULT 'brouillon',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `budgets`
--

INSERT INTO `budgets` (`id`, `centre_id`, `mois`, `annee`, `nature_charge`, `montant_prevu`, `statut`, `date_creation`) VALUES
(1, 1, 1, 2026, 'Salaires', 3500000.00, 'brouillon', '2026-06-26 15:36:24'),
(2, 1, 1, 2026, 'Marketing', 500000.00, 'brouillon', '2026-06-26 15:36:24'),
(3, 1, 1, 2026, 'Achats', 2000000.00, 'brouillon', '2026-06-26 15:36:24'),
(4, 3, 6, 2026, 'salaire', 1000000.00, 'soumis', '2026-06-26 17:56:28'),
(5, 2, 1, 2026, 'Matières première ', 1000000.00, 'brouillon', '2026-06-26 20:31:05');

-- --------------------------------------------------------

--
-- Structure de la table `centres`
--

CREATE TABLE `centres` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `responsable_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `centres`
--

INSERT INTO `centres` (`id`, `nom`, `description`, `responsable_id`) VALUES
(1, 'Commercial', 'Toutes les ventes et la force de vente', 4),
(2, 'Production', 'Fabrication et atelier', NULL),
(3, 'Administration', 'RH, finance et services généraux', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `realisations`
--

CREATE TABLE `realisations` (
  `id` int(11) NOT NULL,
  `centre_id` int(11) NOT NULL,
  `mois` int(2) NOT NULL,
  `annee` int(4) NOT NULL,
  `nature_charge` varchar(100) NOT NULL,
  `montant_reel` decimal(15,2) NOT NULL,
  `quantite_reelle` int(11) DEFAULT NULL,
  `prix_unitaire_reel` decimal(15,2) DEFAULT NULL,
  `date_saisie` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `realisations`
--

INSERT INTO `realisations` (`id`, `centre_id`, `mois`, `annee`, `nature_charge`, `montant_reel`, `quantite_reelle`, `prix_unitaire_reel`, `date_saisie`) VALUES
(1, 1, 1, 2026, 'Salaires', 3600000.00, 12, 300000.00, '2026-06-26 15:36:24'),
(2, 1, 1, 2026, 'Marketing', 450000.00, 5, 90000.00, '2026-06-26 15:36:24'),
(3, 1, 1, 2026, 'Achats', 2100000.00, 80, 26250.00, '2026-06-26 15:36:24');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('admin','controleur','responsable','direction') NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `date_creation`) VALUES
(1, 'Admin System', 'admin@budget.com', '$2y$10$w.k6Mea79QTFck0dtjg84.bkTpffZNDTadhVIrodobkFltLYTIxEW', 'admin', '2026-06-26 15:36:23'),
(2, 'M. Diop (Controleur)', 'controleur@budget.com', '$2y$10$w.k6Mea79QTFck0dtjg84.bkTpffZNDTadhVIrodobkFltLYTIxEW', 'controleur', '2026-06-26 15:36:23'),
(3, 'Mme Fall (Direction)', 'direction@budget.com', '$2y$10$w.k6Mea79QTFck0dtjg84.bkTpffZNDTadhVIrodobkFltLYTIxEW', 'direction', '2026-06-26 15:36:23'),
(4, 'Aliou (Resp Commercial)', 'resp.commercial@budget.com', '$2y$10$w.k6Mea79QTFck0dtjg84.bkTpffZNDTadhVIrodobkFltLYTIxEW', 'responsable', '2026-06-26 15:36:23');

-- --------------------------------------------------------

--
-- Structure de la table `workflow_validation`
--

CREATE TABLE `workflow_validation` (
  `id` int(11) NOT NULL,
  `centre_id` int(11) NOT NULL,
  `mois` int(2) NOT NULL,
  `annee` int(4) NOT NULL,
  `commentaire_controleur` text DEFAULT NULL,
  `commentaire_direction` text DEFAULT NULL,
  `date_soumission` datetime DEFAULT NULL,
  `date_validation_controleur` datetime DEFAULT NULL,
  `date_approbation_direction` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `budgets`
--
ALTER TABLE `budgets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `centre_mois_annee_nature` (`centre_id`,`mois`,`annee`,`nature_charge`),
  ADD KEY `centre_id` (`centre_id`);

--
-- Index pour la table `centres`
--
ALTER TABLE `centres`
  ADD PRIMARY KEY (`id`),
  ADD KEY `responsable_id` (`responsable_id`);

--
-- Index pour la table `realisations`
--
ALTER TABLE `realisations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `centre_id` (`centre_id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `workflow_validation`
--
ALTER TABLE `workflow_validation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `centre_id` (`centre_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT pour la table `budgets`
--
ALTER TABLE `budgets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `centres`
--
ALTER TABLE `centres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `realisations`
--
ALTER TABLE `realisations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `workflow_validation`
--
ALTER TABLE `workflow_validation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `budgets`
--
ALTER TABLE `budgets`
  ADD CONSTRAINT `budgets_ibfk_1` FOREIGN KEY (`centre_id`) REFERENCES `centres` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `centres`
--
ALTER TABLE `centres`
  ADD CONSTRAINT `centres_ibfk_1` FOREIGN KEY (`responsable_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `realisations`
--
ALTER TABLE `realisations`
  ADD CONSTRAINT `realisations_ibfk_1` FOREIGN KEY (`centre_id`) REFERENCES `centres` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `workflow_validation`
--
ALTER TABLE `workflow_validation`
  ADD CONSTRAINT `workflow_validation_ibfk_1` FOREIGN KEY (`centre_id`) REFERENCES `centres` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
