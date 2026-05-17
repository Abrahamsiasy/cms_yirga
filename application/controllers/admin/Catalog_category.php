<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog_category extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('id')) {
			redirect(base_url() . 'admin');
		}
		$this->load->model('admin/Model_common');
		$this->load->model('admin/Model_catalog_category');
	}

	private function _prepare_unique_slug($lang_id, $base_slug, $exclude_id = null)
	{
		$slug = $base_slug;
		$n = 1;
		while ($this->Model_catalog_category->slug_exists($lang_id, $slug, $exclude_id)) {
			$n++;
			$slug = $base_slug . '-' . $n;
		}
		return $slug;
	}

	public function index()
	{
		$data['setting'] = $this->Model_common->get_setting_data();
		$data['categories'] = $this->Model_catalog_category->show();

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_category', $data);
		$this->load->view('admin/view_footer');
	}

	public function add()
	{
		$data['setting'] = $this->Model_common->get_setting_data();
		$data['all_lang'] = $this->Model_common->all_lang();

		if (isset($_POST['form1'])) {
			if (PROJECT_MODE == 0) {
				$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
				redirect($_SERVER['HTTP_REFERER']);
			}

			$valid = 1;
			$error = '';

			$this->form_validation->set_rules('name', 'Name', 'trim|required');

			if ($this->form_validation->run() == FALSE) {
				$valid = 0;
				$error .= validation_errors();
			}

			$path = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : '';
			$path_tmp = isset($_FILES['image']['tmp_name']) ? $_FILES['image']['tmp_name'] : '';
			$ext = '';

			if ($path == '') {
				$valid = 0;
				$error .= 'You must select an image<br>';
			} else {
				$ext = pathinfo($path, PATHINFO_EXTENSION);
				if ($this->Model_common->extension_check_photo($ext) == FALSE) {
					$valid = 0;
					$error .= 'Image must be jpg, jpeg, gif or png<br>';
				}
			}

			$slug = '';
			if ($valid == 1) {
				$lang_id = (int) $this->input->post('lang_id');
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

			if ($valid == 1) {
				$next_id = $this->Model_catalog_category->get_auto_increment_id();
				$ai_id = 0;
				foreach ($next_id as $row) {
					$ai_id = (int) $row['Auto_increment'];
				}
				$final_name = 'catalog-category-' . $ai_id . '.' . $ext;
				if (!move_uploaded_file($path_tmp, './public/uploads/' . $final_name)) {
					$this->session->set_flashdata('error', 'Image upload failed');
					redirect(base_url() . 'admin/catalog_category/add');
				}

				$form_data = array(
					'lang_id' => (int) $this->input->post('lang_id'),
					'name' => $this->input->post('name', TRUE),
					'slug' => $slug,
					'image' => $final_name,
					'description' => $this->input->post('description', FALSE),
					'sort_order' => (int) $this->input->post('sort_order'),
					'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
					'meta_title' => $this->input->post('meta_title', TRUE),
					'meta_description' => $this->input->post('meta_description', TRUE),
					'meta_keywords' => $this->input->post('meta_keywords', TRUE),
				);
				$this->Model_catalog_category->add($form_data);
				$this->session->set_flashdata('success', 'Category is added successfully!');
				redirect(base_url() . 'admin/catalog_category');
			}

			$this->session->set_flashdata('error', $error);
			redirect(base_url() . 'admin/catalog_category/add');
		}

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_category_add', $data);
		$this->load->view('admin/view_footer');
	}

	public function edit($id)
	{
		$id = (int) $id;
		if (!$this->Model_catalog_category->category_check($id)) {
			redirect(base_url() . 'admin/catalog_category');
			exit;
		}

		$data['setting'] = $this->Model_common->get_setting_data();
		$data['all_lang'] = $this->Model_common->all_lang();
		$data['category'] = $this->Model_catalog_category->get($id);

		if (isset($_POST['form1'])) {
			if (PROJECT_MODE == 0) {
				$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
				redirect($_SERVER['HTTP_REFERER']);
			}

			$valid = 1;
			$error = '';

			$this->form_validation->set_rules('name', 'Name', 'trim|required');

			if ($this->form_validation->run() == FALSE) {
				$valid = 0;
				$error .= validation_errors();
			}

			$path = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : '';
			$path_tmp = isset($_FILES['image']['tmp_name']) ? $_FILES['image']['tmp_name'] : '';

			if ($path != '') {
				$ext = pathinfo($path, PATHINFO_EXTENSION);
				if ($this->Model_common->extension_check_photo($ext) == FALSE) {
					$valid = 0;
					$error .= 'Image must be jpg, jpeg, gif or png<br>';
				}
			}

			$slug = '';
			if ($valid == 1) {
				$lang_id = (int) $this->input->post('lang_id');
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

			if ($valid == 1) {
				if ($path == '') {
					$form_data = array(
						'lang_id' => (int) $this->input->post('lang_id'),
						'name' => $this->input->post('name', TRUE),
						'slug' => $slug,
						'description' => $this->input->post('description', FALSE),
						'sort_order' => (int) $this->input->post('sort_order'),
						'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
						'meta_title' => $this->input->post('meta_title', TRUE),
						'meta_description' => $this->input->post('meta_description', TRUE),
						'meta_keywords' => $this->input->post('meta_keywords', TRUE),
					);
					$this->Model_catalog_category->update($id, $form_data);
				} else {
					$old = $this->Model_catalog_category->get($id);
					if (!empty($old['image']) && is_file('./public/uploads/' . $old['image'])) {
						@unlink('./public/uploads/' . $old['image']);
					}
					$ext = pathinfo($path, PATHINFO_EXTENSION);
					$final_name = 'catalog-category-' . $id . '.' . $ext;
					move_uploaded_file($path_tmp, './public/uploads/' . $final_name);
					$form_data = array(
						'lang_id' => (int) $this->input->post('lang_id'),
						'name' => $this->input->post('name', TRUE),
						'slug' => $slug,
						'image' => $final_name,
						'description' => $this->input->post('description', FALSE),
						'sort_order' => (int) $this->input->post('sort_order'),
						'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
						'meta_title' => $this->input->post('meta_title', TRUE),
						'meta_description' => $this->input->post('meta_description', TRUE),
						'meta_keywords' => $this->input->post('meta_keywords', TRUE),
					);
					$this->Model_catalog_category->update($id, $form_data);
				}

				$this->session->set_flashdata('success', 'Category is updated successfully!');
				redirect(base_url() . 'admin/catalog_category');
			}

			$this->session->set_flashdata('error', $error);
			redirect(base_url() . 'admin/catalog_category/edit/' . $id);
		}

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_category_edit', $data);
		$this->load->view('admin/view_footer');
	}

	public function delete($id)
	{
		$id = (int) $id;
		if (!$this->Model_catalog_category->category_check($id)) {
			redirect(base_url() . 'admin/catalog_category');
			exit;
		}

		if (PROJECT_MODE == 0) {
			$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
			redirect($_SERVER['HTTP_REFERER']);
		}

		if ($this->Model_catalog_category->count_products($id) > 0) {
			$this->session->set_flashdata('error', 'Category cannot be deleted because it contains products.');
			redirect(base_url() . 'admin/catalog_category');
		}

		$c = $this->Model_catalog_category->get($id);
		if (!empty($c['image']) && is_file('./public/uploads/' . $c['image'])) {
			@unlink('./public/uploads/' . $c['image']);
		}
		$this->Model_catalog_category->delete($id);
		$this->session->set_flashdata('success', 'Category is deleted successfully');
		redirect(base_url() . 'admin/catalog_category');
	}
}
