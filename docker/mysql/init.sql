-- ============================================================
-- Comic Book Library — Database Schema
-- Roles: super_admin, admin, friends (+ visitor = no account)
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- ─── users ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username`   VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email`      VARCHAR(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password`   VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role`       ENUM('super_admin','admin','friends') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'friends',
  `status`     ENUM('active','banned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default super_admin: admin@comics.local / password: superadmin123
-- Default admin: manager@comics.local / password: admin123
-- Default friend: friend@comics.local / password: friend123
INSERT INTO `users` (`id`,`name`,`username`,`email`,`password`,`role`,`status`,`created_at`) VALUES
(1,'Super Admin','superadmin','admin@comics.local','$2y$12$NCBQLkWNJuQD/tUgWw.VaOXQHsVg34zxVc7F1l/et2U4IWEiYFtum','super_admin','active',NOW()),
(2,'Manager','manager','manager@comics.local','$2y$12$NCBQLkWNJuQD/tUgWw.VaOXQHsVg34zxVc7F1l/et2U4IWEiYFtum','admin','active',NOW()),
(3,'Comic Fan','comicfan','fan@comics.local','$2y$12$NCBQLkWNJuQD/tUgWw.VaOXQHsVg34zxVc7F1l/et2U4IWEiYFtum','friends','active',NOW());

-- ─── comics ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `comics` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `serie`       VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `number`      VARCHAR(50)  COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `title`       VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` TEXT COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover_image` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by`  INT DEFAULT NULL,
  `created_at`  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data from the assignment CSV
INSERT INTO `comics` (`id`,`serie`,`number`,`title`,`created_by`) VALUES
(1,'Tom & Jerry (De Vrijbuiter)','A064','De Muizenvanger',2),
(2,'Thomas Pips','C03','De Spekschieters',2),
(3,'Robbedoes Weekblad','1991','2752',2),
(4,'Eppo','1980','35',2),
(5,'Fanfarax','0','In Marseille (Taptoe)',2),
(6,'Donald Duck','2001','14',2),
(7,'Zonneland','1956','26',2),
(8,'Elfen','6','De Missie Van De Blauwe Elfen',2),
(9,'Donald Duck','1964','49',2),
(10,'De Wondersloffen Van Sjakie','31','Golden Goal',2),
(11,'Mondria Cartoonreeks','0','Lekkerbekken Humor',2),
(12,'Gus','2','Mooie Schurk',2),
(13,'Geheime Oorlogen II','6','Tegen Al Het Kwaad',2),
(14,'Korak De Zoon Van Tarzan','51','Een Reusachtig Feest',2),
(15,'Pep','1967','10',2);

-- ─── token_blacklist ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `token_blacklist` (
  `id`             INT NOT NULL AUTO_INCREMENT,
  `token`          TEXT COLLATE utf8mb4_unicode_ci NOT NULL,
  `blacklisted_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
