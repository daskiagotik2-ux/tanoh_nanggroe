-- Tanoh Nanggroe database schema
-- Select or create the target database in phpMyAdmin before importing this file.
-- This file creates tables, records completed Laravel migrations, and inserts starter data.
-- For an existing empty schema, import database/tanoh_nanggroe_data.sql instead.
CREATE DATABASE IF NOT EXISTS `db_af9ae6c0`;
USE `db_af9ae6c0`;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(255) NULL,
  `avatar` VARCHAR(255) NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'buyer',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` TEXT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shops` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `seller_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `address` VARCHAR(255) NULL,
  `district` VARCHAR(255) NULL,
  `phone` VARCHAR(255) NULL,
  `logo` VARCHAR(255) NULL,
  `verification_status` VARCHAR(255) NOT NULL DEFAULT 'pending',
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shops_seller_id_unique` (`seller_id`),
  UNIQUE KEY `shops_slug_unique` (`slug`),
  CONSTRAINT `shops_seller_id_foreign`
    FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `seller_id` BIGINT UNSIGNED NULL,
  `origin_district` VARCHAR(255) NULL,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `image` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 100,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `unit` VARCHAR(255) NOT NULL DEFAULT 'kg',
  `discount_percent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `delivery_time` VARCHAR(255) NOT NULL DEFAULT '20-30 min',
  `weight` VARCHAR(255) NOT NULL DEFAULT '1 kg',
  `is_organic` TINYINT(1) NOT NULL DEFAULT 0,
  `rating` DECIMAL(2,1) NOT NULL DEFAULT 4.5,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_idx` (`category_id`),
  KEY `products_seller_id_idx` (`seller_id`),
  CONSTRAINT `products_category_id_foreign`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_seller_id_foreign`
    FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `street` VARCHAR(255) NOT NULL,
  `city` VARCHAR(255) NOT NULL,
  `postal_code` VARCHAR(20) NULL,
  `country` VARCHAR(255) NOT NULL DEFAULT 'Indonesia',
  `latitude` DECIMAL(10,7) NULL,
  `longitude` DECIMAL(10,7) NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_idx` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `type` VARCHAR(255) NOT NULL,
  `brand` VARCHAR(255) NULL,
  `holder_name` VARCHAR(255) NULL,
  `last4` VARCHAR(4) NULL,
  `expiry` VARCHAR(5) NULL,
  `gateway_token` VARCHAR(255) NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_methods_user_id_idx` (`user_id`),
  CONSTRAINT `payment_methods_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL,
  `seller_id` BIGINT UNSIGNED NULL,
  `address_id` BIGINT UNSIGNED NULL,
  `code` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `guest_name` VARCHAR(255) NULL,
  `guest_phone` VARCHAR(255) NULL,
  `guest_email` VARCHAR(255) NULL,
  `guest_address` TEXT NULL,
  `province` VARCHAR(255) NULL,
  `city` VARCHAR(255) NULL,
  `district` VARCHAR(255) NULL,
  `village` VARCHAR(255) NULL,
  `postal_code` VARCHAR(255) NULL,
  `shipping_method` VARCHAR(255) NULL,
  `shipping_cost` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `discount` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `note` TEXT NULL,
  `status` VARCHAR(255) NOT NULL DEFAULT 'processing',
  `total` DECIMAL(10,2) NOT NULL,
  `payment_method` VARCHAR(255) NULL,
  `payment_status` VARCHAR(255) NULL,
  `payment_proof` VARCHAR(255) NULL,
  `payment_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `ordered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_code_unique` (`code`),
  KEY `orders_user_id_idx` (`user_id`),
  KEY `orders_seller_id_idx` (`seller_id`),
  KEY `orders_address_id_idx` (`address_id`),
  CONSTRAINT `orders_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_seller_id_foreign`
    FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_address_id_foreign`
    FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` BIGINT UNSIGNED NOT NULL,
  `product_id` BIGINT UNSIGNED NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_idx` (`order_id`),
  KEY `order_items_product_id_idx` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('2014_10_12_000000_create_users_table', 1),
