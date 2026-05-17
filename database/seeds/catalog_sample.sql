-- Sample catalog data (requires `001_catalog_tables.sql` applied).
-- Idempotent: safe to re-run. Set @LANG to your default `tbl_lang.lang_id` (often 1).
-- Uses ON DUPLICATE KEY UPDATE so existing rows with the same (lang_id, slug) are updated
-- and LAST_INSERT_ID still returns the correct PK for the next inserts.
--
-- ! DO NOT copy/paste only the INSERT for the brand (or any single INSERT from this file).
--   Row `lang_id` + slug `acme-co` may already exist; a plain INSERT causes #1062 duplicate key.
--   Run the WHOLE file, or use the ON DUPLICATE KEY UPDATE block below in full.

SET NAMES utf8mb4;

SET @LANG := 1;

-- Brands: unique (lang_id, slug)
INSERT INTO `tbl_catalog_brand` (`lang_id`, `name`, `slug`, `logo`, `sort_order`, `status`) VALUES
(@LANG, 'Acme Co', 'acme-co', NULL, 0, 'Active')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `logo` = VALUES(`logo`),
  `sort_order` = VALUES(`sort_order`),
  `status` = VALUES(`status`),
  `catalog_brand_id` = LAST_INSERT_ID(`catalog_brand_id`);

SET @BID := LAST_INSERT_ID();

INSERT INTO `tbl_catalog_category` (`lang_id`, `name`, `slug`, `image`, `description`, `sort_order`, `status`, `meta_title`, `meta_description`, `meta_keywords`) VALUES
(@LANG, 'Sample category', 'sample-category', 'catalog-category-1.jpg', 'A demonstration category for the product catalog.', 0, 'Active', 'Sample category', 'Browse products in the sample category.', 'sample, category, catalog')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `image` = VALUES(`image`),
  `description` = VALUES(`description`),
  `sort_order` = VALUES(`sort_order`),
  `status` = VALUES(`status`),
  `meta_title` = VALUES(`meta_title`),
  `meta_description` = VALUES(`meta_description`),
  `meta_keywords` = VALUES(`meta_keywords`),
  `catalog_category_id` = LAST_INSERT_ID(`catalog_category_id`);

SET @CID := LAST_INSERT_ID();

INSERT INTO `tbl_catalog_product` (`lang_id`, `catalog_category_id`, `catalog_brand_id`, `name`, `slug`, `short_description`, `description`, `base_price`, `status`, `meta_title`, `meta_description`, `meta_keywords`, `og_image`, `variations`) VALUES
(@LANG, @CID, @BID, 'Demo product', 'demo-product', 'Short copy for listings.', '<p>Full description for the demo product.</p>', 99.00, 'Active', 'Demo product', 'Demo product meta description.', 'demo, product, catalog', NULL,
'[{"type":"Size","options":[{"value":"S","price_adjustment":0,"stock_note":""},{"value":"M","price_adjustment":5,"stock_note":""},{"value":"L","price_adjustment":8,"stock_note":"Limited"}]},{"type":"Color","options":[{"value":"Black","price_adjustment":0,"stock_note":""},{"value":"White","price_adjustment":0,"stock_note":""}]}]')
ON DUPLICATE KEY UPDATE
  `catalog_category_id` = VALUES(`catalog_category_id`),
  `catalog_brand_id` = VALUES(`catalog_brand_id`),
  `name` = VALUES(`name`),
  `short_description` = VALUES(`short_description`),
  `description` = VALUES(`description`),
  `base_price` = VALUES(`base_price`),
  `status` = VALUES(`status`),
  `meta_title` = VALUES(`meta_title`),
  `meta_description` = VALUES(`meta_description`),
  `meta_keywords` = VALUES(`meta_keywords`),
  `og_image` = VALUES(`og_image`),
  `variations` = VALUES(`variations`),
  `catalog_product_id` = LAST_INSERT_ID(`catalog_product_id`);

SET @PID := LAST_INSERT_ID();

-- Replace demo gallery row(s) for this product so re-runs do not duplicate images
DELETE FROM `tbl_catalog_product_image` WHERE `catalog_product_id` = @PID;

INSERT INTO `tbl_catalog_product_image` (`catalog_product_id`, `filename`, `sort_order`) VALUES
(@PID, 'catalog-product-1-seed.jpg', 1);

-- Upload matching files to `public/uploads/` (or change filenames after running this script):
--   catalog-category-1.jpg
--   catalog-product-1-seed.jpg
