<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_catalog_category extends CI_Model
{
	public function get_auto_increment_id()
	{
		$sql = "SHOW TABLE STATUS LIKE 'tbl_catalog_category'";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function show()
	{
		$sql = "SELECT c.*, l.lang_name
			FROM tbl_catalog_category c
			INNER JOIN tbl_lang l ON c.lang_id = l.lang_id
			ORDER BY c.sort_order ASC, c.catalog_category_id ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function add($data)
	{
		$this->db->insert('tbl_catalog_category', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('catalog_category_id', $id);
		$this->db->update('tbl_catalog_category', $data);
	}

	public function delete($id)
	{
		$this->db->where('catalog_category_id', $id);
		$this->db->delete('tbl_catalog_category');
	}

	public function get($id)
	{
		$query = $this->db->query("SELECT * FROM tbl_catalog_category WHERE catalog_category_id=?", array($id));
		return $query->first_row('array');
	}

	public function category_check($id)
	{
		$query = $this->db->query("SELECT * FROM tbl_catalog_category WHERE catalog_category_id=?", array($id));
		return $query->num_rows();
	}

	public function slug_exists($lang_id, $slug, $exclude_id = null)
	{
		$this->db->where('lang_id', $lang_id);
		$this->db->where('slug', $slug);
		if ($exclude_id !== null) {
			$this->db->where('catalog_category_id !=', $exclude_id);
		}
		return $this->db->count_all_results('tbl_catalog_category') > 0;
	}

	public function count_products($category_id)
	{
		$this->db->where('catalog_category_id', $category_id);
		return $this->db->count_all_results('tbl_catalog_product');
	}

	public function all_for_dropdown($lang_id)
	{
		$query = $this->db->query(
			"SELECT catalog_category_id, name FROM tbl_catalog_category WHERE lang_id=? ORDER BY sort_order ASC, name ASC",
			array($lang_id)
		);
		return $query->result_array();
	}
}
