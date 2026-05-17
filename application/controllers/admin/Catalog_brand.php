<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog_brand extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('id')) {
			redirect(base_url() . 'admin');
		}
		$this->load->model('admin/Model_common');
		$this->load->model('admin/Model_catalog_brand');
	}

	private function _prepare_unique_slug($lang_id, $base_slug, $exclude_id = null)
	{
		$slug = $base_slug;
		$n = 1;
		while ($this->Model_catalog_brand->slug_exists($lang_id, $slug, $exclude_id)) {
			$n++;
			$slug = $base_slug . '-' . $n;
		}
		return $slug;
	}

	public function index()
	{
		$data['setting'] = $this->Model_common->get_setting_data();
		$data['brands'] = $this->Model_catalog_brand->show();

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_brand', $data);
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

			$path = isset($_FILES['logo']['name']) ? $_FILES['logo']['name'] : '';
			$path_tmp = isset($_FILES['logo']['tmp_name']) ? $_FILES['logo']['tmp_name'] : '';
			$ext = '';
			$final_name = null;

			if ($path != '') {
				$ext = pathinfo($path, PATHINFO_EXTENSION);
				$ext_check = $this->Model_common->extension_check_photo($ext);
				if ($ext_check == FALSE) {
					$valid = 0;
					$error .= 'Logo must be jpg, jpeg, gif or png<br>';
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

				if ($valid == 1 && $path != '') {
					$next_id = $this->Model_catalog_brand->get_auto_increment_id();
					$ai_id = 0;
					foreach ($next_id as $row) {
						$ai_id = (int) $row['Auto_increment'];
					}
					$final_name = 'catalog-brand-' . $ai_id . '.' . $ext;
					if (!move_uploaded_file($path_tmp, './public/uploads/' . $final_name)) {
						$valid = 0;
						$error .= 'Logo upload failed<br>';
					}
				}
			}

			if ($valid == 1) {
				$form_data = array(
					'lang_id' => (int) $this->input->post('lang_id'),
					'name' => $this->input->post('name', TRUE),
					'slug' => $slug,
					'logo' => $final_name,
					'sort_order' => (int) $this->input->post('sort_order'),
					'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
				);
				$this->Model_catalog_brand->add($form_data);
				$this->session->set_flashdata('success', 'Brand is added successfully!');
				redirect(base_url() . 'admin/catalog_brand');
			}

			$this->session->set_flashdata('error', $error);
			redirect(base_url() . 'admin/catalog_brand/add');
		}

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_brand_add', $data);
		$this->load->view('admin/view_footer');
	}

	public function edit($id)
	{
		$id = (int) $id;
		if (!$this->Model_catalog_brand->brand_check($id)) {
			redirect(base_url() . 'admin/catalog_brand');
			exit;
		}

		$data['setting'] = $this->Model_common->get_setting_data();
		$data['all_lang'] = $this->Model_common->all_lang();
		$data['brand'] = $this->Model_catalog_brand->get($id);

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

			$path = isset($_FILES['logo']['name']) ? $_FILES['logo']['name'] : '';
			$path_tmp = isset($_FILES['logo']['tmp_name']) ? $_FILES['logo']['tmp_name'] : '';

			if ($path != '') {
				$ext = pathinfo($path, PATHINFO_EXTENSION);
				if ($this->Model_common->extension_check_photo($ext) == FALSE) {
					$valid = 0;
					$error .= 'Logo must be jpg, jpeg, gif or png<br>';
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
						'sort_order' => (int) $this->input->post('sort_order'),
						'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
					);
					$this->Model_catalog_brand->update($id, $form_data);
				} else {
					$old = $this->Model_catalog_brand->get($id);
					if (!empty($old['logo']) && is_file('./public/uploads/' . $old['logo'])) {
						@unlink('./public/uploads/' . $old['logo']);
					}
					$ext = pathinfo($path, PATHINFO_EXTENSION);
					$final_name = 'catalog-brand-' . $id . '.' . $ext;
					move_uploaded_file($path_tmp, './public/uploads/' . $final_name);
					$form_data = array(
						'lang_id' => (int) $this->input->post('lang_id'),
						'name' => $this->input->post('name', TRUE),
						'slug' => $slug,
						'logo' => $final_name,
						'sort_order' => (int) $this->input->post('sort_order'),
						'status' => $this->input->post('status', TRUE) === 'Inactive' ? 'Inactive' : 'Active',
					);
					$this->Model_catalog_brand->update($id, $form_data);
				}

				$this->session->set_flashdata('success', 'Brand is updated successfully!');
				redirect(base_url() . 'admin/catalog_brand');
			}

			$this->session->set_flashdata('error', $error);
			redirect(base_url() . 'admin/catalog_brand/edit/' . $id);
		}

		$this->load->view('admin/view_header', $data);
		$this->load->view('admin/view_catalog_brand_edit', $data);
		$this->load->view('admin/view_footer');
	}

	public function delete($id)
	{
		$id = (int) $id;
		if (!$this->Model_catalog_brand->brand_check($id)) {
			redirect(base_url() . 'admin/catalog_brand');
			exit;
		}

		if (PROJECT_MODE == 0) {
			$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
			redirect($_SERVER['HTTP_REFERER']);
		}

		if ($this->Model_catalog_brand->count_products($id) > 0) {
			$this->session->set_flashdata('error', 'Brand cannot be deleted because products are using it.');
			redirect(base_url() . 'admin/catalog_brand');
		}

		$b = $this->Model_catalog_brand->get($id);
		if (!empty($b['logo']) && is_file('./public/uploads/' . $b['logo'])) {
			@unlink('./public/uploads/' . $b['logo']);
		}
		$this->Model_catalog_brand->delete($id);
		$this->session->set_flashdata('success', 'Brand is deleted successfully');
		redirect(base_url() . 'admin/catalog_brand');
	}
}
