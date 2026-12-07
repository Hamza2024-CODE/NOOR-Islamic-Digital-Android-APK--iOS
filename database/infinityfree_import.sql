-- NOOR Platform — InfinityFree UTF-8 Clean Import
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `audit_logs`, `user_favorites`, `audio_tracks`, `library_books`, `library_categories`, `seerah_sections`, `azkar_progress`, `azkar_items`, `azkar_categories`, `quran_reading_progress`, `quran_bookmarks`, `quran_reciters`, `quran_surahs`, `content_sources`, `content_licenses`, `notification_subscriptions`, `user_preferences`, `users`, `roles`;

-- NOOR (منصة نور الإسلامية) - MySQL / MariaDB Schema
-- Compatible with MariaDB 10.4+ / MySQL 8.0+ (XAMPP)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;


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
  `enabled_prayers` TEXT NULL,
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


-- NOOR (منصة نور الإسلامية) - Seed Data

SET NAMES utf8mb4;

-- Roles
INSERT IGNORE INTO `roles` (`id`, `slug`, `name_ar`, `name_fr`, `name_en`) VALUES
(1, 'super_admin', 'مدير عام', 'Super Administrateur', 'Super Administrator'),
(2, 'content_admin', 'مدير المحتوى', 'Administrateur de contenu', 'Content Administrator'),
(3, 'religious_reviewer', 'مراجع علمي', 'Réviseur religieux', 'Religious Reviewer'),
(4, 'audio_admin', 'مدير الصوتيات', 'Administrateur audio', 'Audio Administrator'),
(5, 'translator', 'مترجم', 'Traducteur', 'Translator'),
(6, 'user', 'مستخدم', 'Utilisateur', 'Regular User');

-- Default Users (Password for both: Noor2026!)
-- Hash generated via PHP password_hash('Noor2026!', PASSWORD_BCRYPT)
INSERT IGNORE INTO `users` (`id`, `role_id`, `name`, `email`, `password_hash`, `preferred_lang`, `theme`, `daily_quran_goal_pages`) VALUES
(1, 1, 'مشرف منصة نور', 'admin@noor.local', '$2y$10$vuVzGGGknzE2esL9.PdevO1zXswHupKMiI6Bp3bpPt.52WMiRahz.', 'ar', 'light', 4),
(2, 6, 'عبد الله', 'user@noor.local', '$2y$10$vuVzGGGknzE2esL9.PdevO1zXswHupKMiI6Bp3bpPt.52WMiRahz.', 'ar', 'light', 2);

INSERT IGNORE INTO `user_preferences` (`user_id`, `city`, `country`, `latitude`, `longitude`, `timezone`, `calculation_method`) VALUES
(1, 'Makkah', 'Saudi Arabia', 21.4224870, 39.8262060, 'Asia/Riyadh', 'UmmAlQura'),
(2, 'Paris', 'France', 48.8566140, 2.3522219, 'Europe/Paris', 'UOIF');

-- Content Licenses
INSERT IGNORE INTO `content_licenses` (`id`, `code`, `name`, `url`, `allows_redistribution`, `allows_commercial`, `requires_attribution`, `notes`) VALUES
(1, 'QURAN-FOUNDATION', 'Quran Foundation API Terms', 'https://api-docs.quran.com/', 1, 0, 1, 'Canonical Quran text must remain unaltered with attribution.'),
(2, 'TANZIL-TERMS', 'Tanzil Project License', 'https://tanzil.net/download/', 1, 1, 1, 'Text must not be modified; attribution to Tanzil.net required.'),
(3, 'CC-BY-NC-SA-4.0', 'Creative Commons BY-NC-SA 4.0', 'https://creativecommons.org/licenses/by-nc-sa/4.0/', 1, 0, 1, 'Used by OpenITI corpus; non-commercial with attribution and share-alike.'),
(4, 'PUBLIC-DOMAIN', 'Public Domain / Classical Heritage', 'https://archive.org/', 1, 1, 1, 'Classical texts; verify modern edition/تحقيق rights separately.'),
(5, 'MIT-OPEN', 'MIT / Open Source API', 'https://github.com/batoulapps/adhan-js', 1, 1, 1, 'Open-source astronomical and utility libraries.');

