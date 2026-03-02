<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Login Controller
 * 
 * Kya karta hai: User email/password se login karke JWT token generate karta hai
 * Kyun Api_Controller: JWT validation automatic hogi (exempt hai login route)
 * Exempt: Haan — MY_Controller mein 'Login::index' exempt list mein hai
 */
class Login extends Api_Controller {

    public function __construct() {
        parent::__construct();
        // Login_api_model load karo — validate_login() use karega
        $this->load->model('api/Login_api_model', 'login_api');
        $this->load->helper('api_response');
    }

    // POST: /api/login
    // JWT exempt hai — token nahi chahiye yahan
    public function index() {

        // JSON body parse karo
        $input = json_decode(file_get_contents('php://input'), true);

        // Required fields check karo
        if (!$input || empty($input['email']) || empty($input['password'])) {
            return api_error($this, 400, 'email and password are required.');
        }

        // Email format validate karo
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            return api_error($this, 400, 'Invalid email format.');
        }

        // Model se login validate karo
        // validate_login() → password_verify() use karta hai internally
        $result = $this->login_api->validate_login(
            trim($input['email']),
            $input['password']
        );

        // Login fail
        if (!$result['status']) {
            return api_error($this, 401, $result['error']);
        }

        // ✅ Login success — JWT token generate karo
        $user  = $result['user'];
        $token = $this->jwt_token->generate_token($user);

        // Success response — token ke saath
        return api_success($this, [
            'status'     => 'success',
            'message'    => 'Login successful.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_in' => $this->jwt_token->get_expiry_time(),     // 3600 seconds
            'expires_at' => $this->jwt_token->get_expiry_datetime(), // Human readable
            'user'       => $user
        ], 200);
    }
}
