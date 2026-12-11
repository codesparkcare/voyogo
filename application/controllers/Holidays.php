<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Holidays extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper(array('url', 'form'));
		$this->load->library('session');
	}

	public function index()
	{
		$this->load->model('Holiday_package_model');
		$data['title'] = "Voyogo - Holiday Packages & Exclusive Deals";
		$data['page_title'] = "Voyogo - Holiday Packages & Exclusive Deals";
		$data['active_page'] = "holidays";
		$data['packages'] = $this->Holiday_package_model->get_active_packages();
		$this->load->view('includes/header', $data);
		$this->load->view('holidays', $data);
		$this->load->view('includes/footer', $data);
	}

	public function package($slug = '')
	{
		$this->load->model('Holiday_package_model');
		$pkg = $this->Holiday_package_model->get_by_slug($slug);
		if (!$pkg) {
			show_404();
			return;
		}
		$data['title'] = $pkg->title . " - Voyogo Holidays";
		$data['page_title'] = $pkg->title . " - Voyogo Holidays";
		$data['active_page'] = "holidays";
		$data['pkg'] = $pkg;
		$data['related_packages'] = $this->Holiday_package_model->get_active_packages();
		$this->load->view('includes/header', $data);
		$this->load->view('holiday_package_detail', $data);
		$this->load->view('includes/footer', $data);
	}
}