-- Content Sources
INSERT IGNORE INTO `content_sources` (`id`, `name`, `url`, `api_endpoint`, `license_id`, `category`, `attribution_text`, `is_verified`) VALUES
(1, 'Quran Foundation (Quran.com)', 'https://quran.com/developers', 'https://api.quran.com/api/v4', 1, 'quran', 'Quran Foundation Content API v4', 1),
(2, 'AlQuran Cloud API', 'https://alquran.cloud/api', 'https://api.alquran.cloud/v1', 2, 'quran', 'AlQuran Cloud / Tanzil Uthmani Text', 1),
(3, 'Tanzil.net', 'https://tanzil.net/', 'https://tanzil.net/download/', 2, 'quran', 'Tanzil Quran Text Project', 1),
(4, 'AlAdhan Prayer Times API', 'https://aladhan.com/prayer-times-api', 'https://api.aladhan.com/v1', 5, 'prayer', 'AlAdhan Islamic Network API', 1),
(5, 'Adhan JS (Batoul Apps)', 'https://github.com/batoulapps/adhan-js', NULL, 5, 'prayer', 'Batoul Apps Adhan Astronomical Library', 1),
(6, 'Sunnah.com API', 'https://github.com/sunnah-com/api', 'https://api.sunnah.com/v1', 1, 'hadith', 'Sunnah.com Hadith Collection', 1),
(7, 'Hisn al-Muslim (حصن المسلم)', 'https://hisnmuslim.com/', NULL, 4, 'azkar', 'Sa\'id bin Ali bin Wahf Al-Qahtani', 1),
(8, 'OpenITI Corpus', 'https://openiti.org/', 'https://openiti.org/documentation/', 3, 'books', 'Open Islamicate Texts Initiative (CC BY-NC-SA 4.0)', 1),
(9, 'Al-Maktaba Al-Shamela (المكتبة الشاملة)', 'https://shamela.ws/', NULL, 4, 'books', 'Shamela Digital Library Index', 1),
(10, 'QuranicAudio / Islamic Network CDN', 'https://quranicaudio.com/', 'https://cdn.islamic.network/quran/audio/128', 1, 'audio', 'QuranicAudio & Islamic Network', 1),
(11, 'Internet Archive', 'https://archive.org/', 'https://archive.org/advancedsearch.php', 4, 'books', 'Internet Archive Public Domain Islamic Collection', 1);

-- Quran Reciters
INSERT IGNORE INTO `quran_reciters` (`id`, `slug`, `name_ar`, `name_fr`, `name_en`, `style`, `audio_base_url`, `source_id`, `is_active`) VALUES
(1, 'ar.alafasy', 'مشاري راشد العفاسي', 'Mishary Rashid Alafasy', 'Mishary Rashid Alafasy', 'Murattal', 'https://cdn.islamic.network/quran/audio-surah/128/ar.alafasy', 10, 1),
(2, 'ar.abdulbasitmurattal', 'عبد الباسط عبد الصمد (مرتل)', 'Abdulbasit Abdussamad (Murattal)', 'Abdulbasit Abdussamad (Murattal)', 'Murattal', 'https://cdn.islamic.network/quran/audio-surah/128/ar.abdulbasitmurattal', 10, 1),
(3, 'ar.husary', 'محمود خليل الحصري', 'Mahmoud Khalil Al-Husary', 'Mahmoud Khalil Al-Husary', 'Murattal', 'https://cdn.islamic.network/quran/audio-surah/128/ar.husary', 10, 1),
(4, 'ar.mahermuaiqly', 'ماهر المعيقلي', 'Maher Al-Muaiqly', 'Maher Al-Muaiqly', 'Murattal', 'https://cdn.islamic.network/quran/audio-surah/128/ar.mahermuaiqly', 10, 1);

-- Azkar Categories
INSERT IGNORE INTO `azkar_categories` (`id`, `slug`, `title_ar`, `title_fr`, `title_en`, `icon`, `sort_order`) VALUES
(1, 'morning', 'أذكار الصباح', 'Invocations du matin', 'Morning Azkar', 'sunrise', 1),
(2, 'evening', 'أذكار المساء', 'Invocations du soir', 'Evening Azkar', 'sunset', 2),
(3, 'after-prayer', 'أذكار بعد الصلاة', 'Après la prière', 'After Prayer Azkar', 'sparkles', 3),
(4, 'sleep', 'أذكار النوم والاستيقاظ', 'Sommeil et réveil', 'Sleep & Waking Up', 'moon', 4),
(5, 'quran-duas', 'أدعية من القرآن والسنة', 'Invocations du Coran et de la Sunna', 'Quranic & Prophetic Duas', 'heart-handshake', 5);

-- Azkar Items
INSERT IGNORE INTO `azkar_items` (`id`, `category_id`, `text_ar`, `translation_fr`, `translation_en`, `reference_ar`, `reference_fr`, `reference_en`, `hadith_grade`, `repeat_count`, `source_id`, `status`, `sort_order`) VALUES
(1, 1,
 'أَصْبَحْنَا وَأَصْبَحَ الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ.',
 'Nous voici au matin et la royauté appartient à Allah. Louange à Allah, il n\'y a de divinité digne d\'adoration qu\'Allah, Seul sans associé. À Lui la royauté, à Lui la louange et Il est Omnipotent.',
 'We have reached the morning and at this very time all sovereignty belongs to Allah, and all praise is for Allah. None has the right to be worshipped except Allah, alone, without partner; to Him belongs all sovereignty and praise, and He is over all things omnipotent.',
 'صحيح مسلم (2723) - حصن المسلم', 'Sahih Muslim (2723) - Hisn al-Muslim', 'Sahih Muslim (2723) - Hisn al-Muslim', 'Sahih', 1, 7, 'published', 1),
