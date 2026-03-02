<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exams extends Web_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Exam_model');
    }

    public function index() {
        $data['exams'] = $this->Exam_model->get_all_exams();
        $this->load->view('templates/header', $data);
        $this->load->view('exams/index', $data);
        $this->load->view('templates/footer');
    }

    public function detail($slug) {
        $data['exam'] = $this->Exam_model->get_by_slug($slug);
        if (!$data['exam']) show_404();
        $this->load->view('templates/header', $data);
        $this->load->view('exams/detail', $data);
        $this->load->view('templates/footer');
    }
}