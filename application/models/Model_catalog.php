<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_catalog extends CI_Model
{
	public function categories_active($lang_id)
	{
		$query = $this->db->query(
			"SELECT * FROM tbl_catalog_category WHERE lang_id=? AND status='Active' ORDER BY sort_order ASC, name ASC",
			array($lang_id)
		);
		return $query->result_array();
	}

	public function category_by_slug($slug, $lang_id)
	{
		$query = $this->db->query(
			"SELECT * FROM tbl_catalog_category WHERE slug=? AND lang_id=? LIMIT 1",
			array($slug, $lang_id)
		);
		return $query->first_row('array');
	}

	public function products_in_category($catalog_category_id, $lang_id)
	{
		$sql = "SELECT p.*, 
			(SELECT filename FROM tbl_catalog_product_image i 
			 WHERE i.catalog_product_id = p.catalog_product_id 
			 ORDER BY i.sort_order ASC, i.catalog_product_image_id ASC LIMIT 1) AS primary_image
			FROM tbl_catalog_product p
			WHERE p.catalog_category_id=? AND p.lang_id=? AND p.status='Active'
			ORDER BY p.name ASC";
		$query = $this->db->query($sql, array($catalog_category_id, $lang_id));
		return $query->result_array();
	}

	public function product_by_slug($slug, $lang_id)
	{
		$query = $this->db->query(
			"SELECT p.*, c.name AS category_name, c.slug AS category_slug,
				b.name AS brand_name
			FROM tbl_catalog_product p
			INNER JOIN tbl_catalog_category c ON p.catalog_category_id = c.catalog_category_id AND c.status='Active'
			LEFT JOIN tbl_catalog_brand b ON p.catalog_brand_id = b.catalog_brand_id
			WHERE p.slug=? AND p.lang_id=? LIMIT 1",
			array($slug, $lang_id)
		);
		return $query->first_row('array');
	}

	public function product_images($catalog_product_id)
	{
		$query = $this->db->query(
			"SELECT * FROM tbl_catalog_product_image WHERE catalog_product_id=? ORDER BY sort_order ASC, catalog_product_image_id ASC",
			array($catalog_product_id)
		);
		return $query->result_array();
	}

	public function decode_variations($json)
	{
		if ($json === null || $json === '') {
			return array();
		}
		$d = json_decode($json, true);
		return is_array($d) ? $d : array();
	}
}
