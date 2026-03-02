<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends Web_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        $this->load->model('User_model');
    }

    public function index() {
        $user_id = (int)$this->session->userdata('user_id');
        $data['user'] = $this->User_model->get_user_by_id($user_id);
        $this->load->view('templates/header', $data);
        $this->load->view('profile/index', $data);
        $this->load->view('templates/footer');
    }

    public function update() {
        $user_id = (int)$this->session->userdata('user_id');
        $data = [
            'name'  => $this->input->post('name', TRUE),
            'phone' => $this->input->post('phone', TRUE),
            'city'  => $this->input->post('city', TRUE),
            'state' => $this->input->post('state', TRUE),
        ];

        if (!empty($_FILES['profile_pic']['name'])) {
            $this->load->library('upload');
            $config['upload_path']   = './assets/uploads/profiles/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['encrypt_name']  = TRUE;
            $this->upload->initialize($config);
            if ($this->upload->do_upload('profile_pic')) {
                $data['profile_pic'] = $this->upload->data('file_name');
            }
        }

        $this->User_model->update_user($user_id, $data);
        $this->session->set_userdata('name', $data['name']);
        $this->session->set_flashdata('success', 'Profile updated!');
        redirect('profile');
    }
}