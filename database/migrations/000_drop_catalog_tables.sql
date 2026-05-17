-- Drop all catalog tables (respect foreign keys). Run before 001_catalog_tables.sql to reset schema.
-- WARNING: Deletes all catalog brands, categories, products, and gallery rows.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `tbl_catalog_product_image`;
DROP TABLE IF EXISTS `tbl_catalog_product`;
DROP TABLE IF EXISTS `tbl_catalog_category`;
DROP TABLE IF EXISTS `tbl_catalog_brand`;

SET FOREIGN_KEY_CHECKS = 1;
