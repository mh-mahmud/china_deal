<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Web_controller extends CI_Controller {
	function __construct(){
		parent::__construct();
		$this->load->helper('url');
	}


	public function index() {
		$data = array();
		$this->load->view("web/home", $data);
	}

	public function about() {
		$data = array();
		$this->load->view("web/about", $data);
	}

	public function policy() {
		$data = array();
		$this->load->view("web/policy", $data);
	}

	public function projects() {
		$data = array();
		$this->load->view("web/projects", $data);
	}

	public function contact() {
		$data = array();
		$this->load->view("web/contact", $data);
	}

	public function trading_tools() {
		$data = array();
		$this->load->view("web/projects", $data);
	}

}