-- NOOR (منصة نور الإسلامية) - MySQL / MariaDB Schema
-- Compatible with MariaDB 10.4+ / MySQL 8.0+ (XAMPP)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `noor_platform` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `noor_platform`;

-- 1. Roles & Users
CREATE TABLE IF NOT EXISTS `roles` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(50) NOT NULL UNIQUE,
  `name_ar` VARCHAR(100) NOT NULL,
  `name_fr` VARCHAR(100) NOT NULL,
  `name_en` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `role_id` INT UNSIGNED NOT NULL DEFAULT 6,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `preferred_lang` ENUM('ar','fr','en') NOT NULL DEFAULT 'ar',
  `theme` ENUM('light','dark') NOT NULL DEFAULT 'light',
  `daily_quran_goal_pages` SMALLINT UNSIGNED NOT NULL DEFAULT 2,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_preferences` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `city` VARCHAR(120) DEFAULT 'Makkah',
  `country` VARCHAR(120) DEFAULT 'Saudi Arabia',
  `latitude` DECIMAL(10,7) DEFAULT 21.4224870,
  `longitude` DECIMAL(10,7) DEFAULT 39.8262060,
  `timezone` VARCHAR(80) DEFAULT 'Asia/Riyadh',
  `calculation_method` VARCHAR(50) DEFAULT 'UmmAlQura',
  `fajr_offset` TINYINT DEFAULT 0,
  `dhuhr_offset` TINYINT DEFAULT 0,
  `asr_offset` TINYINT DEFAULT 0,
  `maghrib_offset` TINYINT DEFAULT 0,
  `isha_offset` TINYINT DEFAULT 0,
  `notify_before_minutes` TINYINT UNSIGNED DEFAULT 10,
  `adhan_sound` VARCHAR(60) DEFAULT 'makkah',
  `quiet_mode` TINYINT(1) DEFAULT 0,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_prefs_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notification_subscriptions` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NULL,
  `endpoint` TEXT NOT NULL,
  `p256dh` VARCHAR(255) NOT NULL,
  `auth_key` VARCHAR(255) NOT NULL,
  `city` VARCHAR(120) NULL,
  `timezone` VARCHAR(80) DEFAULT 'UTC',
  `enabled_prayers` JSON NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Content Sources & Licenses (Provenance & Attribution)
CREATE TABLE IF NOT EXISTS `content_licenses` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `url` VARCHAR(255) NULL,
  `allows_redistribution` TINYINT(1) NOT NULL DEFAULT 1,
  `allows_commercial` TINYINT(1) NOT NULL DEFAULT 0,
  `requires_attribution` TINYINT(1) NOT NULL DEFAULT 1,
  `notes` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `content_sources` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(180) NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `api_endpoint` VARCHAR(255) NULL,
  `license_id` INT UNSIGNED NULL,
  `category` ENUM('quran','hadith','azkar','prayer','books','audio','seerah') NOT NULL,
  `attribution_text` VARCHAR(255) NULL,
  `is_verified` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_source_license` FOREIGN KEY (`license_id`) REFERENCES `content_licenses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Holy Quran
