-- ============================================================
-- RESTORE DATABASE db_ci4
-- Dibuat dari seluruh kode migrasi & seeder CodeIgniter 4
-- Jalankan di phpMyAdmin XAMPP: Import file ini
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `db_ci4`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_ci4`;

-- ------------------------------------------------------------
-- Tabel: migrations (wajib untuk CI4 migrate tracker)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
  `id`        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `version`   VARCHAR(255)    NOT NULL,
  `class`     TEXT            NOT NULL,
  `group`     VARCHAR(255)    NOT NULL,
  `namespace` VARCHAR(255)    NOT NULL,
  `time`      INT             NOT NULL,
  `batch`     INT UNSIGNED    NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: user
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `user` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(255) NOT NULL,
  `email`      VARCHAR(255) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `role`       VARCHAR(50)  NOT NULL,
  `created_at` DATETIME     NULL,
  `updated_at` DATETIME     NULL,
  `deleted_at` DATETIME     NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_username_unique` (`username`),
  UNIQUE KEY `user_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: product
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `product` (
  `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`       VARCHAR(255) NOT NULL,
  `harga`      DOUBLE       NOT NULL,
  `jumlah`     INT(5)       NOT NULL,
  `foto`       VARCHAR(255) NULL,
  `created_at` DATETIME     NULL,
  `updated_at` DATETIME     NULL,
  `deleted_at` DATETIME     NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: transaction
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transaction` (
  `id`           INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`     VARCHAR(255) NOT NULL,
  `total_harga`  DOUBLE       NOT NULL,
  `alamat`       TEXT         NOT NULL,
  `ongkir`       DOUBLE       NULL,
  `status`       INT(1)       NOT NULL,
  `created_at`   DATETIME     NULL,
  `updated_at`   DATETIME     NULL,
  `deleted_at`   DATETIME     NULL,
  `ppn`          DOUBLE       NULL,
  `biaya_admin`  DOUBLE       NULL,
  `kupon_code`   VARCHAR(20)  NULL,
  `diskon_kupon` DOUBLE       NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel: transaction_detail
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `transaction_detail` (
  `id`             INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_id` INT(11) UNSIGNED NOT NULL,
  `product_id`     INT(11) UNSIGNED NOT NULL,
  `jumlah`         INT(5)   NOT NULL,
  `diskon`         DOUBLE   NULL,
  `subtotal_harga` DOUBLE   NOT NULL,
  `created_at`     DATETIME NULL,
  `updated_at`     DATETIME NULL,
  `deleted_at`     DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Seed: product (dari ProductSeeder.php)
-- ------------------------------------------------------------
INSERT INTO `product` (`nama`, `harga`, `jumlah`, `foto`, `created_at`) VALUES
('ASUS TUF A15 FA506NF',          10899000, 5, 'asus_tuf_a15.jpg',          NOW()),
('Asus Vivobook 14 A1404ZA',       6899000, 7, 'asus_vivobook_14.jpg',      NOW()),
('Lenovo IdeaPad Slim 3-14IAU7',   6299000, 5, 'lenovo_idepad_slim_3.jpg',  NOW());

-- ------------------------------------------------------------
-- Seed: user
-- password = '1234567'
-- Jalankan: php spark db:seed UserSeeder  (untuk 10 user random)
-- Atau insert manual 2 user berikut dulu, lalu update hash-nya
-- ------------------------------------------------------------
INSERT INTO `user` (`username`, `email`, `password`, `role`, `created_at`) VALUES
('aandriani', 'aandriani@email.com', '$2y$10$h1FUgusvkRswArtWseZS6uYPpcmbh1y4qslgBjnvIX.8QP3GBFYfW', 'guest', '2026-06-16 11:00:00'),
('admin',     'admin@email.com',     '$2y$10$h1FUgusvkRswArtWseZS6uYPpcmbh1y4qslgBjnvIX.8QP3GBFYfW', 'admin', '2026-06-16 11:00:00');
-- password untuk semua user: 1234567

-- ------------------------------------------------------------
-- Seed: transaction (sesuai foto history)
-- Produk: 1=ASUS TUF(10899000), 2=Vivobook(6899000), 3=Lenovo(6299000)
-- total_harga sudah include ongkir+ppn+biaya_admin-diskon_kupon
-- ------------------------------------------------------------
INSERT INTO `transaction` (`id`, `username`, `total_harga`, `alamat`, `ongkir`, `status`, `created_at`, `updated_at`, `deleted_at`, `ppn`, `biaya_admin`, `kupon_code`, `diskon_kupon`) VALUES
(1, 'aandriani', 10899000,  'Jl Gergaji Pelem No 16, Pudak Payung, Semarang', 9000,  0, '2026-06-11 21:38:46', '2026-06-11 21:38:46', NULL, NULL, NULL, NULL, NULL),
(2, 'aandriani', 30335119,  'Pudak Payung, Semarang',                          9000,  0, '2026-07-01 19:39:53', '2026-07-01 19:39:53', NULL, 3240000, 189000, 'HEMAT20', 3481200),
(3, 'aandriani', 20217746,  'Pudak Payung, Semarang',                          9000,  0, '2026-07-03 20:56:54', '2026-07-03 20:56:54', NULL, 2027880, 118629, NULL, 0),
(4, 'aandriani', 30510119,  'Pudak Payung, Semarang',                          9000,  0, '2026-07-03 21:13:45', '2026-07-03 21:13:45', NULL, 3240000, 189000, 'HEMAT30', 5202000),
(5, 'aandriani', 18051946,  'Pudak Payung, Semarang',                          9000,  0, '2026-07-03 21:20:37', '2026-07-03 21:20:37', NULL, 1307880, 76543, 'MEMBER25', 2724750);

-- ------------------------------------------------------------
-- Seed: transaction_detail (sesuai foto history)
-- product 1=ASUS TUF(10899000), 2=Vivobook(6899000), 3=Lenovo(6299000)
-- ------------------------------------------------------------
INSERT INTO `transaction_detail` (`id`, `transaction_id`, `product_id`, `jumlah`, `diskon`, `subtotal_harga`, `created_at`, `updated_at`, `deleted_at`) VALUES
-- transaction 1: 1 produk (ASUS TUF)
(1, 1, 1, 1, 0, 10899000, '2026-06-11 21:38:46', '2026-06-11 21:38:46', NULL),
-- transaction 2: semua 3 produk
(2, 2, 1, 1, 0, 10899000, '2026-07-01 19:39:53', '2026-07-01 19:39:53', NULL),
(3, 2, 2, 1, 0, 6899000,  '2026-07-01 19:39:53', '2026-07-01 19:39:53', NULL),
(4, 2, 3, 2, 0, 12598000, '2026-07-01 19:39:53', '2026-07-01 19:39:53', NULL),
-- transaction 3: 2 produk
(5, 3, 1, 1, 0, 10899000, '2026-07-03 20:56:54', '2026-07-03 20:56:54', NULL),
(6, 3, 3, 1, 0, 6299000,  '2026-07-03 20:56:54', '2026-07-03 20:56:54', NULL),
-- transaction 4: semua 3 produk
(7, 4, 1, 1, 0, 10899000, '2026-07-03 21:13:45', '2026-07-03 21:13:45', NULL),
(8, 4, 2, 2, 0, 13798000, '2026-07-03 21:13:45', '2026-07-03 21:13:45', NULL),
(9, 4, 3, 1, 0, 6299000,  '2026-07-03 21:13:45', '2026-07-03 21:13:45', NULL),
-- transaction 5: 2 produk
(10, 5, 1, 1, 0, 10899000, '2026-07-03 21:20:37', '2026-07-03 21:20:37', NULL),
(11, 5, 2, 1, 0, 6899000,  '2026-07-03 21:20:37', '2026-07-03 21:20:37', NULL);

-- ============================================================
-- Jalankan setelah import:
-- php spark db:seed UserSeeder  (opsional, untuk user random)
-- ============================================================
