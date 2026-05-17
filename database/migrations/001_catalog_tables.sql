-- Product catalog tables (CodeIgniter 3 CMS)
-- MySQL 5.7+ / MariaDB 10.2+ recommended (utf8mb4)
-- Apply: mysql -u USER -p DATABASE < database/migrations/001_catalog_tables.sql
--
-- To reset (drop then recreate): run `000_drop_catalog_tables.sql` first, then this file.
--
-- If the admin catalog shows "Error 1146 ... tbl_catalog_* doesn't exist", this file has not
-- been executed on the database your app uses (check application/config/database.php).

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `tbl_catalog_brand` (
  `catalog_brand_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `lang_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`catalog_brand_id`),
  UNIQUE KEY `uq_catalog_brand_lang_slug` (`lang_id`,`slug`),
  KEY `idx_catalog_brand_lang` (`lang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_catalog_category` (
  `catalog_category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `lang_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`catalog_category_id`),
  UNIQUE KEY `uq_catalog_category_lang_slug` (`lang_id`,`slug`),
  KEY `idx_catalog_category_lang` (`lang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_catalog_product` (
  `catalog_product_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `lang_id` int(10) UNSIGNED NOT NULL,
  `catalog_category_id` int(10) UNSIGNED NOT NULL,
  `catalog_brand_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text,
  `description` longtext,
  `base_price` decimal(12,2) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text,
  `meta_keywords` varchar(500) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `variations` longtext,
  PRIMARY KEY (`catalog_product_id`),
  UNIQUE KEY `uq_catalog_product_lang_slug` (`lang_id`,`slug`),
  KEY `idx_catalog_product_lang` (`lang_id`),
  KEY `idx_catalog_product_category` (`catalog_category_id`),
  KEY `idx_catalog_product_brand` (`catalog_brand_id`),
  CONSTRAINT `fk_catalog_product_category` FOREIGN KEY (`catalog_category_id`) REFERENCES `tbl_catalog_category` (`catalog_category_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_catalog_product_brand` FOREIGN KEY (`catalog_brand_id`) REFERENCES `tbl_catalog_brand` (`catalog_brand_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_catalog_product_image` (
  `catalog_product_image_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `catalog_product_id` int(10) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`catalog_product_image_id`),
  KEY `idx_catalog_product_image_product` (`catalog_product_id`),
  CONSTRAINT `fk_catalog_product_image_product` FOREIGN KEY (`catalog_product_id`) REFERENCES `tbl_catalog_product` (`catalog_product_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
