<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_catalog_product extends CI_Model
{
	public function get_auto_increment_id()
	{
		$sql = "SHOW TABLE STATUS LIKE 'tbl_catalog_product'";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function show()
	{
		$sql = "SELECT p.*, l.lang_name, c.name AS category_name, b.name AS brand_name
			FROM tbl_catalog_product p
			INNER JOIN tbl_lang l ON p.lang_id = l.lang_id
			INNER JOIN tbl_catalog_category c ON p.catalog_category_id = c.catalog_category_id
			LEFT JOIN tbl_catalog_brand b ON p.catalog_brand_id = b.catalog_brand_id
			ORDER BY p.catalog_product_id DESC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function add($data)
	{
		$this->db->insert('tbl_catalog_product', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('catalog_product_id', $id);
		$this->db->update('tbl_catalog_product', $data);
	}

	public function delete($id)
	{
		$this->db->where('catalog_product_id', $id);
		$this->db->delete('tbl_catalog_product');
	}

	public function get($id)
	{
		$query = $this->db->query("SELECT * FROM tbl_catalog_product WHERE catalog_product_id=?", array($id));
		return $query->first_row('array');
	}

	public function product_check($id)
	{
		$query = $this->db->query("SELECT * FROM tbl_catalog_product WHERE catalog_product_id=?", array($id));
		return $query->num_rows();
	}

	public function slug_exists($lang_id, $slug, $exclude_id = null)
	{
		$this->db->where('lang_id', $lang_id);
		$this->db->where('slug', $slug);
		if ($exclude_id !== null) {
			$this->db->where('catalog_product_id !=', $exclude_id);
		}
		return $this->db->count_all_results('tbl_catalog_product') > 0;
	}

	public function get_images($product_id)
	{
		$query = $this->db->query(
			"SELECT * FROM tbl_catalog_product_image WHERE catalog_product_id=? ORDER BY sort_order ASC, catalog_product_image_id ASC",
			array($product_id)
		);
		return $query->result_array();
	}

	public function add_image($data)
	{
		$this->db->insert('tbl_catalog_product_image', $data);
		return $this->db->insert_id();
	}

	public function delete_image($image_id)
	{
		$this->db->where('catalog_product_image_id', $image_id);
		$this->db->delete('tbl_catalog_product_image');
	}

	public function get_image_row($image_id)
	{
		$query = $this->db->query("SELECT * FROM tbl_catalog_product_image WHERE catalog_product_image_id=?", array($image_id));
		return $query->first_row('array');
	}

	public function max_image_sort($product_id)
	{
		$row = $this->db->query(
			"SELECT COALESCE(MAX(sort_order),0) AS m FROM tbl_catalog_product_image WHERE catalog_product_id=?",
			array($product_id)
		)->first_row('array');
		return (int) (isset($row['m']) ? $row['m'] : 0);
	}
}
