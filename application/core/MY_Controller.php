<?php
if (! defined('BASEPATH')) exit('No direct script access allowed');
class MY_Controller extends CI_Controller
{
    function __construct ()
    {
        parent::__construct();
        
		$this->load->model('Model_lang');

	    if (!isset($_SESSION['sess_lang_id'])) {
		    $lang = $this->Model_lang->get_default_language_id();
		    if (!empty($lang) && !empty($lang['lang_id'])) {
		        $_SESSION['sess_lang_id'] = $lang['lang_id'];
		        $_SESSION['sess_layout_direction'] = isset($lang['layout_direction']) ? $lang['layout_direction'] : 'LTR';
		    } else {
		        $_SESSION['sess_lang_id'] = 1;
		        $_SESSION['sess_layout_direction'] = 'LTR';
		    }
		} else {
		    // Session may still reference a language removed from tbl_lang (e.g. admin deleted it).
		    $lang_row = $this->Model_lang->get_direction_by_lang_id($_SESSION['sess_lang_id']);
		    if (empty($lang_row)) {
		        $lang = $this->Model_lang->get_default_language_id();
		        if (!empty($lang) && !empty($lang['lang_id'])) {
		            $_SESSION['sess_lang_id'] = $lang['lang_id'];
		            $_SESSION['sess_layout_direction'] = isset($lang['layout_direction']) ? $lang['layout_direction'] : 'LTR';
		        } else {
		            $_SESSION['sess_lang_id'] = 1;
		            $_SESSION['sess_layout_direction'] = 'LTR';
		        }
		    } elseif (!isset($_SESSION['sess_layout_direction'])) {
		        $_SESSION['sess_layout_direction'] = isset($lang_row['layout_direction']) ? $lang_row['layout_direction'] : 'LTR';
		    }
		}

	    $detail_arr = $this->Model_lang->get_detail_by_language_id($_SESSION['sess_lang_id']);
	    if (is_array($detail_arr)) {
	        foreach ($detail_arr as $row) {
	            if (!empty($row['lang_string']) && !defined($row['lang_string'])) {
	                define($row['lang_string'], isset($row['lang_string_value']) ? $row['lang_string_value'] : '');
	            }
	        }
	    }

    }
}