(2, 1,
 'اللَّهُمَّ أَنْتَ رَبِّي لَا إِلَهَ إِلَّا أَنْتَ، خَلَقْتَنِي وَأَنَا عَبْدُكَ، وَأَنَا عَلَى عَهْدِكَ وَوَعْدِكَ مَا اسْتَطَعْتُ، أَعُوذُ بِكَ مِنْ شَرِّ مَا صَنَعْتُ، أَبُوءُ لَكَ بِنِعْمَتِكَ عَلَيَّ، وَأَبُوءُ بِذَنْبِي فَاغْفِرْ لِي فَإِنَّهُ لَا يَغْفِرُ الذُّنُوبَ إِلَّا أَنْتَ.',
 'Ô Allah, Tu es mon Seigneur, il n\'y a de divinité que Toi. Tu m\'as créé et je suis Ton serviteur. Je m\'en tiens à Ton pacte et à Ta promesse autant que je le peux. Je cherche refuge auprès de Toi contre le mal que j\'ai commis.',
 'O Allah, You are my Lord, none has the right to be worshipped except You. You created me and I am Your servant, and I abide to Your covenant and promise as best I can. I take refuge in You from the evil of what I have done.',
 'صحيح البخاري (6306) - سيد الاستغفار', 'Sahih al-Bukhari (6306) - Sayyid al-Istighfar', 'Sahih al-Bukhari (6306) - Master Supplication for Forgiveness', 'Sahih', 1, 7, 'published', 2),
(3, 1,
 'سُبْحَانَ اللَّهِ وَبِحَمْدِهِ.',
 'Gloire et louange à Allah.',
 'Glory be to Allah and praise Him.',
 'صحيح مسلم (2692)', 'Sahih Muslim (2692)', 'Sahih Muslim (2692)', 'Sahih', 100, 7, 'published', 3),
(4, 2,
 'أَمْسَيْنَا وَأَمْسَى الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ.',
 'Nous voici au soir et la royauté appartient à Allah. Louange à Allah, nul n\'est digne d\'adoration sauf Allah Seul sans associé.',
 'We have reached the evening and at this very time all sovereignty belongs to Allah, and all praise is for Allah. None has the right to be worshipped except Allah, alone, without partner.',
 'صحيح مسلم (2723) - حصن المسلم', 'Sahih Muslim (2723) - Hisn al-Muslim', 'Sahih Muslim (2723) - Hisn al-Muslim', 'Sahih', 1, 7, 'published', 1),
(5, 2,
 'بِسْمِ اللَّهِ الَّذِي لَا يَضُرُّ مَعَ اسْمِهِ شَيْءٌ فِي الْأَرْضِ وَلَا فِي السَّمَاءِ وَهُوَ السَّمِيعُ الْعَلِيمُ.',
 'Au nom d\'Allah, avec le nom duquel rien sur terre ni dans les cieux ne peut nuire, et Il est l\'Audient, l\'Omniscient.',
 'In the name of Allah with whose name nothing is harmed on earth nor in the heavens, and He is the All-Hearing, the All-Knowing.',
 'سنن أبي داود (5088) والترمذي (3388)', 'Abu Dawud (5088) & At-Tirmidhi (3388)', 'Abu Dawud (5088) & At-Tirmidhi (3388)', 'Sahih', 3, 7, 'published', 2),
(6, 3,
 'أَسْتَغْفِرُ اللَّهَ (ثلاثاً) اللَّهُمَّ أَنْتَ السَّلَامُ وَمِنْكَ السَّلَامُ، تَبَارَكْتَ يَا ذَا الْجَلَالِ وَالْإِكْرَامِ.',
 'Je demande pardon à Allah (3 fois). Ô Allah, Tu es la Paix et la paix vient de Toi. Béni sois-Tu, ô Détenteur de la majesté et de la générosité.',
 'I seek forgiveness from Allah (3 times). O Allah, You are Peace and from You comes peace. Blessed are You, O Possessor of majesty and honor.',
 'صحيح مسلم (591)', 'Sahih Muslim (591)', 'Sahih Muslim (591)', 'Sahih', 1, 7, 'published', 1),
