-- =============================================================================
-- SISTEM INFORMASI MANAJEMEN KOPERASI MERAH PUTIH (SIKMP)
-- Skema Basis Data Relasional 3NF (ANSI SQL / MySQL 8.0+)
-- Database Source of Truth: sikmp
-- Versi: 2.0
-- Terakhir Diperbarui: 20 November 2026
-- =============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------------------------------
-- 1. Tabel users (Autentikasi Terpusat & RBAC 4 Peran)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `passwordHash` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salt` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isActive` TINYINT(1) NOT NULL DEFAULT 1,
  `needsPasswordReset` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAtEpochMs` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. Tabel categories (Kategori Produk Berelasi 3NF)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAtEpochMs` BIGINT DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. Tabel products (Master Inventaris & Barang Dagangan)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `barcode` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` BIGINT UNSIGNED DEFAULT NULL,
  `price` BIGINT NOT NULL,
  `purchasePrice` BIGINT NOT NULL DEFAULT 0,
  `stock` BIGINT NOT NULL,
  `minimumStock` BIGINT NOT NULL DEFAULT 0,
  `expiredDateEpochMs` BIGINT DEFAULT NULL,
  `imagePath` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAtEpochMs` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_name_index` (`name`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. Tabel members (Master Data Anggota Koperasi)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `memberNo` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` VARCHAR(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` TEXT COLLATE utf8mb4_unicode_ci,
  `isActive` TINYINT(1) NOT NULL DEFAULT 1,
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAtEpochMs` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `members_memberno_unique` (`memberNo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. Tabel promos (Kupon & Diskon Promosi Penjualan)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `promos`;
CREATE TABLE `promos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` TEXT COLLATE utf8mb4_unicode_ci,
  `discountPercent` DOUBLE NOT NULL,
  `validUntilEpochMs` BIGINT NOT NULL,
  `type` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'transaksi',
  `product_id` BIGINT UNSIGNED DEFAULT NULL,
  `min_purchase` INT DEFAULT NULL,
  `isActive` TINYINT(1) NOT NULL DEFAULT 1,
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promos_code_unique` (`code`),
  KEY `promos_code_index` (`code`),
  KEY `promos_product_id_foreign` (`product_id`),
  CONSTRAINT `promos_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. Tabel sales (Header Transaksi Penjualan Kasir POS)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `transactionId` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cashierId` INT DEFAULT NULL,
  `subtotal` BIGINT NOT NULL,
  `discount` BIGINT NOT NULL DEFAULT 0,
  `tax` BIGINT NOT NULL DEFAULT 0,
  `total` BIGINT NOT NULL,
  `paymentMethod` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TUNAI',
  `status` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SUCCESS',
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAtEpochMs` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_transactionid_unique` (`transactionId`),
  KEY `sales_createdatepochms_index` (`createdAtEpochMs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 7. Tabel sale_items (Rincian Item Pembelian - Komposisi)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `saleId` BIGINT UNSIGNED NOT NULL,
  `productId` INT DEFAULT NULL,
  `productName` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unitPrice` BIGINT NOT NULL,
  `quantity` INT NOT NULL,
  `lineTotal` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_saleid_foreign` (`saleId`),
  CONSTRAINT `sale_items_saleid_foreign` FOREIGN KEY (`saleId`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 8. Tabel stock_movements (Jejak Mutasi Persediaan / Event Sourcing)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE `stock_movements` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `productId` INT NOT NULL,
  `userId` INT DEFAULT NULL,
  `type` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantityDelta` INT NOT NULL,
  `note` TEXT COLLATE utf8mb4_unicode_ci,
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAtEpochMs` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_productid_index` (`productId`),
  KEY `stock_movements_createdatepochms_index` (`createdAtEpochMs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 9. Tabel settings (Konfigurasi Profil Koperasi & Parameter Global)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `koperasiName` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `koperasiAddress` TEXT COLLATE utf8mb4_unicode_ci,
  `koperasiPhone` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `taxPercent` DOUBLE NOT NULL DEFAULT 0,
  `discountPercent` DOUBLE NOT NULL DEFAULT 0,
  `shuParameter` DOUBLE NOT NULL DEFAULT 0,
  `latitude` DOUBLE DEFAULT NULL,
  `longitude` DOUBLE DEFAULT NULL,
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `updatedAtEpochMs` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 10. Tabel audit_logs (Log Jejak Keamanan & Transaksi Immutable)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `userId` INT DEFAULT NULL,
  `action` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entityId` INT DEFAULT NULL,
  `detail` TEXT COLLATE utf8mb4_unicode_ci,
  `isSynced` TINYINT(1) NOT NULL DEFAULT 0,
  `createdAtEpochMs` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_createdatepochms_index` (`createdAtEpochMs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
