-- SIM & CRM Klinik Pratama UNUSA - MySQL Import for InfinityFree
-- Generated: 2026-12-27 14:51:32
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_10_18_050000_add_klik_profile_fields_to_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_10_18_050100_create_clinic_tables', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_10_18_050200_create_facilities_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2026_10_18_050300_add_image_path_to_facilities_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2026_10_18_050400_create_promos_screenings_reviews_tables', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9, '2026_11_25_000001_add_image_path_to_services_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10, '2026_11_25_000002_add_profile_preferences_to_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11, '2026_11_25_000003_create_consultations_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12, '2026_11_27_000001_drop_queues_table', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13, '2026_12_01_000001_add_status_to_consultations_table', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14, '2026_12_13_000001_add_reply_status_to_screenings_and_phone_to_users', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15, '2026_12_27_000001_add_reply_tracking_to_consultations_table', 3);

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `email_verified_at` DATETIME NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'member',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `nik` VARCHAR(191) NULL DEFAULT NULL,
  `bpjs` VARCHAR(255) NULL DEFAULT NULL,
  `birth_place` VARCHAR(255) NULL DEFAULT NULL,
  `birth_date` DATE NULL DEFAULT NULL,
  `address` TEXT NULL,
  `gender` VARCHAR(255) NULL DEFAULT NULL,
  `medical_record_number` VARCHAR(191) NULL DEFAULT NULL,
  `deleted_at` DATETIME NULL DEFAULT NULL,
  `phone` VARCHAR(255) NULL DEFAULT NULL,
  `specialization` VARCHAR(255) NULL DEFAULT NULL,
  `preferred_locale` VARCHAR(255) NOT NULL DEFAULT 'id',
  `preferred_theme` VARCHAR(255) NOT NULL DEFAULT 'light',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_medical_record_number_unique` (`medical_record_number`),
  UNIQUE KEY `users_nik_unique` (`nik`),
  KEY `users_active_index` (`active`),
  KEY `users_role_index` (`role`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `active`, `nik`, `bpjs`, `birth_place`, `birth_date`, `address`, `gender`, `medical_record_number`, `deleted_at`, `phone`, `specialization`, `preferred_locale`, `preferred_theme`) VALUES (1, 'Super Administrator', 'superadmin@klik.unusa.ac.id', NULL, '$2y$12$taSckpV0iaVe2UZyfakHHuPCyAhwAoHJ7xP/A7xkcx9H8MZBZxakG', NULL, '2026-12-21 08:27:56', '2026-12-21 08:27:56', 'super_admin', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'id', 'light');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `active`, `nik`, `bpjs`, `birth_place`, `birth_date`, `address`, `gender`, `medical_record_number`, `deleted_at`, `phone`, `specialization`, `preferred_locale`, `preferred_theme`) VALUES (2, 'Administrator Klinik', 'admin@klik.unusa.ac.id', NULL, '$2y$12$XSoowSE/2IPc1SxIq7/7T.J5CJAnznjEMhMU0sc9BII.dYq0RjfS6', NULL, '2026-12-21 08:27:56', '2026-12-21 08:27:56', 'admin', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'id', 'light');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `active`, `nik`, `bpjs`, `birth_place`, `birth_date`, `address`, `gender`, `medical_record_number`, `deleted_at`, `phone`, `specialization`, `preferred_locale`, `preferred_theme`) VALUES (3, 'Dokter Klinik', 'dokter@klik.unusa.ac.id', NULL, '$2y$12$SfVSjhoUlO/jhHOet1hqxOC3nQY56AJtSMgBN5ICmqlwyfTa0aeJi', '14V8cTzqyFpzU0xCSfuRBd2IAOt7WRdT0uPr8Ws7oOOkBgUVZu5biON3zX2f', '2026-12-21 08:27:56', '2026-12-21 08:27:56', 'dokter', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'id', 'light');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `active`, `nik`, `bpjs`, `birth_place`, `birth_date`, `address`, `gender`, `medical_record_number`, `deleted_at`, `phone`, `specialization`, `preferred_locale`, `preferred_theme`) VALUES (4, 'Pasien Demo', 'member@klik.unusa.ac.id', NULL, '$2y$12$5LDLcBaJFwNmCqndsm29puTJUOE2g7g1OxgomknuoK7jviz/ou18W', 'htJfEdLpDkRr5u2tfoRPDOLvhOGlA4ExHGgUIYl9nLzvffsFonOCDQu0u4Sl', '2026-12-21 08:27:57', '2026-12-21 08:27:57', 'member', 1, '3578010101900001', NULL, 'Surabaya', '1990-01-01 00:00:00', 'Surabaya, Jawa Timur', NULL, 'RM00000001', NULL, NULL, NULL, 'id', 'light');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(191) NOT NULL,
  `token` VARCHAR(191) NOT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` VARCHAR(191) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(255) NULL DEFAULT NULL,
  `user_agent` TEXT NULL,
  `payload` TEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_last_activity_index` (`last_activity`),
  KEY `sessions_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('Cr9ql3yWaTo2HSswaaEYhDqdhhSmxqE0rTKymwwo', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJjUUNPbU9KWnhmSVBNb2Z0ajN2cVJjWWNXRmdkaGZsZUR4Y05uMzhxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAyXC9tYXN1ayIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NCwicGFzc3dvcmRfaGFzaF93ZWIiOiJjNTFjNzY5Y2QyOTE1OTBhZDRhYTc3NGVjZDg1NTk4MDFkMDBmYTczODMxZDNjYjdiN2MwZGVkNmI0YTRiMmJhIiwic2hvd19sb2dpbl9zY3JlZW5pbmdfcG9wdXAiOnRydWV9', 1798376765);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES ('5PIPtNShqDKhhYKrMDPEJB049DLvstz0HDrxisTH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJLWENiVHBkS1RxRzFhZWVxRDhteEdHejhvMEFva0Zubnppc3dQbkFEIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJlbWVyZ2VuY3lfc2NyZWVuaW5nX3NlZW4iOnRydWUsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMlwvbWFzdWsiLCJyb3V0ZSI6ImxvZ2luIn19', 1798382280);

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` VARCHAR(191) NOT NULL,
  `value` TEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES ('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1798377018;', 1798377018);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES ('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:1;', 1798377018);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES ('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1798379590;', 1798379590);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES ('laravel-cache-1b6453892473a467d07372d45eb05abc2031647a', 'i:1;', 1798379590);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES ('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1798379639;', 1798379639);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES ('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1798379639);

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` VARCHAR(191) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(191) NOT NULL,
  `payload` TEXT NOT NULL,
  `attempts` INT NOT NULL,
  `reserved_at` INT NULL DEFAULT NULL,
  `available_at` INT NOT NULL,
  `created_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` VARCHAR(191) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` TEXT NOT NULL,
  `options` TEXT NULL,
  `cancelled_at` INT NULL DEFAULT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(191) NOT NULL,
  `connection` VARCHAR(255) NOT NULL,
  `queue` VARCHAR(191) NOT NULL,
  `payload` TEXT NOT NULL,
  `exception` TEXT NOT NULL,
  `failed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `title_en` VARCHAR(255) NULL DEFAULT NULL,
  `description_en` TEXT NULL,
  `icon` VARCHAR(255) NOT NULL DEFAULT 'heart-pulse',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `image_path` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `services_active_index` (`active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`id`, `title`, `description`, `title_en`, `description_en`, `icon`, `active`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (1, 'Konsultasi Dokter Umum', 'Pemeriksaan kesehatan dasar, konsultasi keluhan, dan rencana perawatan bersama dokter umum.', 'General Practitioner Consultation', 'Primary care check-ups, symptom consultations, and care planning with a general practitioner.', 'stethoscope', 1, 1, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `services` (`id`, `title`, `description`, `title_en`, `description_en`, `icon`, `active`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (2, 'Kesehatan Ibu dan Anak', 'Pemantauan kesehatan ibu, anak, tumbuh kembang, dan edukasi keluarga.', 'Maternal and Child Health', 'Care for mothers and children, growth monitoring, and family health education.', 'baby', 1, 2, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `services` (`id`, `title`, `description`, `title_en`, `description_en`, `icon`, `active`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (3, 'Pemeriksaan Laboratorium', 'Pemeriksaan penunjang dasar untuk membantu evaluasi kondisi kesehatan.', 'Laboratory Tests', 'Basic supporting tests to help evaluate your health.', 'flask', 1, 3, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `services` (`id`, `title`, `description`, `title_en`, `description_en`, `icon`, `active`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (4, 'Imunisasi', 'Layanan imunisasi dan informasi pencegahan penyakit untuk keluarga.', 'Immunization', 'Immunization services and disease prevention information for your family.', 'syringe', 1, 4, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `services` (`id`, `title`, `description`, `title_en`, `description_en`, `icon`, `active`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (5, 'Pemeriksaan Kesehatan', 'Pemeriksaan kesehatan berkala dan konsultasi gaya hidup sehat.', 'Health Check-ups', 'Routine health check-ups and healthy lifestyle consultations.', 'activity', 1, 5, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `services` (`id`, `title`, `description`, `title_en`, `description_en`, `icon`, `active`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (6, 'Konsultasi Penyakit Kronis', 'Pendampingan dan pemantauan kondisi kronis bersama tenaga kesehatan.', 'Chronic Condition Care', 'Ongoing support and monitoring for chronic conditions with healthcare professionals.', 'heart-pulse', 1, 6, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);

DROP TABLE IF EXISTS `opening_hours`;
CREATE TABLE `opening_hours` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `day_of_week` INT NOT NULL,
  `opens_at` TIME NULL DEFAULT NULL,
  `closes_at` TIME NULL DEFAULT NULL,
  `is_closed` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opening_hours_day_of_week_unique` (`day_of_week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `opening_hours` (`id`, `day_of_week`, `opens_at`, `closes_at`, `is_closed`, `created_at`, `updated_at`) VALUES (1, 0, NULL, NULL, 1, '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `opening_hours` (`id`, `day_of_week`, `opens_at`, `closes_at`, `is_closed`, `created_at`, `updated_at`) VALUES (2, 1, '08:00:00', '20:00:00', 0, '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `opening_hours` (`id`, `day_of_week`, `opens_at`, `closes_at`, `is_closed`, `created_at`, `updated_at`) VALUES (3, 2, '08:00:00', '20:00:00', 0, '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `opening_hours` (`id`, `day_of_week`, `opens_at`, `closes_at`, `is_closed`, `created_at`, `updated_at`) VALUES (4, 3, '08:00:00', '20:00:00', 0, '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `opening_hours` (`id`, `day_of_week`, `opens_at`, `closes_at`, `is_closed`, `created_at`, `updated_at`) VALUES (5, 4, '08:00:00', '20:00:00', 0, '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `opening_hours` (`id`, `day_of_week`, `opens_at`, `closes_at`, `is_closed`, `created_at`, `updated_at`) VALUES (6, 5, '08:00:00', '20:00:00', 0, '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `opening_hours` (`id`, `day_of_week`, `opens_at`, `closes_at`, `is_closed`, `created_at`, `updated_at`) VALUES (7, 6, '08:00:00', '14:00:00', 0, '2026-12-21 08:27:57', '2026-12-21 08:27:57');

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` VARCHAR(191) NOT NULL,
  `value` TEXT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (1, 'hero_title', 'Layanan kesehatan terpercaya, lebih dekat dengan Anda.', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (2, 'hero_description', 'Temukan layanan kesehatan yang ramah, profesional, dan nyaman untuk Anda dan keluarga. Kami hadir untuk membantu Anda tetap sehat, setiap hari.', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (3, 'vision', 'Menjadi klinik pratama terpercaya yang memberikan pelayanan kesehatan berkualitas, profesional, dan berlandaskan nilai-nilai Islam.', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (4, 'mission', 'Memberikan pelayanan kesehatan yang aman dan bermutu.\nMengembangkan tenaga kesehatan yang kompeten dan empatik.\nMendorong edukasi serta perilaku hidup sehat.', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (5, 'motto', 'Melayani dengan ilmu, merawat dengan hati.', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (6, 'purpose_description', 'Pelayanan yang tulus, mudah diakses, dan didukung tenaga kesehatan profesional.', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (7, 'phone', '+62 31 8472 800', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (8, 'whatsapp_number', '6281234567890', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (9, 'whatsapp_receiver_name', 'Admin KLIK UNUSA', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (10, 'whatsapp_template', 'Halo KLIK Pratama UNUSA, saya ingin konsultasi.\nNama: {nama}\nNIK: {nik}\nKeluhan: {keluhan}', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (11, 'chatbot_enabled', '1', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (12, 'hero_title_en', 'Trusted healthcare, closer to you.', '2026-12-21 08:27:57', '2026-12-21 08:27:57');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (13, 'hero_description_en', 'Find friendly, professional, and comfortable healthcare for you and your family. We are here to help you stay healthy, every day.', '2026-12-21 08:27:58', '2026-12-21 08:27:58');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (14, 'vision_en', 'To be a trusted primary care clinic delivering high-quality, professional healthcare grounded in Islamic values.', '2026-12-21 08:27:58', '2026-12-21 08:27:58');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (15, 'mission_en', 'Provide safe, high-quality healthcare.\nDevelop competent and empathetic healthcare professionals.\nPromote health education and healthy living.', '2026-12-21 08:27:58', '2026-12-21 08:27:58');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (16, 'motto_en', 'Serving with knowledge, caring with heart.', '2026-12-21 08:27:58', '2026-12-21 08:27:58');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (17, 'purpose_description_en', 'Compassionate, accessible care supported by healthcare professionals.', '2026-12-21 08:27:58', '2026-12-21 08:27:58');

DROP TABLE IF EXISTS `doctor_schedules`;
CREATE TABLE `doctor_schedules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `doctor_id` BIGINT UNSIGNED NOT NULL,
  `day_of_week` INT NOT NULL,
  `starts_at` TIME NOT NULL,
  `ends_at` TIME NOT NULL,
  `room` VARCHAR(255) NULL DEFAULT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `doctor_schedules_doctor_id_day_of_week_active_index` (`doctor_id`, `day_of_week`, `active`),
  CONSTRAINT `doctor_schedules_doctor_id_fk` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `doctor_schedules` (`id`, `doctor_id`, `day_of_week`, `starts_at`, `ends_at`, `room`, `active`, `created_at`, `updated_at`) VALUES (1, 3, 1, '08:00:00', '14:00:00', 'Ruang Pemeriksaan 1', 1, '2026-12-21 08:27:58', '2026-12-21 08:27:58');

DROP TABLE IF EXISTS `facilities`;
CREATE TABLE `facilities` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `name_en` VARCHAR(255) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `image_path` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `facilities_sort_order_index` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `facilities` (`id`, `name`, `name_en`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (1, 'Ruang tunggu nyaman', 'Comfortable waiting area', 1, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `facilities` (`id`, `name`, `name_en`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (2, 'Ruang pemeriksaan dokter', 'Consultation rooms', 2, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `facilities` (`id`, `name`, `name_en`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (3, 'Farmasi dan obat-obatan', 'Pharmacy and medication', 3, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `facilities` (`id`, `name`, `name_en`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (4, 'Laboratorium dasar', 'Basic laboratory', 4, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `facilities` (`id`, `name`, `name_en`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (5, 'Ruang tindakan', 'Treatment room', 5, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);
INSERT INTO `facilities` (`id`, `name`, `name_en`, `sort_order`, `created_at`, `updated_at`, `image_path`) VALUES (6, 'Area yang bersih dan terawat', 'Clean, well-maintained facilities', 6, '2026-12-21 08:27:57', '2026-12-21 08:27:57', NULL);

DROP TABLE IF EXISTS `promos`;
CREATE TABLE `promos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `title_en` VARCHAR(255) NULL DEFAULT NULL,
  `description_en` TEXT NULL,
  `banner_path` VARCHAR(255) NULL DEFAULT NULL,
  `starts_at` DATE NULL DEFAULT NULL,
  `ends_at` DATE NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `promos_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `promos` (`id`, `title`, `description`, `title_en`, `description_en`, `banner_path`, `starts_at`, `ends_at`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Pemeriksaan Lab GDA, AU, dan Kolesterol', 'Paket skrining laboratorium sederhana untuk memantau kadar gula darah acak, asam urat, dan kolesterol total dengan hasil cepat.', 'Basic Blood Sugar, Uric Acid & Cholesterol Screening', 'Simple lab checkup package to monitor random blood sugar, uric acid, and total cholesterol with quick turnaround.', NULL, '2026-12-21 00:00:00', '2027-03-21 00:00:00', 1, '2026-12-21 08:27:58', '2026-12-21 08:27:58');
INSERT INTO `promos` (`id`, `title`, `description`, `title_en`, `description_en`, `banner_path`, `starts_at`, `ends_at`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Layanan Perawatan Luka & Nebulizer', 'Tindakan medis rawat luka steril dan terapi uap nebulizer untuk melegakan saluran pernapasan oleh tenaga medis berpengalaman.', 'Wound Care & Nebulizer Therapy', 'Sterile wound dressing and nebulizer steam therapy provided by experienced healthcare staff.', NULL, '2026-12-21 00:00:00', '2027-06-21 00:00:00', 1, '2026-12-21 08:27:58', '2026-12-21 08:27:58');

DROP TABLE IF EXISTS `medical_records`;
CREATE TABLE `medical_records` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` BIGINT UNSIGNED NOT NULL,
  `doctor_id` BIGINT UNSIGNED NOT NULL,
  `complaint` TEXT NOT NULL,
  `vitals` TEXT NULL,
  `diagnosis` VARCHAR(255) NULL DEFAULT NULL,
  `therapy` TEXT NULL,
  `note` TEXT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `medical_records_patient_id_created_at_index` (`patient_id`, `created_at`),
  CONSTRAINT `medical_records_patient_id_fk` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `medical_records_doctor_id_fk` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` BIGINT UNSIGNED NOT NULL,
  `rating` INT NOT NULL DEFAULT 5,
  `staff_friendliness` INT NULL DEFAULT NULL,
  `cleanliness` INT NULL DEFAULT NULL,
  `wait_time` INT NULL DEFAULT NULL,
  `doctor_quality` INT NULL DEFAULT NULL,
  `comment` TEXT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_patient_id_created_at_index` (`patient_id`, `created_at`),
  CONSTRAINT `reviews_patient_id_fk` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `screenings`;
CREATE TABLE `screenings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `is_emergency` TINYINT(1) NOT NULL DEFAULT 0,
  `answers` TEXT NOT NULL,
  `recommendation` VARCHAR(255) NULL DEFAULT NULL,
  `ip_address` VARCHAR(255) NULL DEFAULT NULL,
  `session_id` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'menunggu',
  `replied_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `replied_at` DATETIME NULL DEFAULT NULL,
  `completed_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `screenings_status_index` (`status`),
  KEY `screenings_is_emergency_index` (`is_emergency`),
  KEY `screenings_created_at_is_emergency_index` (`created_at`, `is_emergency`),
  CONSTRAINT `screenings_replied_by_fk` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  CONSTRAINT `screenings_patient_id_fk` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `screenings` (`id`, `patient_id`, `is_emergency`, `answers`, `recommendation`, `ip_address`, `session_id`, `created_at`, `updated_at`, `status`, `replied_by`, `replied_at`, `completed_at`) VALUES (1, 4, 0, '{\"patient_type\":\"self\",\"patient_name\":\"Pasien Demo\",\"patient_nik\":\"3578010101900001\",\"patient_gender\":null,\"patient_age\":36,\"patient_bpjs\":null,\"patient_phone\":null,\"complaint\":\"demam\",\"duration\":\"Hari ini\"}', 'Keluhan: demam (Durasi: Hari ini)', '127.0.0.1', 'MnCVI8w3FDCvzfNlk2z2faMlLgKS1aExyKme7DJW', '2026-12-27 20:52:10', '2026-12-27 20:53:18', 'sedang_dibalas', 3, '2026-12-27 20:53:18', NULL);

DROP TABLE IF EXISTS `consultations`;
CREATE TABLE `consultations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_id` BIGINT UNSIGNED NOT NULL,
  `complaint` TEXT NOT NULL,
  `duration` VARCHAR(255) NULL DEFAULT NULL,
  `whatsapp_url` TEXT NULL,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'ongoing',
  `replied_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `replied_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `consultations_replied_at_index` (`replied_at`),
  KEY `consultations_status_index` (`status`),
  KEY `consultations_patient_id_created_at_index` (`patient_id`, `created_at`),
  CONSTRAINT `consultations_replied_by_fk` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
  CONSTRAINT `consultations_patient_id_fk` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