(7, 3,
 'سُبْحَانَ اللَّهِ، وَالْحَمْدُ لِلَّهِ، وَاللَّهُ أَكْبَرُ.',
 'Gloire à Allah, louange à Allah, Allah est le Plus Grand (33 fois chacun).',
 'Glory be to Allah, Praise be to Allah, Allah is the Greatest (33 times each).',
 'صحيح مسلم (597)', 'Sahih Muslim (597)', 'Sahih Muslim (597)', 'Sahih', 33, 7, 'published', 2),
(8, 4,
 'بِاسْمِكَ اللَّهُمَّ أَمُوتُ وَأَحْيَا.',
 'En Ton nom, ô Allah, je meurs et je vis.',
 'In Your name, O Allah, I die and I live.',
 'صحيح البخاري (6324)', 'Sahih al-Bukhari (6324)', 'Sahih al-Bukhari (6324)', 'Sahih', 1, 7, 'published', 1),
(9, 5,
 'رَبَّنَا آتِنَا فِي الدُّنْيَا حَسَنَةً وَفِي الْآخِرَةِ حَسَنَةً وَقِنَا عَذَابَ النَّارِ.',
 'Seigneur ! Accorde-nous belle part ici-bas, et belle part aussi dans l\'au-delà ; et protège-nous du châtiment du Feu.',
 'Our Lord, give us in this world [that which is] good and in the Hereafter [that which is] good and protect us from the punishment of the Fire.',
 'سورة البقرة: 201', 'Sourate Al-Baqara : 201', 'Surah Al-Baqarah: 201', 'Quran', 1, 1, 'published', 1);

-- Seerah Sections (Chronological)
INSERT IGNORE INTO `seerah_sections` (`id`, `slug`, `period_years`, `title_ar`, `title_fr`, `title_en`, `summary_ar`, `summary_fr`, `summary_en`, `content_ar`, `content_fr`, `content_en`, `lessons_ar`, `lessons_fr`, `lessons_en`, `references_text`, `status`, `sort_order`) VALUES
(1, 'birth-and-childhood', '570 - 595 CE', 'المولد الشريف والنشأة المباركة', 'Naissance et jeunesse du Prophète ﷺ', 'Birth & Early Life of the Prophet ﷺ',
 'وُلد النبي محمد ﷺ في مكة المكرمة عام الفيل، ونشأ يتيماً في كفالة جده عبد المطلب ثم عمه أبي طالب، وعُرف بالصادق الأمين.',
 'Le Prophète Muhammad ﷺ est né à La Mecque durant l\'année de l\'Éléphant. Orphelin très tôt, il fut connu pour sa véracité et sa loyauté (As-Sadiq Al-Amin).',
 'Prophet Muhammad ﷺ was born in Makkah in the Year of the Elephant. Raised an orphan, he became renowned among Quraysh as As-Sadiq Al-Amin (The Truthful, The Trustworthy).',
 'وُلد رسول الله محمد بن عبد الله ﷺ في مكة المكرمة يوم الاثنين في شهر ربيع الأول عام الفيل (نحو 570م). توفي والده عبد الله قبل ولادته، ثم أُرسل إلى بادية بني سعد عند مرضعته حليمة السعدية حيث شبّ على الفصاحة وصفاء الفطرة. وبعد وفاة أمه آمنة بنت وهب وهو في السادسة، كفله جده عبد المطلب ثم عمه أبو طالب. عمل في رعي الغنم ثم في التجارة، واشتهر بأمانته وحكمته قبل البعثة.',
 'Le Messager d\'Allah Muhammad ibn Abdillah ﷺ naquit à La Mecque un lundi du mois de Rabi\' al-Awwal, en l\'année de l\'Éléphant (vers 570). Confié à Halima as-Sa\'diyya dans le désert, il grandit dans la droiture. Après le décès de sa mère Amina puis de son grand-père Abd al-Muttalib, son oncle Abu Talib prit soin de lui. Sa probité dans le commerce lui valut le titre d\'Al-Amin.',
 'The Messenger of Allah Muhammad ibn Abdullah ﷺ was born in Makkah on a Monday in Rabi\' al-Awwal during the Year of the Elephant (c. 570 CE). His father Abdullah passed away before his birth. Raised early in the desert with Halimah al-Sa\'diyah, and later cared for by his grandfather Abdul-Muttalib and uncle Abu Talib, he worked as a shepherd and merchant and earned universal respect for his integrity.',
 'الأمانة والصدق أساس الدعوة قبل نزول الوحي، والصبر على اليتم والعمل الشريف يبنيان الشخصية القيادية.',
 'L\'intégrité et la véracité précèdent et soutiennent le message prophétique.',
 'Integrity and trustworthiness lay the foundation for moral leadership long before revelation.',
 'الرحيق المختوم (صفي الرحمن المباركفوري)؛ السيرة النبوية لابن هشام؛ صحيح البخاري.', 'published', 1),
