<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Register Controller
 * 
 * Kya karta hai: Naya user register karta hai aur seedha JWT token deta hai
 * Kyun seedha token: User ko register ke baad alag login nahi karna padega
 * Exempt: Haan — 'Register::index' exempt list mein hai
 */
class Register extends Api_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('api/Register_api_model', 'register_api');
        $this->load->model('api/Login_api_model', 'login_api');
        $this->load->helper('api_response');
    }

    // POST: /api/register
    // JWT exempt hai — naya user hai, uske paas token kahan se hoga!
    public function index() {

        // JSON body parse karo
        $input = json_decode(file_get_contents('php://input'), true);

        // Required fields check
        if (!$input || empty($input['name']) || 
            empty($input['email']) || empty($input['password'])) {
            return api_error($this, 400, 'name, email and password are required.');
        }

        // Email format check
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            return api_error($this, 400, 'Invalid email format.');
        }

        // Password minimum length check
        if (strlen($input['password']) < 6) {
            return api_error($this, 400, 'Password must be at least 6 characters.');
        }

        // Model se register karo
        // register_user() internally: email check, password_hash, db insert
        $result = $this->register_api->register_user($input);

        // Registration fail
        if (!$result['status']) {
            return api_error($this, 400, $result['error']);
        }

        // ✅ Register success — ab user ka data fetch karo token ke liye
        $user = $this->login_api->get_user_by_email(trim($input['email']));

        // Agar kisi wajah se user fetch na ho
        if (!$user) {
            return api_error($this, 500, 'Registration successful but failed to fetch user.');
        }

        // JWT token generate karo — user ko seedha logged-in feel
        $token = $this->jwt_token->generate_token($user);

        return api_success($this, [
            'status'     => 'success',
            'message'    => 'Registration successful.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => $this->jwt_token->get_expiry_time(),
            'expires_at' => $this->jwt_token->get_expiry_datetime(),
            'user'       => $user
        ], 201);
    }

    // GET: /api/register/test — exempt route for testing
    public function test() {
        return api_success($this, [
            'status'  => 'success',
            'message' => 'API is working!'
        ], 200);
    }
}