CREATE TABLE IF NOT EXISTS `quran_surahs` (
  `id` SMALLINT UNSIGNED PRIMARY KEY,
  `name_ar` VARCHAR(100) NOT NULL,
  `name_fr` VARCHAR(100) NOT NULL,
  `name_en` VARCHAR(100) NOT NULL,
  `transliteration` VARCHAR(100) NOT NULL,
  `revelation_place` ENUM('makkah','madinah') NOT NULL,
  `ayah_count` SMALLINT UNSIGNED NOT NULL,
  `juz_start` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `page_start` SMALLINT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quran_reciters` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `name_ar` VARCHAR(150) NOT NULL,
  `name_fr` VARCHAR(150) NOT NULL,
  `name_en` VARCHAR(150) NOT NULL,
  `style` VARCHAR(60) DEFAULT 'Murattal',
  `audio_base_url` VARCHAR(255) NOT NULL,
  `source_id` INT UNSIGNED NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT `fk_reciter_source` FOREIGN KEY (`source_id`) REFERENCES `content_sources`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quran_bookmarks` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `surah_id` SMALLINT UNSIGNED NOT NULL,
  `ayah_number` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `note` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_user_surah_ayah` (`user_id`, `surah_id`, `ayah_number`),
  CONSTRAINT `fk_qbm_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_qbm_surah` FOREIGN KEY (`surah_id`) REFERENCES `quran_surahs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quran_reading_progress` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `surah_id` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `ayah_number` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `pages_read_today` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `last_read_date` DATE NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_qrp_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Azkar & Duas
CREATE TABLE IF NOT EXISTS `azkar_categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(60) NOT NULL UNIQUE,
  `title_ar` VARCHAR(150) NOT NULL,
  `title_fr` VARCHAR(150) NOT NULL,
  `title_en` VARCHAR(150) NOT NULL,
  `icon` VARCHAR(50) NOT NULL DEFAULT 'sun',
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `azkar_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `text_ar` TEXT NOT NULL,
  `translation_fr` TEXT NOT NULL,
  `translation_en` TEXT NOT NULL,
  `reference_ar` VARCHAR(255) NOT NULL,
  `reference_fr` VARCHAR(255) NOT NULL,
  `reference_en` VARCHAR(255) NOT NULL,
  `hadith_grade` VARCHAR(100) DEFAULT 'Sahih',
  `repeat_count` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `audio_url` VARCHAR(255) NULL,
  `source_id` INT UNSIGNED NULL,
  `status` ENUM('draft','under_review','approved','published','archived') NOT NULL DEFAULT 'published',
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CONSTRAINT `fk_azkar_cat` FOREIGN KEY (`category_id`) REFERENCES `azkar_categories`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_azkar_source` FOREIGN KEY (`source_id`) REFERENCES `content_sources`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `azkar_progress` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `azkar_item_id` INT UNSIGNED NOT NULL,
  `completed_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `completed_date` DATE NOT NULL,
  UNIQUE KEY `uniq_user_azkar_date` (`user_id`, `azkar_item_id`, `completed_date`),
  CONSTRAINT `fk_azp_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_azp_item` FOREIGN KEY (`azkar_item_id`) REFERENCES `azkar_items`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Prophetic Seerah (السيرة النبوية)
CREATE TABLE IF NOT EXISTS `seerah_sections` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `period_years` VARCHAR(60) NULL,
  `title_ar` VARCHAR(200) NOT NULL,
  `title_fr` VARCHAR(200) NOT NULL,
  `title_en` VARCHAR(200) NOT NULL,
  `summary_ar` TEXT NOT NULL,
  `summary_fr` TEXT NOT NULL,
  `summary_en` TEXT NOT NULL,
  `content_ar` MEDIUMTEXT NOT NULL,
  `content_fr` MEDIUMTEXT NOT NULL,
  `content_en` MEDIUMTEXT NOT NULL,
  `lessons_ar` TEXT NULL,
  `lessons_fr` TEXT NULL,
  `lessons_en` TEXT NULL,
  `references_text` TEXT NOT NULL,
  `audio_url` VARCHAR(255) NULL,
  `audio_duration_sec` INT UNSIGNED NULL,
  `source_id` INT UNSIGNED NULL,
  `status` ENUM('draft','under_review','approved','published','archived') NOT NULL DEFAULT 'published',
  `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CONSTRAINT `fk_seerah_source` FOREIGN KEY (`source_id`) REFERENCES `content_sources`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Islamic Digital Library (المكتبة الإسلامية)
CREATE TABLE IF NOT EXISTS `library_categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(60) NOT NULL UNIQUE,
  `name_ar` VARCHAR(120) NOT NULL,
  `name_fr` VARCHAR(120) NOT NULL,
  `name_en` VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `library_books` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `title_ar` VARCHAR(220) NOT NULL,
  `title_fr` VARCHAR(220) NOT NULL,
  `title_en` VARCHAR(220) NOT NULL,
  `author_ar` VARCHAR(180) NOT NULL,
  `author_fr` VARCHAR(180) NOT NULL,
  `author_en` VARCHAR(180) NOT NULL,
  `investigator` VARCHAR(180) NULL,
  `edition` VARCHAR(120) NULL,
  `publication_year` VARCHAR(30) NULL,
  `language` VARCHAR(20) NOT NULL DEFAULT 'ar',
  `description_ar` TEXT NOT NULL,
  `description_fr` TEXT NOT NULL,
  `description_en` TEXT NOT NULL,
  `sample_text_ar` MEDIUMTEXT NULL,
  `sample_text_fr` MEDIUMTEXT NULL,
  `sample_text_en` MEDIUMTEXT NULL,
  `source_url` VARCHAR(255) NOT NULL,
  `download_url` VARCHAR(255) NULL,
  `allow_download` TINYINT(1) NOT NULL DEFAULT 0,
  `source_id` INT UNSIGNED NULL,
  `license_id` INT UNSIGNED NULL,
  `status` ENUM('draft','under_review','approved','published','archived') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_book_cat` FOREIGN KEY (`category_id`) REFERENCES `library_categories`(`id`),
  CONSTRAINT `fk_book_source` FOREIGN KEY (`source_id`) REFERENCES `content_sources`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_book_license` FOREIGN KEY (`license_id`) REFERENCES `content_licenses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Audio Center
CREATE TABLE IF NOT EXISTS `audio_tracks` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category` ENUM('quran','seerah','lecture','audiobook','azkar') NOT NULL,
  `title_ar` VARCHAR(200) NOT NULL,
  `title_fr` VARCHAR(200) NOT NULL,
  `title_en` VARCHAR(200) NOT NULL,
  `speaker_ar` VARCHAR(150) NOT NULL,
  `speaker_fr` VARCHAR(150) NOT NULL,
  `speaker_en` VARCHAR(150) NOT NULL,
  `audio_url` VARCHAR(255) NOT NULL,
  `duration_seconds` INT UNSIGNED NOT NULL DEFAULT 0,
  `source_id` INT UNSIGNED NULL,
  `license_id` INT UNSIGNED NULL,
  `status` ENUM('draft','under_review','approved','published','archived') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_audio_source` FOREIGN KEY (`source_id`) REFERENCES `content_sources`(`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_audio_license` FOREIGN KEY (`license_id`) REFERENCES `content_licenses`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. User Favorites & Audit Logs
CREATE TABLE IF NOT EXISTS `user_favorites` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `item_type` ENUM('surah','azkar','seerah','book','audio') NOT NULL,
  `item_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_fav` (`user_id`, `item_type`, `item_id`),
  CONSTRAINT `fk_fav_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NULL,
  `action` VARCHAR(100) NOT NULL,
  `entity_type` VARCHAR(80) NOT NULL,
  `entity_id` BIGINT UNSIGNED NULL,
  `details` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