(2, 'revelation-makkah', '610 - 622 CE', 'بدء الوحي والعهد المكي', 'Début de la Révélation et période mecquoise', 'Beginning of Revelation & Meccan Period',
 'نزل الوحي في غار حراء بقوله تعالى: (اقْرَأْ بِاسْمِ رَبِّكَ الَّذِي خَلَقَ)، وامتد العهد المكي ثلاث عشرة سنة في بناء العقيدة والصبر على الأذى.',
 'La révélation débuta dans la grotte de Hira avec les premiers versets de la sourate Al-\'Alaq, ouvrant treize années d\'éducation spirituelle et de patience à La Mecque.',
 'Revelation began in the Cave of Hira with "Read in the name of your Lord", inaugurating thirteen years of spiritual grounding, monotheism, and steadfastness in Makkah.',
 'لما بلغ النبي ﷺ الأربعين من عمره، حُبِّب إليه الخلاء فكان يتحنث في غار حراء. وفي ليلة من ليالي رمضان نزل عليه جبريل عليه السلام بأولى آيات سورة العلق. بدأت الدعوة سراً ثلاث سنوات، ثم جهر بها ﷺ، فواجه المسلمون الأوائل أذى قريش بصبر وثبات، وهاجر بعضهم إلى الحبشة. وشهدت هذه المرحلة رحلة الإسراء والمعراج وفرض الصلوات الخمس.',
 'À l\'âge de quarante ans, alors qu\'il se recueillait dans la grotte de Hira, l\'ange Jibril lui transmit les premiers versets du Coran. Pendant treize ans à La Mecque, le Prophète ﷺ appela au monothéisme pur. Face aux persécutions, les premiers croyants firent preuve d\'une endurance exemplaire, et les cinq prières quotidiennes furent prescrites lors du Voyage Nocturne (Al-Isra wal-Mi\'raj).',
 'At age forty, while meditating in the Cave of Hira, Angel Jibril brought the first verses of Surah Al-Alaq. For thirteen years in Makkah, the Prophet ﷺ called to pure monotheism. Early believers endured severe persecution with patience, some migrated to Abyssinia, and the five daily prayers were prescribed during Al-Isra wal-Mi\'raj.',
 'ترسيخ التوحيد وبناء الإنسان المؤمن يسبق بناء الدولة، والثبات على المبدأ رغم الشدائد.',
 'L\'ancrage spirituel et la patience précèdent l\'établissement de la communauté.',
 'Spiritual resilience and conviction precede societal transformation.',
 'صحيح البخاري (كتاب بدء الوحي)؛ الرحيق المختوم؛ السيرة النبوية لابن كثير.', 'published', 2),
(3, 'hijrah-madinah', '622 - 630 CE', 'الهجرة وبناء المجتمع المدني', 'L\'Hégire et l\'édification de Médine', 'The Hijrah & Madinan Community',
 'هاجر النبي ﷺ مع أبي بكر الصديق إلى المدينة المنورة، وأسس المسجد النبوي وآخى بين المهاجرين والأنصار وكتب وثيقة المدينة.',
 'L\'Hégire vers Médine marqua la fondation d\'une société juste unie par la fraternité entre Muhajirun et Ansar et la Charte de Médine.',
 'The Prophet ﷺ migrated to Madinah with Abu Bakr, establishing the Prophet\'s Mosque, brotherhood between Muhajirun and Ansar, and the Constitution of Madinah.',
 'في السنة الثالثة عشرة للبعثة، أذن الله لرسوله ﷺ بالهجرة إلى يثرب (المدينة المنورة) بصحبة أبي بكر الصديق رضي الله عنه. كان أول عمل قام به ﷺ بناء المسجد النبوي، والمؤاخاة بين المهاجرين والأنصار، ووضع صحيفة المدينة التي نظمت التعايش والعدل بين مكونات المجتمع. كما شُرع الأذان وصيام رمضان والزكاة، ووقعت غزوات كبرى دفاعاً عن الدعوة كغزوة بدر وأحد والأحزاب.',
 'En 622, le Prophète ﷺ accomplit l\'Hégire vers Médine avec Abu Bakr. Ses premières initiatives furent l\'édification de la Mosquée du Prophète, l\'établissement de la fraternité entre Émigrants et Auxiliaires, et la rédaction de la Constitution de Médine garantissant justice et coexistence.',
 'In 622 CE, the Prophet ﷺ migrated to Madinah accompanied by Abu Bakr. His first acts were building Al-Masjid an-Nabawi, establishing brotherhood between the Muhajirun and Ansar, and drafting the Constitution of Madinah to uphold justice and civic harmony.',
 'التخطيط والتوكل، وبناء المجتمع على الأخوة والعدل والتكافل.',
 'Alliance de la planification, de la confiance en Allah et de la justice sociale.',
 'Combining careful planning with trust in Allah, and building communities on brotherhood and justice.',
 'صحيح البخاري؛ السيرة النبوية لابن هشام؛ الرحيق المختوم.', 'published', 3),
