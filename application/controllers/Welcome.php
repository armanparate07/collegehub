<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('College_model');
    }

    // Home page - ONLY 3 colleges
    public function index() {
        // ✅ FIXED: Only 3 featured colleges
        $data['featured_colleges'] = $this->College_model->get_featured_colleges(3);
        
        $this->load->view('templates/header');
        $this->load->view('home/index', $data);
        $this->load->view('templates/footer');
    }
}