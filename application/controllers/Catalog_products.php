<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog_products extends MY_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Model_common');
		$this->load->model('Model_portfolio');
		$this->load->model('Model_catalog');
	}

	public function category($slug = '')
	{
		$slug = is_string($slug) ? trim($slug) : '';
		if ($slug === '') {
			show_404();
		}
		$lid = (int) $_SESSION['sess_lang_id'];
		$cat = $this->Model_catalog->category_by_slug($slug, $lid);
		if (!$cat || $cat['status'] !== 'Active') {
			show_404();
		}

		$data['setting'] = $this->Model_common->all_setting();
		$data['page_contact'] = $this->Model_common->all_page_contact();
		$data['comment'] = $this->Model_common->all_comment();
		$data['social'] = $this->Model_common->all_social();
		$data['all_news'] = $this->Model_common->all_news();
		$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
		$data['catalog_category'] = $cat;
		$data['catalog_products'] = $this->Model_catalog->products_in_category($cat['catalog_category_id'], $lid);

		$mt = trim(pk($cat, 'meta_title'));
		$md = trim(pk($cat, 'meta_description'));
		$mk = trim(pk($cat, 'meta_keywords'));
		$name = pk($cat, 'name');
		$desc_plain = trim(strip_tags(pk($cat, 'description')));
		$title = $mt !== '' ? $mt : $name;
		$description = $md !== '' ? $md : ($desc_plain !== '' ? mb_substr($desc_plain, 0, 300) : $name);
		$keywords = $mk !== '' ? $mk : $name;
		$og_image = base_url() . 'public/uploads/' . pk($cat, 'image');
		$path = 'products/category/' . rawurlencode($slug);
		$data['catalog_seo'] = array(
			'title' => $title . ' — ' . pk($data['setting'], 'website_name', ''),
			'description' => $description,
			'keywords' => $keywords,
			'canonical' => site_url($path),
			'og_title' => $title,
			'og_description' => $description,
			'og_image' => $og_image,
			'og_url' => site_url($path),
		);

		$this->load->view('view_header', $data);
		$this->load->view('view_catalog_products', $data);
		$this->load->view('view_footer', $data);
	}
}
