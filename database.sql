-- ============================================================================
-- ShopEase Online Store — MySQL / MariaDB Schema & Seed Data
-- Praktikum Pemrograman Berbasis Kerangka Kerja (PBKK) — CodeIgniter 4
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_shopease`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_shopease`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- Tabel: categories
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `icon` VARCHAR(80) NOT NULL DEFAULT 'fa-tag',
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: products
-- ----------------------------------------------------------------------------
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `price` INT UNSIGNED NOT NULL,
  `original_price` INT UNSIGNED DEFAULT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `rating` DECIMAL(3,1) NOT NULL DEFAULT 4.8,
  `badge` VARCHAR(50) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `short_desc` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_products_slug` (`slug`),
  KEY `idx_products_category_id` (`category_id`),
  KEY `idx_products_is_featured` (`is_featured`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`)
    REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: contact_messages
-- ----------------------------------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Seed Data: categories (4 kategori)
-- ----------------------------------------------------------------------------
INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik & Gadget', 'elektronik-gadget', 'fa-laptop', 'Perangkat audio, wearable pintar, dan gadget produktivitas bergaransi resmi.', NOW(), NOW()),
(2, 'Fashion Modern', 'fashion-modern', 'fa-shirt', 'Koleksi busana dan alas kaki urban minimalis yang nyaman dipakai sehari-hari.', NOW(), NOW()),
(3, 'Perlengkapan Rumah', 'perlengkapan-rumah', 'fa-couch', 'Dekorasi estetik dan peralatan rumah tangga fungsional bergaya modern.', NOW(), NOW()),
(4, 'Olahraga & Gaya Hidup', 'olahraga-gaya-hidup', 'fa-dumbbell', 'Perlengkapan kebugaran, yoga, dan gaya hidup aktif ramah lingkungan.', NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Seed Data: products (8 produk, 6 produk unggulan)
-- ----------------------------------------------------------------------------
INSERT INTO `products` (
  `category_id`, `name`, `slug`, `price`, `original_price`, `stock`, `rating`,
  `badge`, `image`, `short_desc`, `description`, `is_featured`, `created_at`, `updated_at`
) VALUES
(
  1,
  'ShopEase Audio Pro ANC Headphones',
  'shopease-audio-pro-anc',
  1299000,
  1699000,
  24,
  4.9,
  'Best Seller',
  'assets/images/products/audio-pro-anc.svg',
  'Headphone wireless Active Noise Cancelling dengan baterai 40 jam dan audio Hi-Res.',
  'Nikmati kejernihan suara tingkat studio dengan ShopEase Audio Pro ANC. Dilengkapi teknologi Active Noise Cancelling adaptif hingga 42dB, bantalan telinga memory foam yang super nyaman, konektivitas Bluetooth 5.3 multipoint, serta pengisian cepat USB-C untuk menemani kerja maupun perjalanan jauh.',
  1,
  NOW(),
  NOW()
),
(
  1,
  'SmartWatch Pulse Fit Series 5',
  'smartwatch-pulse-fit-s5',
  849000,
  1099000,
  18,
  4.8,
  'Promo',
  'assets/images/products/smartwatch-pulse.svg',
  'Jam tangan pintar layar AMOLED 1.43 inci, pemantau detak jantung 24/7, dan tahan air 5ATM.',
  'SmartWatch Pulse Fit Series 5 membantu memantau kesehatan dan aktivitas harian Anda secara akurat. Hadir dengan layar AMOLED tajam, sensor SpO2 & detak jantung real-time, 100+ mode olahraga, notifikasi pintar, dan daya tahan baterai hingga 12 hari dalam sekali pengisian.',
  1,
  NOW(),
  NOW()
),
(
  2,
  'Jaket Bomber Urban Minimalist',
  'jaket-bomber-urban-minimalist',
  389000,
  499000,
  35,
  4.8,
  'Trending',
  'assets/images/products/jaket-bomber.svg',
  'Jaket bomber water-repellent dengan potongan modern dan lapisan dalam breathable.',
  'Dirancang untuk gaya kasual sekaligus profesional, Jaket Bomber Urban Minimalist menggunakan bahan taslan premium tahan percikan air dengan ritsleting metal halus dan saku tersembunyi di bagian dalam. Cocok untuk aktivitas kampus, kantor, maupun berkendara malam.',
  1,
  NOW(),
  NOW()
),
(
  2,
  'Sneakers AeroFlex Knit Runner',
  'sneakers-aeroflex-knit',
  649000,
  799000,
  29,
  4.9,
  'New Arrival',
  'assets/images/products/sneakers-aeroflex.svg',
  'Sepatu lari & kasual super ringan dengan upper rajut sirkulasi udara optimal.',
  'Sneakers AeroFlex Knit Runner memadukan bantalan midsole responsif berbahan EVA ganda dengan outsole anti-slip yang fleksibel. Bagian atas rajut elastis mengikuti bentuk kaki sehingga tetap sejuk dan bebas lelah sepanjang hari.',
  1,
  NOW(),
  NOW()
),
(
  3,
  'Lampu Meja LED Nordic Touch',
  'lampu-meja-led-nordic',
  245000,
  320000,
  42,
  4.7,
  'Favorit',
  'assets/images/products/lampu-nordic.svg',
  'Lampu belajar & kerja minimalis dengan 3 mode suhu warna dan dimmer sentuh.',
  'Ciptakan suasana ruang kerja yang fokus dan nyaman dengan Lampu Meja LED Nordic Touch. Teknologi flicker-free ramah mata, kontrol sentuh responsif untuk memilih cahaya Warm, Natural, atau Daylight, serta lengan fleksibel berlapis aluminium matte.',
  1,
  NOW(),
  NOW()
),
(
  3,
  'Coffee Maker Pour-Over Glass Set',
  'coffee-maker-pourover-set',
  315000,
  NULL,
  16,
  4.8,
  'Pilihan Editor',
  'assets/images/products/coffee-pourover.svg',
  'Set seduh kopi manual kaca borosilikat 600ml lengkap dengan dripper V60 dan filter.',
  'Hadirkan pengalaman kedai kopi di rumah bersama Coffee Maker Pour-Over Glass Set. Terbuat dari kaca borosilikat tahan panas tinggi hingga 150°C dengan pegangan ergonomis dan takaran presisi untuk ekstraksi aroma kopi specialty terbaik.',
  0,
  NOW(),
  NOW()
),
(
  4,
  'Matras Yoga EcoGrip Anti-Slip 8mm',
  'matras-yoga-ecogrip-8mm',
  279000,
  350000,
  31,
  4.9,
  'Diskon',
  'assets/images/products/matras-yoga.svg',
  'Matras olahraga bahan TPE ramah lingkungan, empuk 8mm, dan permukaan anti-selip ganda.',
  'Matras Yoga EcoGrip Anti-Slip 8mm memberikan perlindungan sendi maksimal saat yoga, pilates, maupun workout di rumah. Material TPE bebas racun, mudah dibersihkan, ringan dibawa, dan sudah termasuk tali pengikat praktis.',
  1,
  NOW(),
  NOW()
),
(
  4,
  'Botol Minum Insulated Steel 750ml',
  'botol-insulated-steel-750ml',
  169000,
  210000,
  54,
  4.7,
  'Eco Friendly',
  'assets/images/products/botol-steel.svg',
  'Tumbler stainless steel vacuum insulated menjaga minuman dingin 24 jam dan panas 12 jam.',
  'Tetap terhidrasi kapan saja dengan Botol Minum Insulated Steel 750ml. Dinding ganda berbahan stainless steel food-grade 304 bebas BPA dengan tutup anti-bocor dan lapisan powder-coating tahan gores untuk aktivitas olahraga maupun kerja.',
  0,
  NOW(),
  NOW()
);
