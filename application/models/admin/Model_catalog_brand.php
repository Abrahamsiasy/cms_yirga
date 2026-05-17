<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_catalog_brand extends CI_Model
{
	public function get_auto_increment_id()
	{
		$sql = "SHOW TABLE STATUS LIKE 'tbl_catalog_brand'";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function show()
	{
		$sql = "SELECT b.*, l.lang_name
			FROM tbl_catalog_brand b
			INNER JOIN tbl_lang l ON b.lang_id = l.lang_id
			ORDER BY b.sort_order ASC, b.catalog_brand_id ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function add($data)
	{
		$this->db->insert('tbl_catalog_brand', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('catalog_brand_id', $id);
		$this->db->update('tbl_catalog_brand', $data);
	}

	public function delete($id)
	{
		$this->db->where('catalog_brand_id', $id);
		$this->db->delete('tbl_catalog_brand');
	}

	public function get($id)
	{
		$query = $this->db->query("SELECT * FROM tbl_catalog_brand WHERE catalog_brand_id=?", array($id));
		return $query->first_row('array');
	}

	public function brand_check($id)
	{
		$query = $this->db->query("SELECT * FROM tbl_catalog_brand WHERE catalog_brand_id=?", array($id));
		return $query->num_rows();
	}

	public function slug_exists($lang_id, $slug, $exclude_id = null)
	{
		$this->db->where('lang_id', $lang_id);
		$this->db->where('slug', $slug);
		if ($exclude_id !== null) {
			$this->db->where('catalog_brand_id !=', $exclude_id);
		}
		return $this->db->count_all_results('tbl_catalog_brand') > 0;
	}

	public function count_products($brand_id)
	{
		$this->db->where('catalog_brand_id', $brand_id);
		return $this->db->count_all_results('tbl_catalog_product');
	}

	public function all_for_lang($lang_id)
	{
		$query = $this->db->query(
			"SELECT * FROM tbl_catalog_brand WHERE lang_id=? AND status='Active' ORDER BY sort_order ASC, name ASC",
			array($lang_id)
		);
		return $query->result_array();
	}
}