(4, 'conquest-farewell', '630 - 632 CE', 'فتح مكة وحجة الوداع', 'La conquête de La Mecque et le Pèlerinage d\'Adieu', 'Conquest of Makkah & Farewell Pilgrimage',
 'دخل النبي ﷺ مكة فاتحاً متواضعاً معلناً العفو العام: (اذهبوا فأنتم الطلقاء)، ثم ألقى خطبة حجة الوداع الجامعة لحقوق الإنسان والأخوة.',
 'Entré à La Mecque avec humilité et pardon général, le Prophète ﷺ prononça ensuite le sermon du Pèlerinage d\'Adieu rappelant la dignité humaine et la fraternité.',
 'Entering Makkah in humility with general amnesty, the Prophet ﷺ later delivered the Farewell Sermon affirming human dignity, equality, and faithfulness to the Quran and Sunnah.',
 'في رمضان من السنة الثامنة للهجرة، فتح المسلمون مكة دون قتال يُذكر، وعفا النبي ﷺ عن أهلها قائلاً: (لا تثريب عليكم اليوم، اذهبوا فأنتم الطلقاء). وفي السنة العاشرة حج ﷺ حجة الوداع وألقى خطبته التاريخية في عرفة، مؤكداً حرمة الدماء والأموال والأعراض والمساواة بين الناس بالتقوى، وتاركاً في الأمة كتاب الله وسنته.',
 'En l\'an 8 de l\'Hégire, La Mecque fut ouverte pacifiquement et le Prophète ﷺ accorda un pardon général. En l\'an 10, lors du Pèlerinage d\'Adieu, il rappela le caractère sacré de la vie, des biens et de l\'égalité humaine, léguant le Coran et sa Sunna.',
 'In 8 AH, Makkah opened peacefully and the Prophet ﷺ granted general amnesty. In 10 AH during the Farewell Pilgrimage, he delivered his timeless sermon emphasizing the sanctity of life, property, and human equality, leaving behind the Quran and Sunnah.',
 'الرحمة والعفو عند المقدرة، وشمولية قيم الإسلام في العدل والمساواة.',
 'La clémence dans la victoire et l\'universalité des valeurs de justice.',
 'Mercy in victory and the universal principles of justice and human dignity.',
 'صحيح مسلم (كتاب الحج)؛ الرحيق المختوم؛ البداية والنهاية لابن كثير.', 'published', 4);

-- Library Categories
INSERT IGNORE INTO `library_categories` (`id`, `slug`, `name_ar`, `name_fr`, `name_en`) VALUES
(1, 'tafsir', 'التفسير', 'Tafsir (Exégèse)', 'Tafsir'),
(2, 'hadith', 'الحديث الشريف', 'Hadith', 'Hadith'),
(3, 'seerah', 'السيرة النبوية', 'Sîra (Biographie)', 'Prophetic Seerah'),
(4, 'aqeedah', 'العقيدة والفقه', 'Croyance et Fiqh', 'Aqeedah & Fiqh'),
(5, 'azkar', 'الأذكار والأدعية', 'Invocations', 'Azkar & Duas'),
(6, 'history', 'التاريخ والتراجم', 'Histoire islamique', 'Islamic History');

-- Library Books (with Verified Open-Source & License Metadata)
INSERT IGNORE INTO `library_books` (`id`, `category_id`, `slug`, `title_ar`, `title_fr`, `title_en`, `author_ar`, `author_fr`, `author_en`, `edition`, `publication_year`, `language`, `description_ar`, `description_fr`, `description_en`, `sample_text_ar`, `sample_text_fr`, `sample_text_en`, `source_url`, `allow_download`, `source_id`, `license_id`, `status`) VALUES
(1, 3, 'al-raheeq-al-makhtum', 'الرحيق المختوم', 'Le Nectar Cacheté (Ar-Rahiq Al-Makhtum)', 'The Sealed Nectar (Ar-Raheeq Al-Makhtum)',
 'صفي الرحمن المباركفوري', 'Safi-ur-Rahman Al-Mubarakpuri', 'Safi-ur-Rahman Al-Mubarakpuri', 'طبعة بحثية موثقة', '1979', 'ar',
 'من أشهر كتب السيرة النبوية المعاصرة الحائز على الجائزة الأولى في مسابقة السيرة النبوية العالمية.',
 'Ouvrage de référence moderne sur la biographie du Prophète Muhammad ﷺ, primé au niveau international.',
 'Award-winning modern biography of Prophet Muhammad ﷺ, renowned for chronological clarity and authentic sourcing.',
 'الحمد لله الذي أرسل رسوله بالهدى ودين الحق ليظهره على الدين كله... هذا كتاب في السيرة النبوية اعتمد فيه المؤلف على أصح الروايات التاريخية والحديثية.',
 'Louange à Allah qui a envoyé Son Messager avec la guidée et la religion de vérité. Cet ouvrage retrace la vie du Prophète ﷺ selon les sources les plus fiables.',
 'Praise be to Allah who sent His Messenger with guidance and the religion of truth. This book chronicles the Prophetic Seerah based on authentic historical and hadith sources.',
 'https://shamela.ws/book/12816', 0, 9, 4, 'published'),
