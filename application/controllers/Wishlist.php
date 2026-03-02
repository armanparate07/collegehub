<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wishlist extends Web_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        $this->load->model('Wishlist_model');
        $this->load->model('College_model');
    }

    public function index() {
        $user_id = (int)$this->session->userdata('user_id');
        $data['wishlist'] = $this->Wishlist_model->get_user_wishlist($user_id);
        $this->load->view('templates/header', $data);
        $this->load->view('wishlist/index', $data);
        $this->load->view('templates/footer');
    }

    public function add($college_id) {
        $user_id = (int)$this->session->userdata('user_id');
        $college_id = (int)$college_id;
        $this->Wishlist_model->add($user_id, $college_id);
        $this->session->set_flashdata('success', 'College added to wishlist!');
        redirect($_SERVER['HTTP_REFERER'] ?? 'colleges');
    }

    public function remove($college_id) {
        $user_id = (int)$this->session->userdata('user_id');
        $college_id = (int)$college_id;
        $this->Wishlist_model->remove($user_id, $college_id);
        $this->session->set_flashdata('success', 'College removed from wishlist!');
        redirect($_SERVER['HTTP_REFERER'] ?? 'wishlist');
    }
}