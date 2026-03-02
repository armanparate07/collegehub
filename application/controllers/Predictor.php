<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Predictor extends Web_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Cutoff_model');
        $this->load->model('Exam_model');
    }

    public function index() {
        $data['exams'] = $this->Exam_model->get_all_exams();
        $this->load->view('templates/header', $data);
        $this->load->view('predictor/index', $data);
        $this->load->view('templates/footer');
    }

    public function check() {
        $exam_id  = (int)$this->input->post('exam_id');
        $score    = (float)$this->input->post('score');
        $category = $this->input->post('category', TRUE);
        $data['results']  = $this->Cutoff_model->get_eligible_colleges($exam_id, $score, $category);
        $data['exams']    = $this->Exam_model->get_all_exams();
        $data['score']    = $score;
        $data['exam_id']  = $exam_id;
        $data['category'] = $category;
        $this->load->view('templates/header', $data);
        $this->load->view('predictor/index', $data);
        $this->load->view('templates/footer');
    }
}