(2, 2, 'riyad-as-salihin', 'رياض الصالحين من كلام سيد المرسلين', 'Les Jardins des Vertueux (Riyad as-Salihin)', 'Gardens of the Righteous (Riyad as-Salihin)',
 'الإمام يحيى بن شرف النووي', 'Imam An-Nawawi', 'Imam An-Nawawi', 'تحقيق موثق', '670 هـ', 'ar',
 'مجموعة منتقاة من الأحاديث الصحيحة في الأخلاق والآداب والعبادات.',
 'Recueil classique de hadiths authentiques consacrés à la spiritualité, à l\'éthique et aux actes d\'adoration.',
 'Classical compilation of authentic hadiths covering character, worship, manners, and spiritual purification.',
 'باب الإخلاص وإحضار النية في جميع الأعمال والأقوال: عن أمير المؤمنين أبي حفص عمر بن الخطاب رضي الله عنه قال: سمعت رسول الله ﷺ يقول: إنما الأعمال بالنيات، وإنما لكل امرئ ما نوى.',
 'Chapitre de la sincérité : D\'après Omar ibn al-Khattab, le Messager d\'Allah ﷺ a dit : « Les actes ne valent que par leurs intentions... »',
 'Chapter on Sincerity: Narrated Umar bin Al-Khattab: I heard Allah\'s Messenger ﷺ saying, "The reward of deeds depends upon the intentions..."',
 'https://sunnah.com/riyadussalihin', 0, 6, 4, 'published'),
(3, 2, 'nawawi-40', 'الأربعون النووية', 'Les Quarante Hadiths de l\'Imam An-Nawawi', 'Imam An-Nawawi\'s Forty Hadith',
 'الإمام يحيى بن شرف النووي', 'Imam An-Nawawi', 'Imam An-Nawawi', 'نص محقق مفتوح المصدر', '676 هـ', 'ar',
 'أربعون حديثاً جامعاً لأصول الدين وقواعد الإسلام.',
 'Quarante-deux hadiths fondamentaux résumant les principes essentiels de l\'Islam.',
 'Forty-two foundational hadiths encapsulating the core principles and jurisprudence of Islam.',
 'الحديث الأول: إنما الأعمال بالنيات. الحديث الثاني: حديث جبريل عليه السلام في بيان مراتب الدين: الإسلام والإيمان والإحسان.',
 'Hadith 1 : Les actes ne valent que par les intentions. Hadith 2 : Le hadith de Jibril sur l\'Islam, l\'Iman et l\'Ihsan.',
 'Hadith 1: Actions are judged by intentions. Hadith 2: Hadith of Jibril defining Islam, Iman, and Ihsan.',
 'https://sunnah.com/nawawi40', 0, 6, 4, 'published'),
(4, 5, 'hisn-al-muslim', 'حصن المسلم من أذكار الكتاب والسنة', 'La Citadelle du Musulman (Hisn al-Muslim)', 'Fortress of the Muslim (Hisn al-Muslim)',
 'سعيد بن علي بن وهف القحطاني', 'Sa\'id bin Ali Al-Qahtani', 'Sa\'id bin Ali Al-Qahtani', 'طبعة موثقة بالأدلة', '1988', 'ar',
 'كتاب جامع للأذكار والأدعية اليومية المأثورة عن النبي ﷺ مع تخريج كل ذكر.',
 'Recueil de poche indispensable des invocations authentiques du matin, du soir et du quotidien.',
 'Essential compilation of authentic daily supplications and remembrances from the Quran and Sunnah.',
 'الحمد لله نحمده ونستعينه ونستغفره... هذا مختصر اختصرته من كتابي الذكر والدعاء والعلاج بالرقي من الكتاب والسنة.',
 'Louange à Allah... Ce recueil rassemble les invocations authentiques tirées du Coran et de la Sunna.',
 'All praise is due to Allah... This concise book gathers authentic remembrances from the Quran and Sunnah.',
 'https://hisnmuslim.com/', 0, 7, 4, 'published'),
