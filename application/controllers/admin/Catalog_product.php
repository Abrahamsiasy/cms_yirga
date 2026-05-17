<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog_product extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('id')) {
			redirect(base_url() . 'admin');
		}
		$this->load->model('admin/Model_common');
		$this->load->model('admin/Model_catalog_product');
		$this->load->model('admin/Model_catalog_category');
		$this->load->model('admin/Model_catalog_brand');
	}

	private function _prepare_unique_slug($lang_id, $base_slug, $exclude_id = null)
	{
		$slug = $base_slug;
		$n = 1;
		while ($this->Model_catalog_product->slug_exists($lang_id, $slug, $exclude_id)) {
			$n++;
			$slug = $base_slug . '-' . $n;
		}
		return $slug;
	}

	/**
	 * Same pattern as admin Portfolio: multiple inputs name="photos[]" (Add Item rows).
	 */
	private function _count_valid_catalog_photos()
	{
		if (!isset($_FILES['photos']['name']) || !is_array($_FILES['photos']['name'])) {
			return 0;
		}
		$photos = array_values(array_filter($_FILES['photos']['name']));
		$n = 0;
		foreach ($photos as $fname) {
			$ext = pathinfo($fname, PATHINFO_EXTENSION);
			if ($this->Model_common->extension_check_photo($ext)) {
				$n++;
			}
		}
		return $n;
	}

	/**
	 * Upload gallery files from $_FILES['photos']; increments $sort as files are saved.
	 */
	private function _save_catalog_photos_from_post($product_id, &$sort)
	{
		if (!isset($_FILES['photos']['name']) || !isset($_FILES['photos']['tmp_name'])) {
			return;
		}
		$photos = array_values(array_filter($_FILES['photos']['name']));
		$photos_temp = $_FILES['photos']['tmp_name'];
		$photos_temp = array_values(array_filter($photos_temp));

		for ($i = 0; $i < count($photos); $i++) {
			if (!isset($photos_temp[$i])) {
				continue;
			}
			$ext = pathinfo($photos[$i], PATHINFO_EXTENSION);
			if ($this->Model_common->extension_check_photo($ext) == FALSE) {
				continue;
			}
			$sort++;
			$img_name = 'catalog-product-' . $product_id . '-' . $sort . '-' . mt_rand(1000, 9999) . '.' . $ext;
			if (move_uploaded_file($photos_temp[$i], './public/uploads/' . $img_name)) {
				$this->Model_catalog_product->add_image(array(
					'catalog_product_id' => $product_id,
					'filename' => $img_name,
					'sort_order' => $sort,
				));
			}
		}
	}

	/**
	 * @return string JSON
	 */
	private function _variations_from_post()
	{
		$labels = $this->input->post('attr_label');
		if (!is_array($labels)) {
			return '[]';
		}
		$result = array();
		foreach ($labels as $idx => $label) {
			$label = is_string($label) ? trim($label) : '';
			if ($label === '') {
				continue;
			}
			$options = array();
			if (isset($_POST['opt_value'][$idx]) && is_array($_POST['opt_value'][$idx])) {
				foreach ($_POST['opt_value'][$idx] as $j => $val) {
					$val = is_string($val) ? trim($val) : '';
					if ($val === '') {
						continue;
					}
					$adj = isset($_POST['opt_price_adj'][$idx][$j]) ? $_POST['opt_price_adj'][$idx][$j] : '0';
					$note = isset($_POST['opt_stock_note'][$idx][$j]) ? $_POST['opt_stock_note'][$idx][$j] : '';
					$options[] = array(
						'value' => $val,
						'price_adjustment' => (float) $adj,
						'stock_note' => is_string($note) ? trim($note) : '',
					);
				}
			}
			if (count($options) > 0) {
				$result[] = array(
					'type' => $label,
					'options' => $options,
				);
			}
		}
		return json_encode($result);
	}

	public function index()
	{
		$data['setting'] = $this->Model_common->get_setting_data();
		$data['products'] = $this->Model_catalog_product->show();

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_product', $data);
		$this->load->view('admin/view_footer');
	}

	public function add()
	{
		$data['setting'] = $this->Model_common->get_setting_data();
		$data['all_lang'] = $this->Model_common->all_lang();
		$data['categories'] = $this->Model_catalog_category->show();
		$data['brands'] = $this->Model_catalog_brand->show();

		if (isset($_POST['form1'])) {
			if (PROJECT_MODE == 0) {
				$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
				redirect($_SERVER['HTTP_REFERER']);
			}

			$valid = 1;
			$error = '';

			$this->form_validation->set_rules('name', 'Name', 'trim|required');
			$this->form_validation->set_rules('catalog_category_id', 'Category', 'trim|required|integer');

			if ($this->form_validation->run() == FALSE) {
				$valid = 0;
				$error .= validation_errors();
			}

			$lang_id = (int) $this->input->post('lang_id');
			$cat_id = (int) $this->input->post('catalog_category_id');
			$brand_id = $this->input->post('catalog_brand_id', TRUE);
			$brand_id = ($brand_id === '' || $brand_id === null) ? null : (int) $brand_id;

			if ($valid == 1) {
				$cat = $this->Model_catalog_category->get($cat_id);
				if (!$cat || (int) $cat['lang_id'] !== $lang_id) {
					$valid = 0;
					$error .= 'Category must match the selected language<br>';
				}
			}

			if ($valid == 1 && $brand_id) {
				$br = $this->Model_catalog_brand->get($brand_id);
				if (!$br || (int) $br['lang_id'] !== $lang_id) {
					$valid = 0;
					$error .= 'Brand must match the selected language<br>';
				}
			}

			$uploaded = $this->_count_valid_catalog_photos();
			if ($valid == 1 && $uploaded < 1) {
				$valid = 0;
				$error .= 'Upload at least one product image (use Other Photos / Add Item)<br>';
			}

			$og_path = isset($_FILES['og_image']['name']) ? $_FILES['og_image']['name'] : '';
			$og_tmp = isset($_FILES['og_image']['tmp_name']) ? $_FILES['og_image']['tmp_name'] : '';
			$og_final = null;
			if ($og_path != '') {
				$og_ext = pathinfo($og_path, PATHINFO_EXTENSION);
				if ($this->Model_common->extension_check_photo($og_ext) == FALSE) {
					$valid = 0;
					$error .= 'OG image must be jpg, jpeg, gif or png<br>';
				}
			}

			$slug = '';
			if ($valid == 1) {
				$name = $this->input->post('name', TRUE);
				$slug_in = trim($this->input->post('slug', TRUE));
				$base_slug = $slug_in !== '' ? url_title($slug_in, 'dash', TRUE) : url_title($name, 'dash', TRUE);
				if ($base_slug === '') {
					$valid = 0;
					$error .= 'Invalid slug<br>';
				} else {
					$slug = $this->_prepare_unique_slug($lang_id, $base_slug, null);
				}
			}

			$variations_json = $this->_variations_from_post();
			if ($valid == 1) {
				json_decode($variations_json);
				if (json_last_error() !== JSON_ERROR_NONE) {
					$variations_json = '[]';
				}
			}

			$base_price = $this->input->post('base_price', TRUE);
			$base_price_val = ($base_price === '' || $base_price === null) ? null : round((float) $base_price, 2);

			if ($valid == 1) {
				$next_id = $this->Model_catalog_product->get_auto_increment_id();
				$ai_id = 0;
				foreach ($next_id as $row) {
					$ai_id = (int) $row['Auto_increment'];
				}

				$og_final = null;
				if ($og_path != '') {
					$og_ext = pathinfo($og_path, PATHINFO_EXTENSION);
					$og_final = 'catalog-product-og-' . $ai_id . '.' . $og_ext;
					if (!move_uploaded_file($og_tmp, './public/uploads/' . $og_final)) {
						$this->session->set_flashdata('error', 'OG image upload failed');
						redirect(base_url() . 'admin/catalog_product/add');
					}
				}

				$form_data = array(
					'lang_id' => $lang_id,
					'catalog_category_id' => $cat_id,
					'catalog_brand_id' => $brand_id,
					'name' => $this->input->post('name', TRUE),
					'slug' => $slug,
					'short_description' => $this->input->post('short_description', TRUE),
					'description' => $this->input->post('description', FALSE),
					'base_price' => $base_price_val,
					'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
					'meta_title' => $this->input->post('meta_title', TRUE),
					'meta_description' => $this->input->post('meta_description', TRUE),
					'meta_keywords' => $this->input->post('meta_keywords', TRUE),
					'og_image' => $og_final,
					'variations' => $variations_json,
				);

				$product_id = $this->Model_catalog_product->add($form_data);

				$sort = 0;
				$this->_save_catalog_photos_from_post($product_id, $sort);

				$this->session->set_flashdata('success', 'Product is added successfully!');
				redirect(base_url() . 'admin/catalog_product');
			}

			$this->session->set_flashdata('error', $error);
			redirect(base_url() . 'admin/catalog_product/add');
		}

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_product_add', $data);
		$this->load->view('admin/view_footer');
	}

	public function edit($id)
	{
		$id = (int) $id;
		if (!$this->Model_catalog_product->product_check($id)) {
			redirect(base_url() . 'admin/catalog_product');
			exit;
		}

		$data['setting'] = $this->Model_common->get_setting_data();
		$data['all_lang'] = $this->Model_common->all_lang();
		$data['categories'] = $this->Model_catalog_category->show();
		$data['brands'] = $this->Model_catalog_brand->show();
		$data['product'] = $this->Model_catalog_product->get($id);
		$data['product_images'] = $this->Model_catalog_product->get_images($id);
		$data['variations_json'] = isset($data['product']['variations']) ? $data['product']['variations'] : '[]';

		if (isset($_POST['form1'])) {
			if (PROJECT_MODE == 0) {
				$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
				redirect($_SERVER['HTTP_REFERER']);
			}

			$valid = 1;
			$error = '';

			$this->form_validation->set_rules('name', 'Name', 'trim|required');
			$this->form_validation->set_rules('catalog_category_id', 'Category', 'trim|required|integer');

			if ($this->form_validation->run() == FALSE) {
				$valid = 0;
				$error .= validation_errors();
			}

			$lang_id = (int) $this->input->post('lang_id');
			$cat_id = (int) $this->input->post('catalog_category_id');
			$brand_id = $this->input->post('catalog_brand_id', TRUE);
			$brand_id = ($brand_id === '' || $brand_id === null) ? null : (int) $brand_id;

			if ($valid == 1) {
				$cat = $this->Model_catalog_category->get($cat_id);
				if (!$cat || (int) $cat['lang_id'] !== $lang_id) {
					$valid = 0;
					$error .= 'Category must match the selected language<br>';
				}
			}

			if ($valid == 1 && $brand_id) {
				$br = $this->Model_catalog_brand->get($brand_id);
				if (!$br || (int) $br['lang_id'] !== $lang_id) {
					$valid = 0;
					$error .= 'Brand must match the selected language<br>';
				}
			}

			$og_path = isset($_FILES['og_image']['name']) ? $_FILES['og_image']['name'] : '';
			$og_tmp = isset($_FILES['og_image']['tmp_name']) ? $_FILES['og_image']['tmp_name'] : '';
			if ($og_path != '') {
				$og_ext = pathinfo($og_path, PATHINFO_EXTENSION);
				if ($this->Model_common->extension_check_photo($og_ext) == FALSE) {
					$valid = 0;
					$error .= 'OG image must be jpg, jpeg, gif or png<br>';
				}
			}

			$slug = '';
			if ($valid == 1) {
				$name = $this->input->post('name', TRUE);
				$slug_in = trim($this->input->post('slug', TRUE));
				$base_slug = $slug_in !== '' ? url_title($slug_in, 'dash', TRUE) : url_title($name, 'dash', TRUE);
				if ($base_slug === '') {
					$valid = 0;
					$error .= 'Invalid slug<br>';
				} else {
					$slug = $this->_prepare_unique_slug($lang_id, $base_slug, $id);
				}
			}

			$variations_json = $this->_variations_from_post();

			$base_price = $this->input->post('base_price', TRUE);
			$base_price_val = ($base_price === '' || $base_price === null) ? null : round((float) $base_price, 2);

			if ($valid == 1) {
				$current = $this->Model_catalog_product->get($id);
				$og_final = isset($current['og_image']) ? $current['og_image'] : null;

				if ($og_path != '') {
					$og_ext = pathinfo($og_path, PATHINFO_EXTENSION);
					if (!empty($current['og_image']) && is_file('./public/uploads/' . $current['og_image'])) {
						@unlink('./public/uploads/' . $current['og_image']);
					}
					$og_final = 'catalog-product-og-' . $id . '.' . $og_ext;
					move_uploaded_file($og_tmp, './public/uploads/' . $og_final);
				}

				$form_data = array(
					'lang_id' => $lang_id,
					'catalog_category_id' => $cat_id,
					'catalog_brand_id' => $brand_id,
					'name' => $this->input->post('name', TRUE),
					'slug' => $slug,
					'short_description' => $this->input->post('short_description', TRUE),
					'description' => $this->input->post('description', FALSE),
					'base_price' => $base_price_val,
					'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
					'meta_title' => $this->input->post('meta_title', TRUE),
					'meta_description' => $this->input->post('meta_description', TRUE),
					'meta_keywords' => $this->input->post('meta_keywords', TRUE),
					'og_image' => $og_final,
					'variations' => $variations_json,
				);
				$this->Model_catalog_product->update($id, $form_data);

				$del = $this->input->post('delete_image');
				if (is_array($del)) {
					foreach ($del as $img_id) {
						$img_id = (int) $img_id;
						if ($img_id < 1) {
							continue;
						}
						$row = $this->Model_catalog_product->get_image_row($img_id);
						if ($row && (int) $row['catalog_product_id'] === $id) {
							if (is_file('./public/uploads/' . $row['filename'])) {
								@unlink('./public/uploads/' . $row['filename']);
							}
							$this->Model_catalog_product->delete_image($img_id);
						}
					}
				}

				$img_sort = $this->input->post('image_sort');
				if (is_array($img_sort)) {
					foreach ($img_sort as $img_id => $ord) {
						$img_id = (int) $img_id;
						$row = $this->Model_catalog_product->get_image_row($img_id);
						if ($row && (int) $row['catalog_product_id'] === $id) {
							$this->db->where('catalog_product_image_id', $img_id);
							$this->db->update('tbl_catalog_product_image', array('sort_order' => (int) $ord));
						}
					}
				}

				$max_so = $this->Model_catalog_product->max_image_sort($id);
				$sort = $max_so;
				$this->_save_catalog_photos_from_post($id, $sort);

				$remaining = $this->Model_catalog_product->get_images($id);
				if (count($remaining) < 1) {
					$this->session->set_flashdata('error', 'Product must have at least one image. Re-add images.');
					redirect(base_url() . 'admin/catalog_product/edit/' . $id);
				}

				$this->session->set_flashdata('success', 'Product is updated successfully!');
				redirect(base_url() . 'admin/catalog_product');
			}

			$this->session->set_flashdata('error', $error);
			redirect(base_url() . 'admin/catalog_product/edit/' . $id);
		}

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_product_edit', $data);
		$this->load->view('admin/view_footer');
	}

	public function delete($id)
	{
		$id = (int) $id;
		if (!$this->Model_catalog_product->product_check($id)) {
			redirect(base_url() . 'admin/catalog_product');
			exit;
		}

		if (PROJECT_MODE == 0) {
			$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
			redirect($_SERVER['HTTP_REFERER']);
		}

		$p = $this->Model_catalog_product->get($id);
		$imgs = $this->Model_catalog_product->get_images($id);
		foreach ($imgs as $im) {
			if (is_file('./public/uploads/' . $im['filename'])) {
				@unlink('./public/uploads/' . $im['filename']);
			}
		}
		if (!empty($p['og_image']) && is_file('./public/uploads/' . $p['og_image'])) {
			@unlink('./public/uploads/' . $p['og_image']);
		}

		$this->Model_catalog_product->delete($id);
		$this->session->set_flashdata('success', 'Product is deleted successfully');
		redirect(base_url() . 'admin/catalog_product');
	}
}
