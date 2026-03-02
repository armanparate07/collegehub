<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // API side login/register ke models
        $this->load->model('api/Login_api_model', 'login_api');
        $this->load->model('api/Register_api_model', 'register_api');

        // Helpers & Libraries
        $this->load->helper(['api_response', 'api', 'auth', 'url', 'form']);
        $this->load->library(['form_validation', 'session', 'jwt_token']);
    }

    // =========================
    // LOGIN PAGE (WEB)
    // =========================
    public function login()
    {
        // Agar already logged in hai to home bhej do
        if ($this->session->userdata('user_id')) {
            redirect(base_url());
        }

        $this->load->view('templates/header');
        $this->load->view('auth/login');
        $this->load->view('templates/footer');
    }

    // =========================
    // LOGIN SUBMIT (WEB → API)
    // =========================
    public function do_login()
    {
        // Web form ki basic validation
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            // Agar form validation fail, login page wapas
            return $this->login();
        }

        // Safe input lo
        $email    = trim($this->input->post('email', TRUE));
        $password = $this->input->post('password');

        // Login_api_model se login verify karo
        $result = $this->login_api->validate_login($email, $password);

        if (!$result['status']) {
            // Agar email/password galat hai
            $this->session->set_flashdata('error', $result['error']);
            redirect('auth/login');
            return;
        }

        // Yahan aane ka matlab login success
        $user = $result['user'];

        // Session fixation attack avoid karne ke liye session regenerate
        $this->session->sess_regenerate(TRUE);

        // Web ke liye basic session data set karo
        $this->session->set_userdata([
            'user_id'   => $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'logged_in' => TRUE,
        ]);

        // ======== YAHAN TURANT JWT TOKEN GENERATE KARO ========
        $user_data = [
            'id'    => $user['id'],
            'email' => $user['email'],
            'role'  => $user['role'],
            'name'  => $user['name']
        ];

        $token = $this->jwt_token->generate_token($user_data);

        $this->session->set_userdata([
            'jwt_token' => $token,
            'token_exp' => time() + $this->jwt_token->get_expiry_time() // 20 minutes
        ]);
        // ======================================================

        $this->session->set_flashdata('success', 'Welcome back, ' . html_escape($user['name']) . '!');

        // Role ke hisaab se redirect
        if ($user['role'] === 'admin') {
            redirect('admin/dashboard');
        } else {
            redirect(base_url());
        }
    }

    // =========================
    // SIGNUP PAGE (WEB)
    // =========================
    public function signup()
    {
        if ($this->session->userdata('user_id')) {
            redirect(base_url());
        }

        $this->load->view('templates/header');
        $this->load->view('auth/signup');
        $this->load->view('templates/footer');
    }

    // =========================
    // SIGNUP SUBMIT (WEB → API)
    // =========================
    public function do_signup()
    {
        // Web form ki validation
        $this->form_validation->set_rules('name', 'Name', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            return $this->signup();
        }

        // Input tayyar karo Register_api_model ke liye
        $input = [
            'name'     => trim($this->input->post('name', TRUE)),
            'email'    => trim($this->input->post('email', TRUE)),
            'password' => $this->input->post('password')
        ];

        // API side model se user register karo
        $result = $this->register_api->register_user($input);

        if (!$result['status']) {
            // Agar email already use ho rahi ho ya koi aur error
            $this->session->set_flashdata('error', $result['error']);
            redirect('auth/signup');
            return;
        }

        // Registration ho gaya, ab naya user fetch karo login ke liye
        $user = $this->login_api->get_user_by_email($input['email']);
        if (!$user) {
            $this->session->set_flashdata('error', 'Registration OK, but login failed. Please login manually.');
            redirect('auth/login');
            return;
        }

        // Session regenerate + user session set
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata([
            'user_id'   => $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'logged_in' => TRUE,
        ]);

        // ======== SIGNUP KE TURANT BAAD BHI JWT TOKEN BANAAO ========
        $user_data = [
            'id'    => $user['id'],
            'email' => $user['email'],
            'role'  => $user['role'],
            'name'  => $user['name']
        ];

        $token = $this->jwt_token->generate_token($user_data);

        $this->session->set_userdata([
            'jwt_token' => $token,
            'token_exp' => time() + $this->jwt_token->get_expiry_time()
        ]);
        // ============================================================

        $this->session->set_flashdata(
            'success',
            'Account created successfully! Welcome, ' . html_escape($user['name']) . '!'
        );
        redirect(base_url());
    }

    // =========================
    // LOGOUT (WEB)
    // =========================
    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Logged out successfully!');
        redirect('auth/login');
    }
}
