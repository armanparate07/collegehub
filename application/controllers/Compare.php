<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Compare extends Web_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('College_model');
    }

    public function index() {
        $data['all_colleges'] = $this->College_model->get_all_for_compare();
        $data['colleges']     = [];

        // Support both ?college1=X&college2=Y (new) and ?ids=1,2 (old)
        $c1 = (int)$this->input->get('college1');
        $c2 = (int)$this->input->get('college2');

        // Fallback: old ?ids= format
        if (!$c1 && !$c2) {
            $ids      = $this->input->get('ids', TRUE);
            $id_array = array_slice(array_filter(explode(',', $ids ?? '')), 0, 2);
            if (count($id_array) >= 1) $c1 = (int)$id_array[0];
            if (count($id_array) >= 2) $c2 = (int)$id_array[1];
        }

        if ($c1 > 0) {
            $col = $this->College_model->get_college_by_id($c1);
            if ($col) $data['colleges'][] = $col;
        }
        if ($c2 > 0 && $c2 !== $c1) {
            $col = $this->College_model->get_college_by_id($c2);
            if ($col) $data['colleges'][] = $col;
        }

        $this->load->view('templates/header', $data);
        $this->load->view('colleges/compare', $data);
        $this->load->view('templates/footer');
    }
}