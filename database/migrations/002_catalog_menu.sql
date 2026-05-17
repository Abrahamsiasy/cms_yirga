-- Catalog link in front-end menu (tbl_menu) + label string for all languages.
-- Run after 001_catalog_tables.sql. Safe to re-run (idempotent-style inserts).

SET NAMES utf8mb4;

-- menu_id 13 = Products (Show/Hide in Admin → Menu)
INSERT INTO `tbl_menu` (`menu_id`, `menu_name`, `menu_status`) VALUES (13, 'Products', 'Hide')
ON DUPLICATE KEY UPDATE `menu_name` = VALUES(`menu_name`);

-- UI label: constant PRODUCTS (defined from tbl_lang_detail in MY_Controller)
INSERT INTO `tbl_lang_detail` (`lang_id`, `lang_string`, `lang_string_value`)
SELECT `l`.`lang_id`, 'PRODUCTS', 'Products'
FROM `tbl_lang` `l`
WHERE NOT EXISTS (
  SELECT 1 FROM `tbl_lang_detail` `x`
  WHERE `x`.`lang_id` = `l`.`lang_id` AND `x`.`lang_string` = 'PRODUCTS'
);
