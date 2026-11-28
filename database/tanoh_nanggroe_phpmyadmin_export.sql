-- Full MySQL export of the database currently used by the Tanoh Nanggroe website.
-- Create and select an EMPTY MySQL database named tanoh_nanggroe in phpMyAdmin before importing.
-- Account passwords are exported only as Laravel hashes; uploaded image/proof files are not included.
-- Copy storage files separately and point the hosted .env at this database after import.
SET NAMES utf8mb4;
CREATE TABLE `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `users` (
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
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `shops` (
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
CREATE TABLE `products` (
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
CREATE TABLE `addresses` (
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
CREATE TABLE `payment_methods` (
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
CREATE TABLE `orders` (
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
CREATE TABLE `order_items` (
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
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `failed_jobs` (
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
CREATE TABLE `personal_access_tokens` (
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
SET FOREIGN_KEY_CHECKS=0;
ALTER TABLE `migrations` AUTO_INCREMENT=19;
ALTER TABLE `users` AUTO_INCREMENT=6;
ALTER TABLE `categories` AUTO_INCREMENT=5;
ALTER TABLE `shops` AUTO_INCREMENT=4;
ALTER TABLE `products` AUTO_INCREMENT=17;
ALTER TABLE `addresses` AUTO_INCREMENT=3;
ALTER TABLE `payment_methods` AUTO_INCREMENT=5;
ALTER TABLE `orders` AUTO_INCREMENT=6;
ALTER TABLE `order_items` AUTO_INCREMENT=6;
START TRANSACTION;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_01_01_000001_add_profile_fields_to_users_table', 1),
(6, '2026_01_01_000002_create_categories_table', 1),
(7, '2026_01_01_000003_create_products_table', 1),
(8, '2026_01_01_000004_create_addresses_table', 1),
(9, '2026_01_01_000005_create_payment_methods_table', 1),
(10, '2026_01_01_000006_create_orders_table', 1),
(11, '2026_11_23_000001_add_marketplace_fields_to_users_and_products', 2),
(12, '2026_11_23_000002_create_shops_table', 2),
(13, '2026_11_23_000003_add_guest_checkout_fields_to_orders', 2),
(14, '2026_11_25_000001_add_district_to_shops_table', 3),
(15, '2026_11_25_000002_add_manual_payment_fields_to_orders_table', 3),
(16, '2026_11_25_000003_allow_guest_checkout_orders', 3),
(17, '2026_11_25_000004_add_origin_district_to_products_table', 4),
(18, '2026_11_28_000001_localize_product_category_names', 5);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `avatar`, `role`, `is_active`) VALUES
(1, 'James', 'james.avora@email.com', NULL, 'password', NULL, '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, NULL, 'buyer', 1),
(2, 'TOKO KIA', 'daskiagotik2@gmail.com', NULL, '$2y$12$PqFJ2alrwmHbCVyH5IwTR.8TEiSuYH.JAgwptkFKP3Xg7iP6gv/DW', NULL, '2026-11-23 08:12:47', '2026-11-23 08:12:47', '083142536777', NULL, 'seller', 1),
(3, 'Administrator Tanoh Nanggroe', 'admin@tanohnanggroe.id', NULL, '$2y$12$3cG.pKSkWc83UYRCzpaSoOZBy.odfDPpFcJ9fkF/ILySBP6qG4YXq', NULL, '2026-11-23 08:18:42', '2026-11-28 08:56:19', NULL, NULL, 'admin', 1),
(4, 'wilda rahma', 'wildarahma52@gmail.com', NULL, '$2y$12$pXdWBzWKiA8y1YkeU5jy7e6jDAiHt/z9A2DyLsT/lLPQmccbUUNv.', NULL, '2026-11-25 09:41:09', '2026-11-25 09:41:09', '08523333309', NULL, 'seller', 1),
(5, 'Wilda Rahma', 'MAMEH@gmail.com', NULL, '$2y$12$ld6Axonf1FdDKLKZl7h00uqaWMtAijzK2RX.xIhvTk0tgDc7yJXGK', NULL, '2026-11-27 08:10:48', '2026-11-27 08:10:48', '085297073209', NULL, 'seller', 1);
INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Fruits', 'fruits', 'apple', '2026-11-22 09:47:01', '2026-11-22 09:47:01'),
(2, 'Veggie', 'veggie', 'leaf', '2026-11-22 09:47:01', '2026-11-22 09:47:01'),
(3, 'Organic', 'organic', 'sprout', '2026-11-22 09:47:01', '2026-11-22 09:47:01'),
(4, 'Other', 'other', 'grid', '2026-11-22 09:47:01', '2026-11-22 09:47:01');
INSERT INTO `shops` (`id`, `seller_id`, `name`, `slug`, `description`, `address`, `phone`, `logo`, `verification_status`, `verified_at`, `created_at`, `updated_at`, `district`) VALUES
(1, 2, 'Segar Berkah', 'segar-berkah-8o45a', NULL, NULL, '083142536777', NULL, 'approved', '2026-11-23 08:23:38', '2026-11-23 08:12:47', '2026-11-25 09:06:23', 'Aceh Tengah'),
(2, 4, 'TanohFresh', 'tanohfresh-gqpwl', NULL, NULL, '08523333309', NULL, 'approved', '2026-11-25 10:36:39', '2026-11-25 09:41:09', '2026-11-25 10:36:39', 'Aceh Besar'),
(3, 5, 'Toko_MAMEH', 'toko-mameh-bpxyf', NULL, NULL, '085297073209', NULL, 'pending', NULL, '2026-11-27 08:10:48', '2026-11-27 08:10:48', 'Pidie');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `image`, `description`, `price`, `unit`, `discount_percent`, `delivery_time`, `weight`, `is_organic`, `rating`, `created_at`, `updated_at`, `seller_id`, `stock`, `is_active`, `origin_district`) VALUES
(1, 1, 'Nevel Orange', 'nevel-orange', 'products/nevel-orange.png', 'Experience the pinnacle of nutrition with our farm-fresh produce, harvested at peak ripeness and delivered to your door.', 5.63, 'kg', 20, '20-30 min', '1 kg', 1, 4.5, '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, 100, 1, NULL),
(2, 2, 'Organic Broccoli', 'organic-broccoli', 'products/organic-broccoli.png', 'Experience the pinnacle of nutrition with our farm-fresh produce, harvested at peak ripeness and delivered to your door.', 3.5, 'kg', 20, '20-30 min', '1 kg', 1, 4.5, '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, 100, 1, NULL),
(3, 1, 'Fresh Avocado', 'fresh-avocado', 'products/fresh-avocado.png', 'Experience the pinnacle of nutrition with our farm-fresh produce, harvested at peak ripeness and delivered to your door.', 54, 'box', 15, '20-30 min', '1 kg', 0, 4.5, '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, 100, 1, NULL),
(4, 4, 'Weekly Dairy', 'weekly-dairy', 'products/weekly-dairy.png', 'Experience the pinnacle of nutrition with our farm-fresh produce, harvested at peak ripeness and delivered to your door.', 31.56, 'pack', 10, '20-30 min', '1 kg', 0, 4.5, '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, 100, 1, NULL),
(5, 4, 'Smoothie Kit', 'smoothie-kit', 'products/smoothie-kit.png', 'Experience the pinnacle of nutrition with our farm-fresh produce, harvested at peak ripeness and delivered to your door.', 19.9, 'kit', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, 100, 1, NULL),
(9, 1, 'Alpukat', 'alpukat', 'products/tRIwZ3XXudUez7ONa39QBxWfzO0M8593fUUZw2F4.jpg', '"Alpukat segar dari dataran tinggi Bener Meriah, tumbuh di udara pegunungan yang sejuk dengan tekstur lembut dan cita rasa alami."', 35, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 09:00:40', '2026-11-25 09:00:40', 2, 30, 1, 'Aceh Tengah'),
(10, 1, 'Rambutan', 'rambutan', 'products/V5vxQiNxKMZ3cL6LMivKAHlTnUCZI9Ib9hkqDxAk.jpg', '"Rambutan khas Pidie dengan rasa manis menyegarkan dan tekstur daging buah yang lembut, hasil kekayaan alam daerah."', 20, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 09:03:58', '2026-11-25 09:03:58', 2, 10, 1, 'Aceh Tengah'),
(11, 1, 'Jeruk', 'jeruk', 'products/KzvAcHAJNsy0jsXkyjL3gndVsN0plfkQiLgyv0B0.jpg', '"Jeruk siam segar dari Aceh Tengah dengan rasa manis menyegarkan, kandungan air melimpah, dan cita rasa khas dataran tinggi Gayo."', 20, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 09:06:23', '2026-11-25 14:20:15', 2, 29, 1, 'Aceh Tengah'),
(12, 1, 'Durian', 'durian', 'products/3khg1YQjxGycZtYcmRlYgJeJYrWCISNDROmHpbiq.jpg', '"Durian asli Tangse, Pidie, dengan aroma khas, daging buah lembut, dan cita rasa manis legit dari hasil kebun lokal."', 20, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 09:22:52', '2026-11-25 09:25:45', 2, 18, 1, 'Pidie'),
(13, 1, 'Mangga', 'mangga', 'products/GFkuIhvtMlgtrIXNvzL9sLc2duR3ePvIiBUyucDM.jpg', '"Mangga lokal Aceh Besar dengan rasa manis menyegarkan, daging buah lembut, dan aroma harum khas buah tropis."', 20, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 09:47:31', '2026-11-25 09:47:31', 4, 20, 1, 'Aceh Besar'),
(14, 1, 'Manggis', 'manggis', 'products/c5OPAfoQ198oslgrpVLPsqtbmL2tpvn57yo5oHHO.jpg', '"Manggis lokal Aceh Tenggara dengan daging buah putih yang lembut, rasa manis sedikit asam, dan kesegaran alami khas buah tropis."', 35, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 10:26:56', '2026-11-25 10:26:56', 4, 20, 1, 'Aceh Tenggara'),
(15, 1, 'Melon', 'melon', 'products/yMvlc6KsfosgiNfSKHvD6u0bYs4MLiJnD6OKqw51.jpg', '"Melon lokal Aceh Utara dengan rasa manis alami, tekstur renyah dan lembut, serta kandungan air yang menyegarkan."', 20, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 14:06:38', '2026-11-25 14:06:38', 4, 20, 1, 'Aceh Utara'),
(16, 1, 'Kesemek', 'kesemek', 'products/Y0CpJTmNYhMP3TC9KoBTTv3zCWWHafnjZsBNUpgl.jpg', '"Kesemek Bener Meriah dengan warna jingga khas, rasa manis alami, dan tekstur lembut yang menjadi bagian dari kekayaan buah lokal Aceh."', 20, 'kg', 0, '20-30 min', '1 kg', 0, 4.5, '2026-11-25 15:00:39', '2026-11-27 08:13:15', 2, 19, 1, 'Bener Meriah');
INSERT INTO `addresses` (`id`, `user_id`, `label`, `street`, `city`, `postal_code`, `country`, `latitude`, `longitude`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 1, 'Home', '1045 5th Ave', 'New York, NY 10028', NULL, 'United States', NULL, NULL, 1, '2026-11-22 09:47:01', '2026-11-22 09:47:01'),
(2, 1, 'Office', '212 W 42nd St', 'New York, NY 10036', NULL, 'United States', NULL, NULL, 0, '2026-11-22 09:47:01', '2026-11-22 09:47:01');
INSERT INTO `payment_methods` (`id`, `user_id`, `type`, `brand`, `holder_name`, `last4`, `expiry`, `gateway_token`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 1, 'card', 'visa', 'ALEX JAMES', '1234', '12/27', NULL, 1, '2026-11-22 09:47:01', '2026-11-22 09:47:01'),
(2, 1, 'card', 'mastercard', 'JAMES ALEXANDER', '8892', '08/28', NULL, 0, '2026-11-22 09:47:01', '2026-11-22 09:47:01'),
(3, 1, 'apple_pay', NULL, NULL, NULL, NULL, NULL, 0, '2026-11-22 09:47:01', '2026-11-22 09:47:01'),
(4, 1, 'google_pay', NULL, NULL, NULL, NULL, NULL, 0, '2026-11-22 09:47:01', '2026-11-22 09:47:01');
INSERT INTO `orders` (`id`, `user_id`, `address_id`, `code`, `title`, `status`, `total`, `payment_method`, `ordered_at`, `created_at`, `updated_at`, `seller_id`, `guest_name`, `guest_phone`, `guest_email`, `guest_address`, `province`, `city`, `district`, `village`, `postal_code`, `shipping_method`, `shipping_cost`, `discount`, `note`, `payment_status`, `payment_proof`, `payment_verified_at`) VALUES
(1, 1, 1, 'AM-SEED1', 'Fresh Avocado', 'delivered', 45.9, 'card', '2023-10-09 00:00:00', '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL),
(2, 1, 1, 'AM-SEED2', 'Weekly Dairy', 'processing', 28.4, 'card', '2023-10-09 00:00:00', '2026-11-22 09:47:01', '2026-11-22 09:47:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL),
(3, NULL, NULL, 'TN-PBI7NEMP', 'Durian', 'Pembayaran Dikonfirmasi', 15040, 'Transfer Bank', '2026-11-25 09:25:45', '2026-11-25 09:25:45', '2026-11-25 10:36:14', 2, 'KIA', '083142536777', 'daskiagotik2@gmail.com', 'NANGRO DARUSSALAM', 'ACEH', 'Pidie / Aceh', 'SP3', 'GONG', '0987', 'Reguler', 15000, 0, 'POKOK YANG SEGAR', 'Lunas', 'payment-proofs/8W10TfNPiTfI4Iy8K53xxS45BFxrF0Shry8UpbVi.jpg', '2026-11-25 10:36:14'),
(4, NULL, NULL, 'TN-CSBFXGKA', 'Jeruk', 'Pembayaran Dikonfirmasi', 15020, 'Transfer Bank', '2026-11-25 14:20:15', '2026-11-25 14:20:15', '2026-11-25 14:22:32', 2, 'kiara', '+62 822-3824-0627', 'daskiagotik2@gmail.com', 'gong ,dusun bentayan', 'ACEH', 'Pidie', 'SP3', 'GONG', '0872662', 'Reguler', 15000, 0, 'harus yang segar', 'Lunas', 'payment-proofs/x0dAS0V22HbBhGEvGqcsxhBzmpEibUKyLasdeV4u.jpg', '2026-11-25 14:22:32'),
(5, NULL, NULL, 'TN-2ZIRMKON', 'Kesemek', 'Menunggu Pembayaran', 20, 'Bayar di Tempat', '2026-11-27 08:13:14', '2026-11-27 08:13:14', '2026-11-27 08:13:14', 2, 'Wilda Rahma', '085297073209', 'wildarahma52@gmail.com', 'kampung jempa', 'aceh', 'pidie', 'sakti', 'jeumpa', '2510', 'Ambil di Toko', 0, 0, '-', 'Bayar saat pesanan diterima', NULL, NULL);
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(3, 3, 12, 2, 20, '2026-11-25 09:25:45', '2026-11-25 09:25:45'),
(4, 4, 11, 1, 20, '2026-11-25 14:20:15', '2026-11-25 14:20:15'),
(5, 5, 16, 1, 20, '2026-11-27 08:13:15', '2026-11-27 08:13:15');
UPDATE `categories` SET `name` = CASE `slug` WHEN 'fruits' THEN 'Buah Segar' WHEN 'veggie' THEN 'Sayuran Segar' WHEN 'organic' THEN 'Organik' WHEN 'other' THEN 'Olahan Lokal' ELSE `name` END WHERE `slug` IN ('fruits','veggie','organic','other');
UPDATE `orders` SET `status` = CASE `status` WHEN 'processing' THEN 'Pesanan Diproses' WHEN 'on_the_way' THEN 'Pesanan Dikirim' WHEN 'delivered' THEN 'Pesanan Selesai' ELSE `status` END WHERE `status` IN ('processing','on_the_way','delivered');
COMMIT;
SET FOREIGN_KEY_CHECKS=1;
