-- ============================================================
-- BASE DE DONNÉES : KARACENA 2026
-- Festival de Spectacles Vivants
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `karacena`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `karacena`;

-- ============================================================
-- TABLE : admins
-- ============================================================
CREATE TABLE `admins` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`     VARCHAR(100) NOT NULL,
  `email`        VARCHAR(255) NOT NULL,
  `password`     VARCHAR(255) NOT NULL,
  `nom`          VARCHAR(100) DEFAULT NULL,
  `prenom`       VARCHAR(100) DEFAULT NULL,
  `role`         ENUM('super_admin','admin','agent') NOT NULL DEFAULT 'admin',
  `actif`        TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admins_username` (`username`),
  UNIQUE KEY `uk_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin par défaut : identifiant admin · mot de passe = password (bcrypt)
INSERT INTO `admins` (`username`, `email`, `password`, `nom`, `prenom`, `role`) VALUES
('admin', 'admin@karacena.ma', '$2y$12$ktdOmAI.Af8Q6XUpg0mbjeFlrPUmKAW0rKmiUH/EBIH44qarPZLUi', 'Karacena', 'Admin', 'super_admin');
-- Pour créer d’autres comptes : php scripts/create_admin.php <user> <email> <motdepasse>

-- ============================================================
-- TABLE : categories
-- ============================================================
CREATE TABLE `categories` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom`         VARCHAR(100) NOT NULL,
  `slug`        VARCHAR(120) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `couleur`     VARCHAR(7) DEFAULT '#8b0000',
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`nom`, `slug`, `description`, `couleur`) VALUES
('Théâtre',            'theatre',            'Pièces de théâtre contemporain et classique', '#8b0000'),
('Cirque Contemporain','cirque-contemporain','Arts du cirque et performances acrobatiques', '#c9a84c'),
('Danse',              'danse',              'Spectacles de danse contemporaine et traditionnelle', '#6b0020'),
('Musique',            'musique',            'Concerts et performances musicales live', '#4a0e0e'),
('Conte & Narration',  'conte-narration',    'Art du conte et spectacles de narration', '#7a5c00'),
('Performance',        'performance',        'Arts de la performance et installations vivantes', '#2c1810');