(5, 1, 'tafsir-al-sadi', 'تيسير الكريم الرحمن في تفسير كلام المنان', 'Tafsir As-Sa\'di', 'Tafsir As-Sa\'di',
 'الشيخ عبد الرحمن بن ناصر السعدي', 'Cheikh Abdurrahman As-Sa\'di', 'Shaykh Abdurrahman As-Sa\'di', 'طبعة إلكترونية موثقة', '1376 هـ', 'ar',
 'تفسير ميسر وواضح المعاني يجمع بين سلاسة العبارة وعمق الفوائد الإيمانية.',
 'Exégèse claire et accessible du Saint Coran, mettant l\'accent sur les enseignements spirituels et pratiques.',
 'Clear, accessible Quran exegesis highlighting linguistic clarity and practical spiritual guidance.',
 'سورة الفاتحة: الحمد لله رب العالمين، أي: الثناء على الله بصفاته التي كلها أوصاف كمال، وبنعمه الظاهرة والباطنة.',
 'Sourate Al-Fatiha : La louange appartient à Allah, Seigneur des mondes...',
 'Surah Al-Fatihah: All praise is for Allah, Lord of all worlds...',
 'https://shamela.ws/book/22668', 0, 9, 4, 'published'),
(6, 6, 'al-bidayah-wan-nihayah', 'البداية والنهاية', 'Al-Bidayah wa\'n-Nihayah (Le Début et la Fin)', 'Al-Bidayah wa\'n-Nihayah (The Beginning and the End)',
 'الحافظ ابن كثير الدمشقي', 'Ibn Kathir', 'Ibn Kathir', 'OpenITI Digital Corpus', '774 هـ', 'ar',
 'موسوعة تاريخية إسلامية كبرى تبدأ ببدء الخلق وتتناول السيرة النبوية والتاريخ الإسلامي.',
 'Grande encyclopédie historique islamique d\'Ibn Kathir, disponible dans le corpus ouvert OpenITI.',
 'Monumental Islamic historical chronicle by Ibn Kathir, indexed in the OpenITI open-source textual corpus.',
 'الحمد لله الأول الآخر، الباطن الظاهر، الذي هو بكل شيء عليم... كتاب جامع لتاريخ الأنبياء والسيرة النبوية.',
 'Grande œuvre historique d\'Ibn Kathir couvrant l\'histoire des prophètes et la Sîra.',
 'Comprehensive historical chronicle by Ibn Kathir covering prophetic history and the Seerah.',
 'https://openiti.org/', 0, 8, 3, 'published');

-- Audio Center Tracks
INSERT IGNORE INTO `audio_tracks` (`id`, `category`, `title_ar`, `title_fr`, `title_en`, `speaker_ar`, `speaker_fr`, `speaker_en`, `audio_url`, `duration_seconds`, `source_id`, `license_id`, `status`) VALUES
(1, 'quran', 'سورة الفاتحة — تلاوة خاشعة', 'Sourate Al-Fatiha — Récitation', 'Surah Al-Fatihah — Recitation', 'مشاري راشد العفاسي', 'Mishary Rashid Alafasy', 'Mishary Rashid Alafasy', 'https://cdn.islamic.network/quran/audio-surah/128/ar.alafasy/1.mp3', 48, 10, 1, 'published'),
(2, 'quran', 'سورة الملك — تلاوة كاملة', 'Sourate Al-Mulk — Récitation complète', 'Surah Al-Mulk — Full Recitation', 'ماهر المعيقلي', 'Maher Al-Muaiqly', 'Maher Al-Muaiqly', 'https://cdn.islamic.network/quran/audio-surah/128/ar.mahermuaiqly/67.mp3', 480, 10, 1, 'published'),
(3, 'quran', 'سورة الكهف — تلاوة مرتلة', 'Sourate Al-Kahf — Récitation Murattal', 'Surah Al-Kahf — Murattal Recitation', 'عبد الباسط عبد الصمد', 'Abdulbasit Abdussamad', 'Abdulbasit Abdussamad', 'https://cdn.islamic.network/quran/audio-surah/128/ar.abdulbasitmurattal/18.mp3', 1920, 10, 1, 'published'),
(4, 'quran', 'سورة الرحمن — تلاوة مرتلة', 'Sourate Ar-Rahman — Récitation Murattal', 'Surah Ar-Rahman — Murattal Recitation', 'محمود خليل الحصري', 'Mahmoud Khalil Al-Husary', 'Mahmoud Khalil Al-Husary', 'https://cdn.islamic.network/quran/audio-surah/128/ar.husary/55.mp3', 660, 10, 1, 'published'),
(5, 'quran', 'سورة يس — تلاوة خاشعة', 'Sourate Ya-Sin — Récitation', 'Surah Ya-Sin — Recitation', 'مشاري راشد العفاسي', 'Mishary Rashid Alafasy', 'Mishary Rashid Alafasy', 'https://cdn.islamic.network/quran/audio-surah/128/ar.alafasy/36.mp3', 980, 10, 1, 'published');

