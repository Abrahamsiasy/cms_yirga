<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog_categories extends MY_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Model_common');
		$this->load->model('Model_portfolio');
		$this->load->model('Model_catalog');
	}

	public function index()
	{
		$lid = (int) $_SESSION['sess_lang_id'];
		$data['setting'] = $this->Model_common->all_setting();
		$data['page_contact'] = $this->Model_common->all_page_contact();
		$data['comment'] = $this->Model_common->all_comment();
		$data['social'] = $this->Model_common->all_social();
		$data['all_news'] = $this->Model_common->all_news();
		$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
		$data['catalog_categories'] = $this->Model_catalog->categories_active($lid);

		$path = 'products';
		$data['catalog_seo'] = array(
			'title' => 'Products — ' . pk($data['setting'], 'website_name', ''),
			'description' => 'Browse product categories.',
			'keywords' => 'products, catalog',
			'canonical' => site_url($path),
			'og_title' => 'Products',
			'og_description' => 'Browse product categories.',
			'og_image' => !empty($data['setting']['logo']) ? base_url() . 'public/uploads/' . $data['setting']['logo'] : site_url($path),
			'og_url' => site_url($path),
		);

		$this->load->view('view_header', $data);
		$this->load->view('view_catalog_categories', $data);
		$this->load->view('view_footer', $data);
	}
}