-- ============================================================
-- TABLE : spectacles
-- ============================================================
CREATE TABLE `spectacles` (
  `id`                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre`               VARCHAR(255) NOT NULL,
  `slug`                VARCHAR(270) NOT NULL,
  `description`         TEXT NOT NULL,
  `description_courte`  VARCHAR(500) DEFAULT NULL,
  `image`               VARCHAR(255) DEFAULT 'default.jpg',
  `nombre_places`       INT UNSIGNED NOT NULL DEFAULT 0,
  `places_disponibles`  INT UNSIGNED NOT NULL DEFAULT 0,
  `date`                DATE NOT NULL,
  `heure`               TIME NOT NULL,
  `lieu`                VARCHAR(255) NOT NULL,
  `adresse`             VARCHAR(500) DEFAULT NULL,
  `duree`               SMALLINT UNSIGNED DEFAULT NULL COMMENT 'Durée en minutes',
  `prix_adulte`         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `prix_enfant`         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `age_minimum_enfant`  TINYINT UNSIGNED DEFAULT 5,
  `age_maximum_enfant`  TINYINT UNSIGNED DEFAULT 12,
  `artistes`            VARCHAR(500) DEFAULT NULL,
  `statut`              ENUM('actif','inactif','complet') NOT NULL DEFAULT 'actif',
  `en_vedette`          TINYINT(1) NOT NULL DEFAULT 0,
  `categorie_id`        INT UNSIGNED DEFAULT NULL,
  `created_at`          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_spectacles_slug` (`slug`),
  KEY `idx_spectacles_date` (`date`),
  KEY `idx_spectacles_statut` (`statut`),
  KEY `idx_spectacles_categorie` (`categorie_id`),
  CONSTRAINT `fk_spectacles_categorie`
    FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de démonstration
INSERT INTO `spectacles`
  (`titre`, `slug`, `description`, `description_courte`, `image`, `nombre_places`, `places_disponibles`,
   `date`, `heure`, `lieu`, `adresse`, `duree`, `prix_adulte`, `prix_enfant`, `artistes`, `statut`, `en_vedette`, `categorie_id`)
VALUES
(
  'Les Ombres Dansantes',
  'les-ombres-dansantes',
  'Un spectacle époustouflant mêlant danse contemporaine et jeux d''ombres. Les corps se fondent dans l''obscurité pour faire naître des formes poétiques et oniriques. Une expérience sensorielle unique qui transporte le spectateur dans un univers où lumière et ténèbres dialoguent.',
  'Danse et jeux d''ombres dans un voyage onirique et sensoriel.',
  'ombres-dansantes.jpg',
  200, 200,
  '2026-07-15', '20:30',
  'Grande Scène du Festival', 'Avenue du Théâtre, Casablanca',
  90, 150.00, 75.00, 'Compagnie Lumina', 'actif', 1, 3
),
(
  'Cirque de l''Abîme',
  'cirque-de-labime',
  'Plongez au cœur d''un cirque hors du commun où les acrobates défient les lois de la gravité. Entre trapèze, jonglage de feu et contorsions vertigineuses, la Compagnie Zenith vous invite à un voyage aux frontières de l''impossible. Un spectacle haletant, visuellement saisissant.',
  'Acrobaties, feu et vertige dans un cirque contemporain spectaculaire.',
  'cirque-abime.jpg',
  300, 300,
  '2026-07-16', '21:00',
  'Chapiteau Principal', 'Esplanade du Parc Hassan II',
  110, 180.00, 90.00, 'Compagnie Zenith', 'actif', 1, 2
),
(
  'Le Dernier Roi de Novembre',
  'le-dernier-roi-de-novembre',
  'Une pièce de théâtre contemporain inspirée des grands mythes berbères. L''histoire d''un roi déchu qui cherche la rédemption à travers la parole et la mémoire. Un texte puissant, une mise en scène épurée, des comédiens d''exception pour une soirée de théâtre inoubliable.',
  'Théâtre contemporain inspiré des mythes berbères. Un roi, une parole, une mémoire.',
  'roi-novembre.jpg',
  150, 150,
  '2026-07-17', '19:30',
  'Théâtre Municipal', 'Place de la Culture, Rabat',
  120, 200.00, 100.00, 'Troupe Al Masrah', 'actif', 1, 1
),
(
  'Nuits de Gnawa',
  'nuits-de-gnawa',
  'Une cérémonie musicale Gnawa transcendantale, pont entre le spirituel et l''artistique. Les maâlem et leurs troupes vous guident dans un voyage rythmique et mystique. La transe, les couleurs, les rythmes ancestraux : une expérience culturelle et humaine profonde.',
  'Cérémonie musicale Gnawa entre transe, rythmes et spiritualité.',
  'nuits-gnawa.jpg',
  400, 400,
  '2026-07-18', '22:00',
  'Jardin des Hespérides', 'Route de la Médina, Marrakech',
  180, 120.00, 60.00, 'Maâlem Hassan Boussou', 'actif', 0, 4
),
(
  'La Fileuse de Songes',
  'la-fileuse-de-songes',
  'Un spectacle de conte et marionnettes géantes pour toute la famille. La conteuse Amira tisse des récits enchanteurs peuplés de djinns bienveillants, de sultanes courageuses et de voyageurs intrépides. La magie du storytelling oral revisité avec des arts plastiques contemporains.',
  'Contes et marionnettes géantes pour petits et grands.',
  'fileuse-songes.jpg',
  250, 250,
  '2026-07-19', '17:00',
  'Scène Famille', 'Jardin Hamria, Meknès',
  75, 80.00, 40.00, 'Amira Bensalah & Compagnie', 'actif', 0, 5
),
(
  'Électra – Corps en Révolte',
  'electra-corps-en-revolte',
  'Une relecture féministe et contemporaine du mythe d''Électre. Performance mêlant théâtre physique, vidéo en direct et musique électronique live. Un spectacle viscéral et politique sur la transmission, la mémoire et la résistance des corps féminins à travers les âges.',
  'Performance théâtrale féministe : corps, mémoire et résistance.',
  'electra.jpg',
  120, 120,
  '2026-07-20', '20:00',
  'Espace Industriel L''Usine', 'Rue Moulay Rachid, Casablanca',
  100, 220.00, 110.00, 'Collectif Corps Debout', 'actif', 1, 6
);

-- ============================================================
-- TABLE : reservations
-- ============================================================
CREATE TABLE `reservations` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code_reservation` VARCHAR(20)  NOT NULL,
  `spectacle_id`     INT UNSIGNED NOT NULL,
  `nom_complet`      VARCHAR(255) NOT NULL,
  `email`            VARCHAR(255) NOT NULL,
  `telephone`        VARCHAR(20)  DEFAULT NULL,
  `nb_adultes`       TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `nb_enfants`       TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `nb_total_billets` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `montant_total`    DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `mode_reservation` ENUM('en_ligne','sur_place') NOT NULL DEFAULT 'en_ligne',
  `statut`           ENUM('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente',
  `statut_paiement`  ENUM('non_paye','paye','rembourse') NOT NULL DEFAULT 'non_paye',
  `notes`            TEXT DEFAULT NULL,
  `ip_address`       VARCHAR(45) DEFAULT NULL,
  `date_reservation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_reservations_code` (`code_reservation`),
  KEY `idx_reservations_spectacle` (`spectacle_id`),
  KEY `idx_reservations_email` (`email`),
  KEY `idx_reservations_statut` (`statut`),
  KEY `idx_reservations_date` (`date_reservation`),
  CONSTRAINT `fk_reservations_spectacle`
    FOREIGN KEY (`spectacle_id`) REFERENCES `spectacles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE : tickets
-- ============================================================
CREATE TABLE `tickets` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservation_id`   INT UNSIGNED NOT NULL,
  `code_ticket`      VARCHAR(50)  NOT NULL,
  `qr_data`          TEXT DEFAULT NULL,
  `statut`           TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0 = non validé, 1 = validé (entrée)',
  `date_validation`  TIMESTAMP NULL DEFAULT NULL COMMENT 'Date du premier scan valide',
  `date_generation`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tickets_reservation` (`reservation_id`),
  UNIQUE KEY `uk_tickets_code` (`code_ticket`),
  CONSTRAINT `fk_tickets_reservation`
    FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE : contacts (messages du formulaire)
-- ============================================================
CREATE TABLE `contacts` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom`        VARCHAR(100) NOT NULL,
  `email`      VARCHAR(255) NOT NULL,
  `sujet`      VARCHAR(255) NOT NULL,
  `message`    TEXT NOT NULL,
  `lu`         TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- VUE : statistiques globales (optionnel)
-- ============================================================
CREATE OR REPLACE VIEW `v_statistiques` AS
SELECT
  (SELECT COUNT(*) FROM `reservations` WHERE `statut` != 'annulee') AS total_reservations,
  (SELECT COALESCE(SUM(`nb_total_billets`), 0) FROM `reservations` WHERE `statut` != 'annulee') AS total_billets,
  (SELECT COALESCE(SUM(`montant_total`), 0) FROM `reservations` WHERE `statut` != 'annulee') AS recettes_totales,
  (SELECT COUNT(*) FROM `spectacles` WHERE `statut` = 'complet') AS spectacles_complets,
  (SELECT COUNT(*) FROM `spectacles` WHERE `statut` = 'actif') AS spectacles_actifs,
  (SELECT COUNT(*) FROM `spectacles`) AS total_spectacles;