('2014_10_12_100000_create_password_reset_tokens_table', 1),
('2019_08_19_000000_create_failed_jobs_table', 1),
('2019_12_14_000001_create_personal_access_tokens_table', 1),
('2026_01_01_000001_add_profile_fields_to_users_table', 1),
('2026_01_01_000002_create_categories_table', 1),
('2026_01_01_000003_create_products_table', 1),
('2026_01_01_000004_create_addresses_table', 1),
('2026_01_01_000005_create_payment_methods_table', 1),
('2026_01_01_000006_create_orders_table', 1),
('2026_11_23_000001_add_marketplace_fields_to_users_and_products', 1),
('2026_11_23_000002_create_shops_table', 1),
('2026_11_23_000003_add_guest_checkout_fields_to_orders', 1),
('2026_11_25_000001_add_district_to_shops_table', 1),
('2026_11_25_000002_add_manual_payment_fields_to_orders_table', 1),
('2026_11_25_000003_allow_guest_checkout_orders', 1),
('2026_11_25_000004_add_origin_district_to_products_table', 1);

INSERT INTO `users`
  (`name`, `email`, `phone`, `role`, `is_active`, `password`, `created_at`, `updated_at`)
VALUES
  (
    'Admin Tanoh Nanggroe',
    'admin@tanohnanggroe.test',
    NULL,
    'admin',
    1,
    '$2y$12$JJrAPA/ZOiZ./II27T.Mgeg7LmqyXP.o9qkMqJ4VqJAIpdv9Zd87G',
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP
  ),
  (
    'Penjual Contoh Pidie',
    'penjual@tanohnanggroe.test',
    '081234567890',
    'seller',
    1,
    '$2y$12$fu7QTBwHbwEpu.cYdeGru.dY4xmcZG7TlOEow80KRioAnCjQJJSJW',
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP
  );

INSERT INTO `categories` (`name`, `slug`, `icon`, `created_at`, `updated_at`)
VALUES
  ('Buah Segar', 'fruits', 'apple', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('Sayuran Segar', 'veggie', 'leaf', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('Organik', 'organic', 'sprout', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
  ('Olahan Lokal', 'other', 'grid', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO `shops`
  (`seller_id`, `name`, `slug`, `description`, `address`, `district`, `phone`, `verification_status`, `verified_at`, `created_at`, `updated_at`)
SELECT
  `id`,
  'Toko Contoh Pidie',
  'toko-contoh-pidie',
  'Data toko contoh untuk memulai katalog Tanoh Nanggroe.',
  'Pidie, Aceh',
  'Pidie',
  '081234567890',
  'approved',
  CURRENT_TIMESTAMP,
  CURRENT_TIMESTAMP,
  CURRENT_TIMESTAMP
FROM `users`
WHERE `email` = 'penjual@tanohnanggroe.test';

INSERT INTO `products`
  (`category_id`, `seller_id`, `origin_district`, `name`, `slug`, `description`, `price`, `stock`, `is_active`, `unit`, `discount_percent`, `delivery_time`, `weight`, `is_organic`, `rating`, `created_at`, `updated_at`)
VALUES
  (
    (SELECT `id` FROM `categories` WHERE `slug` = 'fruits'),
    (SELECT `id` FROM `users` WHERE `email` = 'penjual@tanohnanggroe.test'),
    'Aceh Tengah',
    'Jeruk Keprok Gayo',
    'jeruk-keprok-gayo',
    'Jeruk segar pilihan dari sentra kebun Aceh Tengah.',
    28000.00, 100, 1, 'kg', 5, '1-2 hari', '1 kg', 0, 4.8,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
  ),
  (
    (SELECT `id` FROM `categories` WHERE `slug` = 'fruits'),
    (SELECT `id` FROM `users` WHERE `email` = 'penjual@tanohnanggroe.test'),
    'Pidie',
    'Alpukat Pidie',
    'alpukat-pidie',
    'Alpukat lokal matang pilihan dari petani Pidie.',
    32000.00, 60, 1, 'kg', 0, '1-2 hari', '1 kg', 0, 4.7,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
  ),
  (
    (SELECT `id` FROM `categories` WHERE `slug` = 'veggie'),
    (SELECT `id` FROM `users` WHERE `email` = 'penjual@tanohnanggroe.test'),
    'Pidie',
    'Cabai Merah Pidie',
    'cabai-merah-pidie',
    'Cabai merah segar untuk kebutuhan dapur sehari-hari.',
    38000.00, 40, 1, 'kg', 0, '1-2 hari', '1 kg', 0, 4.6,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
  ),
  (
    (SELECT `id` FROM `categories` WHERE `slug` = 'organic'),
    (SELECT `id` FROM `users` WHERE `email` = 'penjual@tanohnanggroe.test'),
    'Pidie',
    'Sayuran Organik Segar',
    'sayuran-organik-segar',
    'Pilihan sayuran segar untuk menu sehat keluarga.',
    18000.00, 50, 1, 'ikat', 0, '1-2 hari', '1 ikat', 1, 4.8,
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
  );
