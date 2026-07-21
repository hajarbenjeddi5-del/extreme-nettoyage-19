-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2026 at 11:45 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `extreme_nettoyage_19`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(10) UNSIGNED NOT NULL,
  `author_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `excerpt` varchar(300) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` enum('brouillon','publie') NOT NULL DEFAULT 'brouillon',
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `service_id` int(10) UNSIGNED DEFAULT NULL,
  `before_image` varchar(255) NOT NULL,
  `after_image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `category_id`, `service_id`, `before_image`, `after_image`, `description`, `display_order`, `is_active`, `created_at`) VALUES
(13, 'Canapé en tissu', 1, NULL, '/assets/images/couch-before.jpeg', '/assets/images/couch-after.jpeg', 'Détachage complet et raviveur de couleur.', 1, 1, '2026-07-17 10:48:02'),
(14, 'Salon complet', 1, NULL, '/assets/images/leavingroom-before.jpeg', '/assets/images/leavingroom-after.jpeg', 'Remise en état après intervention extrême.', 2, 1, '2026-07-17 10:48:02'),
(15, 'Chambre encombrée', 1, NULL, '/assets/images/room-before.jpeg', '/assets/images/room-after.jpeg', 'Désencombrement, nettoyage et désinfection complète.', 3, 1, '2026-07-17 10:48:02'),
(16, 'Robinetterie & sanitaires', 1, NULL, '/assets/images/tap-before.jpeg', '/assets/images/tap-after.jpeg', 'Détartrage et désinfection en profondeur.', 4, 1, '2026-07-17 10:48:02'),
(17, 'Jardin', 2, NULL, '/assets/images/jardin-before.png', '/assets/images/jardin-after.png', 'Nettoyage et remise en état complète du jardin.', 5, 1, '2026-07-17 11:55:30'),
(18, 'Cuisine', 2, NULL, '/assets/images/kitchen-before.png', '/assets/images/kitchen-after.png', 'Dégraissage complet et désinfection de la cuisine.', 6, 1, '2026-07-17 11:55:30'),
(19, 'Salon', 2, NULL, '/assets/images/salon-before.png', '/assets/images/salon-after.png', 'Remise en état après intervention extrême.', 7, 1, '2026-07-17 11:55:30'),
(20, 'Salon — autre intervention', 2, NULL, '/assets/images/salon2-before.png', '/assets/images/salon2-after.png', 'Nettoyage en profondeur et désencombrement.', 8, 1, '2026-07-17 11:55:30'),
(22, 'Bureau', 2, NULL, '/assets/images/office-before.png', '/assets/images/office-after.png', 'Dépoussiérage, rangement et remise à neuf du poste de travail.', 6, 1, '2026-07-17 12:22:19'),
(23, 'Chambre à coucher', 2, NULL, '/assets/images/bedroom-before.png', '/assets/images/bedroom-after.png', 'Nettoyage et remise en état complète de la chambre.', 5, 1, '2026-07-17 17:13:30');

-- --------------------------------------------------------

--
-- Table structure for table `quote_requests`
--

CREATE TABLE `quote_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `reference` varchar(20) NOT NULL COMMENT 'Ex: DEV-2026-00001',
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `service_id` int(10) UNSIGNED DEFAULT NULL,
  `surface_m2` decimal(8,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `desired_date` date DEFAULT NULL,
  `status` enum('en_attente','contacte','planifie','en_cours','termine') NOT NULL DEFAULT 'en_attente',
  `admin_notes` text DEFAULT NULL,
  `assigned_to` int(10) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quote_requests`
--

INSERT INTO `quote_requests` (`id`, `reference`, `first_name`, `last_name`, `phone`, `email`, `address`, `city`, `service_id`, `surface_m2`, `description`, `desired_date`, `status`, `admin_notes`, `assigned_to`, `ip_address`, `created_at`, `updated_at`) VALUES
(6, 'DEV-2026-00001', 'Benjeddi', 'Hiba', '0611814635', 'hajarbenjeddi5@gmail.com', 'agadir', 'agadir', 61, 12.00, 'je veux un nettoyage classique pour ma maison', '2026-09-11', 'en_attente', NULL, NULL, '::1', '2026-07-20 11:38:54', '2026-07-20 11:38:54');

-- --------------------------------------------------------

--
-- Table structure for table `quote_request_photos`
--

CREATE TABLE `quote_request_photos` (
  `id` int(10) UNSIGNED NOT NULL,
  `quote_request_id` int(10) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `short_description` varchar(300) DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `advantages` text DEFAULT NULL COMMENT 'Liste JSON ou texte des avantages',
  `banner_image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(160) DEFAULT NULL,
  `meta_description` varchar(200) DEFAULT NULL,
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `category_id`, `title`, `slug`, `short_description`, `full_description`, `advantages`, `banner_image`, `meta_title`, `meta_description`, `display_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES
(61, 1, 'Nettoyage Maison', 'nettoyage-maison', 'Un intérieur impeccable du sol au plafond.', NULL, NULL, '/assets/images/nettoyage-maison.png', NULL, NULL, 1, 0, 1, '2026-07-18 14:11:55', '2026-07-21 09:29:45'),
(62, 1, 'Nettoyage Appartement', 'nettoyage-appartement', 'Adapté aux espaces citadins, du studio au grand appartement.', NULL, NULL, '/assets/images/nettoyage-appartement.png', NULL, NULL, 2, 0, 1, '2026-07-18 14:11:55', '2026-07-20 23:03:54'),
(63, 1, 'Nettoyage Bureaux', 'nettoyage-bureaux', 'Un environnement de travail sain et professionnel.', NULL, NULL, '/assets/images/Nettoyage Bureaux.png', NULL, NULL, 3, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:14:34'),
(64, 1, 'Nettoyage Locaux Commerciaux', 'nettoyage-locaux-commerciaux', 'Commerces, boutiques et espaces de vente.', NULL, NULL, '/assets/images/nettoyage-locaux-commerciaux.png', NULL, NULL, 4, 0, 1, '2026-07-18 14:11:55', '2026-07-21 09:28:08'),
(65, 1, 'Nettoyage Fin de Chantier', 'nettoyage-fin-de-chantier', 'Un espace livré prêt à vivre après travaux.', NULL, NULL, '/assets/images/nettoyage-fin-de-chantier.png', NULL, NULL, 5, 0, 1, '2026-07-18 14:11:55', '2026-07-21 09:30:01'),
(66, 1, 'Nettoyage Vitres', 'nettoyage-vitres', 'Vitres et baies vitrées sans traces, en toute sécurité.', NULL, NULL, '/assets/images/nettoyage-vitres.png', NULL, NULL, 6, 0, 1, '2026-07-18 14:11:55', '2026-07-21 09:29:10'),
(67, 1, 'Nettoyage Sols', 'nettoyage-sols', 'Tous types de revêtements, entretenus et protégés.', NULL, NULL, '/assets/images/nettoyage-sols.png', NULL, NULL, 7, 0, 1, '2026-07-18 14:11:55', '2026-07-20 23:07:26'),
(68, 1, 'Nettoyage Sanitaires', 'nettoyage-sanitaires', 'Désinfection complète des sanitaires.', NULL, NULL, '/assets/images/Nettoyage Sanitaires.png', NULL, NULL, 8, 0, 1, '2026-07-18 14:11:55', '2026-07-20 22:04:43'),
(69, 1, 'Nettoyage Après Déménagement', 'nettoyage-apres-demenagement', 'Un logement rendu propre, prêt pour les nouveaux occupants.', NULL, NULL, '/assets/images/Nettoyage Apres Demenagement.png', NULL, NULL, 9, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:18:08'),
(70, 2, 'Syndrome de Diogène', 'syndrome-de-diogene', 'Intervention discrète, humaine et complète.', NULL, NULL, '/assets/images/Syndrome de Diogène.png', NULL, NULL, 1, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:14:34'),
(71, 2, 'Logements Insalubres', 'logements-insalubres', 'Remise en état complète de logements dégradés.', NULL, NULL, '/assets/images/Logements Insalubres.png', NULL, NULL, 2, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:14:34'),
(72, 2, 'Débarras Complet', 'debarras-complet', 'Évacuation totale d\'objets et de déchets.', NULL, NULL, '/assets/images/Debarras Complet.png', NULL, NULL, 3, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:28:15'),
(73, 2, 'Accumulation d\'Objets et Déchets', 'accumulation-objets-dechets', 'Traitement des situations d\'encombrement sévère.', NULL, NULL, '/assets/images/Accumulation d\'Objets et Dechets.png', NULL, NULL, 4, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:14:34'),
(74, 2, 'Désinfection', 'desinfection', 'Élimination des bactéries, virus et nuisibles.', NULL, NULL, '/assets/images/Desinfection.png', NULL, NULL, 5, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:14:34'),
(75, 2, 'Désodorisation', 'desodorisation', 'Traitement complet et durable des mauvaises odeurs.', NULL, NULL, '/assets/images/Desodorisation.png', NULL, NULL, 6, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:14:34'),
(76, 2, 'Nettoyage Après Sinistre', 'nettoyage-apres-sinistre', 'Remise en état après un sinistre.', NULL, NULL, '/assets/images/Nettoyage Apres Sinistre.png', NULL, NULL, 7, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:18:08'),
(77, 2, 'Nettoyage Après Incendie', 'nettoyage-apres-incendie', 'Décontamination et nettoyage post-incendie.', NULL, NULL, '/assets/images/nettoyage-apres-incendie.png', NULL, NULL, 8, 0, 1, '2026-07-18 14:11:55', '2026-07-20 22:19:26'),
(78, 2, 'Nettoyage Après Dégât des Eaux', 'nettoyage-apres-degat-des-eaux', 'Assèchement et traitement anti-moisissure.', NULL, NULL, '/assets/images/Nettoyage Apres Degat des Eaux.png', NULL, NULL, 9, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:18:08'),
(79, 2, 'Nettoyage Après Squat', 'nettoyage-apres-squat', 'Remise à neuf complète et sécurisée.', NULL, NULL, '/assets/images/Nettoyage Apres Squat.png', NULL, NULL, 10, 0, 1, '2026-07-18 14:11:55', '2026-07-20 13:18:08'),
(80, 2, 'Nettoyage Après Décès', 'nettoyage-apres-deces', 'Intervention discrète et respectueuse.', NULL, NULL, '/assets/images/nettoyage-apres-deces.png', NULL, NULL, 11, 0, 1, '2026-07-18 14:11:55', '2026-07-20 22:59:03'),
(81, 1, 'Nettoyage Airbnb', 'nettoyage-airbnb', 'Nettoyage rapide et impeccable entre chaque réservation.', NULL, NULL, '/assets/images/nettoyage-airbnb.png', NULL, NULL, 10, 0, 1, '2026-07-20 21:54:59', '2026-07-20 22:55:50'),
(82, 1, 'Préparation des Logements Airbnb', 'preparation-logements-airbnb', 'Remise en état complète du logement entre deux voyageurs.', NULL, NULL, '/assets/images/preparation-logements-airbnb.png', NULL, NULL, 11, 0, 1, '2026-07-20 21:54:59', '2026-07-20 22:55:50'),
(83, 1, 'Remise en État des Locations Saisonnières', 'remise-etat-locations-saisonnieres', 'Nettoyage et remise à neuf pour locations Airbnb, Booking et autres.', NULL, NULL, '/assets/images/remise-etat-locations-saisonnieres.png', NULL, NULL, 12, 0, 1, '2026-07-20 21:54:59', '2026-07-20 22:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `name`, `slug`, `description`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Nettoyage Classique', 'nettoyage-classique', 'Prestations régulières pour particuliers et professionnels.', 'sparkles', 1, 1, '2026-07-16 11:17:33', '2026-07-16 11:17:33'),
(2, 'Nettoyage Extrême', 'nettoyage-extreme', 'Interventions spécialisées pour situations complexes et sensibles.', 'shield-alert', 2, 1, '2026-07-16 11:17:33', '2026-07-16 11:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Extrême Nettoyage 19', '2026-07-16 11:17:33', '2026-07-16 11:17:33'),
(2, 'site_slogan', 'Propreté Extrême, Résultat Maximum', '2026-07-16 11:17:33', '2026-07-16 11:17:33'),
(3, 'phone', '+33 7 68 96 15 46', '2026-07-16 11:17:33', '2026-07-17 12:38:37'),
(4, 'whatsapp', '33768961546', '2026-07-16 11:17:33', '2026-07-20 21:43:29'),
(5, 'email', 'extreme.nettoyage19@gmail.com', '2026-07-16 11:17:33', '2026-07-17 12:38:37'),
(6, 'address', 'Terrasson-Lavilledieu, Brive-la-Gaillarde et communes environnantes (40 km)', '2026-07-16 11:17:33', '2026-07-21 09:37:39'),
(7, 'opening_hours', 'Lun - Sam : 8h00 - 19h00 · Interventions d\'urgence : 7j/7', '2026-07-16 11:17:33', '2026-07-20 22:21:26'),
(8, 'facebook_url', '', '2026-07-16 11:17:33', '2026-07-16 11:17:33'),
(9, 'instagram_url', 'https://www.instagram.com/extreme_nettoyage19', '2026-07-16 11:17:33', '2026-07-17 12:38:37'),
(10, 'google_maps_embed', '<iframe src=\"https://www.google.com/maps?q=45.12782,1.30409&output=embed\" width=\"100%\" height=\"300\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '2026-07-16 11:17:33', '2026-07-17 13:27:32');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_city` varchar(100) DEFAULT NULL,
  `client_photo` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5 COMMENT '1 à 5',
  `content` text NOT NULL,
  `service_id` int(10) UNSIGNED DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `client_city`, `client_photo`, `rating`, `content`, `service_id`, `is_featured`, `is_active`, `display_order`, `created_at`) VALUES
