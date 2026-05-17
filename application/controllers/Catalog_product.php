<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog_product extends MY_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Model_common');
		$this->load->model('Model_portfolio');
		$this->load->model('Model_catalog');
		$this->load->model('Model_contact');
	}

	public function view($slug = '')
	{
		$slug = is_string($slug) ? trim($slug) : '';
		if ($slug === '') {
			show_404();
		}
		$lid = (int) $_SESSION['sess_lang_id'];
		$p = $this->Model_catalog->product_by_slug($slug, $lid);
		if (!$p || $p['status'] !== 'Active') {
			show_404();
		}

		$data['setting'] = $this->Model_common->all_setting();
		$data['page_contact'] = $this->Model_common->all_page_contact();
		$data['comment'] = $this->Model_common->all_comment();
		$data['social'] = $this->Model_common->all_social();
		$data['all_news'] = $this->Model_common->all_news();
		$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
		$data['catalog_product'] = $p;
		$data['catalog_product_images'] = $this->Model_catalog->product_images($p['catalog_product_id']);
		$data['catalog_variations'] = $this->Model_catalog->decode_variations(isset($p['variations']) ? $p['variations'] : null);
		$pc_phone_raw = pk($data['page_contact'], 'contact_phone');
		$pc_phone_normalized = preg_replace('/<br\s*\/?>/i', "\n", $pc_phone_raw);
		$display_phone_primary = trim(strip_tags($pc_phone_normalized));
		if ($display_phone_primary === '') {
			$display_phone_primary = trim(env_or('CONTACT_PHONE', pk($data['setting'], 'top_bar_phone')));
		}
		$data['display_phone'] = $display_phone_primary;
		$tel_source = strtok(str_replace(["\r\n", "\r", "\n"], "\n", $data['display_phone']), "\n");
		$tel_source = trim($tel_source !== false ? $tel_source : $data['display_phone']);
		if ($tel_source === '') {
			$tel_source = $data['display_phone'];
		}
		$data['catalog_phone_tel'] = preg_replace('/\D+/', '', $tel_source);

		$data['display_email'] = trim(env_or('CONTACT_EMAIL', pk($data['setting'], 'top_bar_email')));
		if ($data['display_email'] === '') {
			$data['display_email'] = trim(strip_tags(pk($data['page_contact'], 'contact_email')));
		}

		$data['check_captcha'] = $this->Model_contact->check_captcha();
		$data['total_captcha'] = $this->Model_contact->total_captcha();

		$imgs = $data['catalog_product_images'];
		$og_rel = '';
		if (!empty($p['og_image'])) {
			$og_rel = $p['og_image'];
		} elseif (!empty($imgs[0]['filename'])) {
			$og_rel = $imgs[0]['filename'];
		}
		if ($og_rel === '') {
			$og_url_full = !empty($data['setting']['logo']) ? (base_url() . 'public/uploads/' . $data['setting']['logo']) : site_url('product/' . rawurlencode($slug));
		} else {
			$og_url_full = base_url() . 'public/uploads/' . $og_rel;
		}

		$mt = trim(pk($p, 'meta_title'));
		$md = trim(pk($p, 'meta_description'));
		$mk = trim(pk($p, 'meta_keywords'));
		$short = trim(strip_tags(pk($p, 'short_description')));
		$long_plain = trim(strip_tags(pk($p, 'description')));
		$product_title = pk($p, 'name');
		$cat_name = pk($p, 'category_name');
		$seo_title = $mt !== '' ? $mt : $product_title;
		$seo_desc = $md !== '' ? $md : ($short !== '' ? $short : ($long_plain !== '' ? substr($long_plain, 0, 300) : $product_title));
		$seo_keys = $mk !== '' ? $mk : $product_title . ', ' . $cat_name;

		$path = 'product/' . rawurlencode($slug);
		$data['catalog_seo'] = array(
			'title' => $seo_title . ' — ' . pk($data['setting'], 'website_name', ''),
			'description' => $seo_desc,
			'keywords' => $seo_keys,
			'canonical' => site_url($path),
			'og_title' => $seo_title,
			'og_description' => $seo_desc,
			'og_image' => $og_url_full,
			'og_url' => site_url($path),
		);

		$this->load->view('view_header', $data);
		$this->load->view('view_catalog_product_detail', $data);
		$this->load->view('view_footer', $data);
	}

	public function send_inquiry()
	{
		$data['setting'] = $this->Model_common->all_setting();
		$check_captcha = $this->Model_contact->check_captcha();

		if (!isset($_POST['form_catalog_inquiry'])) {
			redirect(base_url() . 'products');
		}

		if (PROJECT_MODE == 0) {
			$this->session->set_flashdata('error', PROJECT_NOTIFICATION);
			redirect($_SERVER['HTTP_REFERER']);
		}

		$slug = $this->input->post('product_slug', TRUE);
		$lid = (int) $_SESSION['sess_lang_id'];
		$p = $this->Model_catalog->product_by_slug($slug, $lid);
		if (!$p) {
			redirect(base_url() . 'products');
		}

		$valid = 1;
		$error = '';

		$name = $this->input->post('name', TRUE);
		$email = $this->input->post('email', TRUE);
		$phone = $this->input->post('phone', TRUE);
		$message = $this->input->post('message', TRUE);
		$variation_summary = '';

		if ($name === '') {
			$valid = 0;
			$error .= 'Name is required<br>';
		}
		if ($email === '') {
			$valid = 0;
			$error .= 'Email is required<br>';
		} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$valid = 0;
			$error .= 'Invalid email<br>';
		}
		if ($message === '') {
			$valid = 0;
			$error .= 'Message is required<br>';
		}

		$vars_def = $this->Model_catalog->decode_variations(isset($p['variations']) ? $p['variations'] : null);
		if (count($vars_def) > 0) {
			$posted_val = $this->input->post('variation_val');
			if (!is_array($posted_val)) {
				$posted_val = array();
			}

			$pv = 0;
			foreach ($vars_def as $attr) {
				$label = isset($attr['type']) ? trim($attr['type']) : '';
				if ($label === '') {
					continue;
				}
				$val = isset($posted_val[$pv]) ? trim($posted_val[$pv]) : '';
				if ($val === '') {
					$valid = 0;
					$error .= 'Please select all options for "' . htmlspecialchars($label) . '"<br>';
				}
				$pv++;
			}

			if ($valid == 1) {
				$parts = array();
				$pv = 0;
				foreach ($vars_def as $attr) {
					$label = isset($attr['type']) ? trim($attr['type']) : '';
					if ($label === '') {
						continue;
					}
					$val = isset($posted_val[$pv]) ? trim($posted_val[$pv]) : '';
					$parts[] = $label . ': ' . $val;
					$pv++;
				}
				$variation_summary = implode('; ', $parts);
			}
		}

		if ($check_captcha['captcha_contact'] == 'Show') {
			$r_serial = $this->input->post('r_serial', TRUE);
			$captcha_input = $this->input->post('captcha_input', TRUE);

			if ($captcha_input == '') {
				$valid = 0;
				$error .= 'Captcha is required<br>';
			} else {
				$aa = $this->Model_contact->get_particular_captcha($r_serial);
				if ($captcha_input != $aa['captcha_result']) {
					$valid = 0;
					$error .= 'Incorrect captcha<br>';
				}
			}
		}

		if ($valid == 1) {
			$to = env_or('CONTACT_EMAIL', pk($data['setting'], 'receive_email_to'));
			if ($to === '') {
				$to = pk($data['setting'], 'receive_email_to');
			}

			$product_url = site_url('product/' . rawurlencode($p['slug']));
			$email_data = array(
				'name' => $name,
				'email' => $email,
				'phone' => $phone,
				'message' => $message,
				'product_name' => pk($p, 'name'),
				'category_name' => pk($p, 'category_name'),
				'variation_summary' => $variation_summary,
				'product_url' => $product_url,
			);
			$msg = $this->load->view('email/catalog_inquiry', $email_data, TRUE);

			if ($data['setting']['smtp_active'] == 'Yes') {
				if ($data['setting']['smtp_ssl'] == 'Yes') {
					$config = array(
						'protocol' => 'smtp',
						'smtp_crypto' => 'ssl',
						'smtp_host' => $data['setting']['smtp_host'],
						'smtp_port' => $data['setting']['smtp_port'],
						'smtp_user' => $data['setting']['smtp_username'],
						'smtp_pass' => $data['setting']['smtp_password'],
						'mailtype' => 'html',
						'charset' => 'utf-8',
					);
				} else {
					$config = array(
						'protocol' => 'smtp',
						'smtp_host' => $data['setting']['smtp_host'],
						'smtp_port' => $data['setting']['smtp_port'],
						'smtp_user' => $data['setting']['smtp_username'],
						'smtp_pass' => $data['setting']['smtp_password'],
						'mailtype' => 'html',
						'charset' => 'utf-8',
					);
				}
				$this->load->library('email', $config);
			} else {
				$this->load->library('email');
			}

			$this->email->from(pk($data['setting'], 'send_email_from'), pk($data['setting'], 'website_name'));
			$this->email->to($to);
			$this->email->reply_to($email, $name);
			$this->email->subject('Product inquiry: ' . pk($p, 'name'));
			$this->email->message($msg);
			$this->email->send();

			$this->session->set_flashdata('success', 'Thank you. Your inquiry has been sent.');
			redirect($product_url);
		}

		$this->session->set_flashdata('error', $error);
		redirect(site_url('product/' . rawurlencode($slug)));
	}
}
