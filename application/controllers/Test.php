<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller
{
    public function index()
    {
        $this->load->model('Test_model');
        echo $this->Test_model->ping();
    }
}
