-- Alternative starter data for a database with the current Tanoh Nanggroe schema already created.
-- Use this only when users, categories, shops and products are empty.
-- Do not import this after database/tanoh_nanggroe.sql, which already includes starter data.
-- Product photo files are not embedded in SQL and must be copied to persistent storage separately.

SET NAMES utf8mb4;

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