(4, 'Jean-Pierre Lefebvre', 'Terrasson-Lavilledieu', NULL, 5, 'Service impeccable, mon canapé était méconnaissable après leur passage. Équipe très professionnelle et ponctuelle.', NULL, 1, 1, 1, '2026-07-17 13:17:24'),
(5, 'Isabelle Moreau', 'Sarlat-la-Canéda', NULL, 5, 'Nettoyage extrême de mon appartement après des travaux, résultat parfait. Je recommande vivement !', NULL, 1, 1, 2, '2026-07-17 13:17:24'),
(6, 'Michel Dubois', 'Brive-la-Gaillarde', NULL, 4, 'Bon rapport qualité-prix, personnel sérieux. Petit retard de 15 min mais travail bien fait.', NULL, 1, 1, 3, '2026-07-17 13:17:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','editor') NOT NULL DEFAULT 'editor',
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `reset_token`, `reset_token_expires_at`, `remember_token`, `is_active`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'Administrateur', 'admin@extreme-nettoyage19.ma', '$2y$10$8K1p/a0dURXAMbLSqrmnP.G3Z8kbT8kX2h2p0jw6h9y8W1n2c1uJi', 'super_admin', NULL, NULL, NULL, 1, NULL, '2026-07-16 11:17:33', '2026-07-16 11:17:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_blog_author` (`author_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_gallery_category` (`category_id`),
  ADD KEY `fk_gallery_service` (`service_id`);

--
-- Indexes for table `quote_requests`
--
ALTER TABLE `quote_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `fk_quote_service` (`service_id`),
  ADD KEY `fk_quote_assigned` (`assigned_to`);

--
-- Indexes for table `quote_request_photos`
--
ALTER TABLE `quote_request_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_photo_quote` (`quote_request_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_services_category` (`category_id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_testimonial_service` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `quote_requests`
--
ALTER TABLE `quote_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `quote_request_photos`
--
ALTER TABLE `quote_request_photos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `fk_blog_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `gallery`
--
ALTER TABLE `gallery`
  ADD CONSTRAINT `fk_gallery_category` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gallery_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `quote_requests`
--
ALTER TABLE `quote_requests`
  ADD CONSTRAINT `fk_quote_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_quote_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `quote_request_photos`
--
ALTER TABLE `quote_request_photos`
  ADD CONSTRAINT `fk_photo_quote` FOREIGN KEY (`quote_request_id`) REFERENCES `quote_requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `fk_testimonial_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
