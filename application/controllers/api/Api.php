<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * ========================================
 * CollegeHub REST API Controller
 * ========================================
 * Reference pattern se banaya gaya hai
 * JWT library use kar rahe hain (Firebase JWT)
 * 
 * Installation:
 * composer require firebase/php-jwt
 * 
 * Endpoints:
 * 1. POST /api/generate-token     - Token generate karo (clientId + clientSecret se)
 * 2. POST /api/login              - User login with token
 * 3. GET  /api/search-college     - College search karo
 * 4. GET  /api/user-list          - All users ki list (Admin only)
 * 5. PUT  /api/update-password    - Password update karo
 */

// Firebase JWT library autoloaded via Composer (global autoload enabled in config.php)
use \Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Api extends CI_Controller {

    // ========================================
    // FIXED CLIENT CREDENTIALS
    // IMPORTANT: Replace these with your own secure strings.
    // ========================================
    
    // Student/Normal user ke liye credentials
    private $expectedClientId = "your-client-id-here";           // <-- CHANGE THIS
    private $expectedClientSecret = "your-client-secret-here";   // <-- CHANGE THIS

    // Admin user ke liye alag credentials
    private $expectedAdminClientId = "your-admin-client-id-here";      // <-- CHANGE THIS
    private $expectedAdminClientSecret = "your-admin-client-secret-here"; // <-- CHANGE THIS

    // Token expiry time: 20 minutes (1200 seconds)
    private $token_expiry = 1200;

    public function __construct() {
        parent::__construct();
        
        // Models load karo
        $this->load->model('User_model');
        $this->load->model('College_model');
        
        // Helpers load karo
        $this->load->helper('url_helper');
        $this->load->helper('security');
    }

    // ========================================
    // 1. GENERATE JWT TOKEN
    // ========================================
    /**
     * Token generate karo using clientId aur clientSecret
     * 
     * Method: POST
     * Endpoint: /api/generate-token
     * 
     * Request Body (JSON):
     * {
     *     "clientId": "your-client-id-here",
     *     "clientSecret": "your-client-secret-here"
     * }
     * 
     * Response (Success):
     * {
     *     "status": "success",
     *     "token": "eyJ0eXAiOiJKV1QiLC...",
     *     "client_type": "student",
     *     "expires_in": 1200,
     *     "expires_at": "2026-02-16 15:30:00",
     *     "message": "Token generated successfully"
     * }
     * 
     * Response (Error):
     * {
     *     "status": "error",
     *     "message": "Invalid client credentials."
     * }
     */
    public function generateJwtToken() {
        try {

            // JSON input lo
            $input = json_decode(file_get_contents('php://input'), true);

            // ClientId aur ClientSecret extract karo
            $clientId = isset($input['clientId']) ? $input['clientId'] : '';
            $clientSecret = isset($input['clientSecret']) ? $input['clientSecret'] : '';

            // Validation: Empty check
            if (empty($clientId) || empty($clientSecret)) {

                $response = array(
                    'status' => 'error',
                    'message' => 'clientId and clientSecret are required.'
                );

                return $this->output
                    ->set_status_header(400)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // Client type determine karo
            $client_type = null;
            $secret_to_use = null;

            // Student client credentials
            if ($clientId === $this->expectedClientId &&
                $clientSecret === $this->expectedClientSecret) {

                $client_type = 'student';
                $secret_to_use = $this->expectedClientSecret;
            }

            // Admin client credentials
            elseif ($clientId === $this->expectedAdminClientId &&
                    $clientSecret === $this->expectedAdminClientSecret) {

                $client_type = 'admin';
                $secret_to_use = $this->expectedAdminClientSecret;
            }

            // Invalid credentials
            if (!$client_type) {

                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid client credentials.'
                );

                return $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // JWT payload
            $issuedAt = time();
            $expirationTime = $issuedAt + $this->token_expiry;

            $payload = array(
                "iss" => $clientId,
                "iat" => $issuedAt,
                "exp" => $expirationTime,
                "client_type" => $client_type
            );

            // JWT encode
            $token = JWT::encode($payload, $secret_to_use, 'HS256');

            // Success response
            $response = array(
                'status' => 'success',
                'token' => $token,
                'client_type' => $client_type,
                'expires_in' => $this->token_expiry,
                'expires_at' => date('Y-m-d H:i:s', $expirationTime),
                'message' => 'Token generated successfully'
            );

            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode($response));

        } catch (Exception $e) {

            $response = array(
                'status' => 'error',
                'message' => 'Token generation failed: ' . $e->getMessage()
            );

            return $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
        }
    }

    // ========================================
    // 2. LOGIN API
    // ========================================
    /**
     * User login with token authentication
     * 
     * Method: POST
     * Endpoint: /api/login
     * 
     * Headers:
     * Authorization: Bearer {token}
     * 
     * Request Body (JSON):
     * {
     *     "email": "admin@collegehub.com",
     *     "password": "password"
     * }
     * 
     * Response (Success):
     * {
     *     "status": "success",
     *     "message": "Login successfully.",
     *     "user_id": 1,
     *     "user": {
     *         "id": 1,
     *         "name": "Admin User",
     *         "email": "admin@collegehub.com",
     *         "role": "admin"
     *     }
     * }
     */
    public function login() {
        try {

            // Authorization header se token lo
            $token = $this->input->get_request_header('Authorization');

            // Token format validate karo
            if (!$token || strpos($token, 'Bearer ') !== 0) {

                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid token format.'
                );

                return $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // "Bearer " remove karo
            $token = str_replace('Bearer ', '', $token);

            // Token decode
            $decodedToken = null;

            try {
                // Student secret
                $decodedToken = JWT::decode($token, new Key($this->expectedClientSecret, 'HS256'));
            } catch (Exception $e) {

                try {
                    // Admin secret
                    $decodedToken = JWT::decode($token, new Key($this->expectedAdminClientSecret, 'HS256'));
                } catch (Exception $e2) {

                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid token.'
                    );

                    return $this->output
                        ->set_status_header(401)
                        ->set_content_type('application/json')
                        ->set_output(json_encode($response));
                }
            }

            // JSON input lo
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data || !isset($data['email']) || !isset($data['password'])) {

                $response = array(
                    'status' => 'error',
                    'message' => 'Missing email or password.'
                );

                return $this->output
                    ->set_status_header(400)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            $email = $data['email'];
            $password = $data['password'];

            // User fetch
            $user = $this->User_model->get_user_by_email($email);

            if (!$user) {

                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid Email or Password.'
                );

                return $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // Password verify
            if (!password_verify($password, $user['password'])) {

                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid Email or Password.'
                );

                return $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // Remove password
            unset($user['password']);

            $response = array(
                'status' => 'success',
                'message' => 'Login successfully.',
                'user_id' => $user['id'],
                'user' => $user
            );

            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode($response));

        } catch (Exception $e) {

            $response = array(
                'status' => 'error',
                'message' => 'Login failed: ' . $e->getMessage()
            );

            return $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
        }
    }

    // ========================================
    // 3. SEARCH COLLEGE
    // ========================================
    /**
     * College search karo by keyword with pagination
     * 
     * Method: GET
     * Endpoint: /api/search-college?keyword=engineering&page=1&limit=10
     * 
     * Headers:
     * Authorization: Bearer {token}
     * 
     * Query Parameters:
     * - keyword (required): Search term (minimum 2 characters)
     * - page (optional): Page number (default: 1)
     * - limit (optional): Results per page (default: 10, max: 100)
     * 
     * Response (Success):
     * {
     *     "status": "success",
     *     "message": "Search completed successfully",
     *     "data": {
     *         "colleges": [...],
     *         "total_results": 50,
     *         "page": 1,
     *         "limit": 10,
     *         "total_pages": 5,
     *         "keyword": "engineering"
     *     }
     * }
     */
    public function search_college() {
        try {

            // Authorization header se token lo
            $token = $this->input->get_request_header('Authorization');

            if (!$token || strpos($token, 'Bearer ') !== 0) {

                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid token format.'
                );

                return $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // "Bearer " remove karo
            $token = str_replace('Bearer ', '', $token);

            // Token decode
            $decodedToken = null;

            try {
                // Student secret
                $decodedToken = JWT::decode($token, new Key($this->expectedClientSecret, 'HS256'));
            } catch (Exception $e) {

                try {
                    // Admin secret
                    $decodedToken = JWT::decode($token, new Key($this->expectedAdminClientSecret, 'HS256'));
                } catch (Exception $e2) {

                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid token.'
                    );

                    return $this->output
                        ->set_status_header(401)
                        ->set_content_type('application/json')
                        ->set_output(json_encode($response));
                }
            }

            // Query parameters
            $keyword = $this->input->get('keyword', TRUE);
            $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
            $limit = $this->input->get('limit') ? (int)$this->input->get('limit') : 10;

            // Keyword validation
            if (empty($keyword) || strlen($keyword) < 2) {

                $response = array(
                    'status' => 'error',
                    'message' => 'Keyword required (min 2 characters)'
                );

                return $this->output
                    ->set_status_header(400)
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // Page & limit validation
            if ($page < 1) $page = 1;
            if ($limit < 1) $limit = 10;
            if ($limit > 100) $limit = 100;

            $offset = ($page - 1) * $limit;

            // Data fetch
            $colleges = $this->College_model->search_colleges($keyword, $limit, $offset);
            $total_results = $this->College_model->count_search_results($keyword);

            $total_pages = $limit > 0 ? ceil($total_results / $limit) : 0;

            $response = array(
                'status' => 'success',
                'message' => 'Search completed successfully',
                'data' => array(
                    'colleges' => $colleges ? $colleges : array(),
                    'total_results' => (int)$total_results,
                    'page' => (int)$page,
                    'limit' => (int)$limit,
                    'total_pages' => (int)$total_pages,
                    'keyword' => $keyword
                )
            );

            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode($response));

        } catch (Exception $e) {

            $response = array(
                'status' => 'error',
                'message' => 'Search failed: ' . $e->getMessage()
            );

            return $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
        }
    }

    // ========================================
    // 4. USER LIST (Admin Only)
    // ========================================
    /**
     * All users ki list fetch karo
     * Sirf Admin access kar sakta hai is endpoint ko
     * 
     * Method: GET
     * Endpoint: /api/user-list?page=1&limit=20
     * 
     * Headers:
     * Authorization: Bearer {admin_token}
     * 
     * Query Parameters:
     * - page (optional): Page number (default: 1)
     * - limit (optional): Results per page (default: 20, max: 100)
     * 
     * Response (Success):
     * {
     *     "status": "success",
     *     "message": "Users fetched successfully",
     *     "data": {
     *         "users": [...],
     *         "total_users": 100,
     *         "page": 1,
     *         "limit": 20,
     *         "total_pages": 5
     *     }
     * }
     */
    public function user_list() {
        try {

            // ==============================
            // 1. Authorization Header Check
            // ==============================
            $authHeader = $this->input->get_request_header('Authorization', TRUE);

            if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
                return $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'message' => 'Authorization token required.'
                    ]));
            }

            $token = trim($matches[1]);

            // ==============================
            // 2. Decode Token (ADMIN ONLY)
            // ==============================
            try {
                $decodedToken = JWT::decode(
                    $token,
                    new Key($this->expectedAdminClientSecret, 'HS256')
                );
            } catch (Exception $e) {
                return $this->output
                    ->set_status_header(401)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'message' => 'Invalid or expired token. Admin access required.'
                    ]));
            }

            // ==============================
            // 3. Role Check
            // ==============================
            if (!isset($decodedToken->client_type) || $decodedToken->client_type !== 'admin') {
                return $this->output
                    ->set_status_header(403)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'message' => 'Forbidden. Admin access required.'
                    ]));
            }

            // ==============================
            // 4. Pagination Parameters
            // ==============================
            $page  = (int) $this->input->get('page');
            $limit = (int) $this->input->get('limit');

            $page  = ($page > 0) ? $page : 1;
            $limit = ($limit > 0 && $limit <= 100) ? $limit : 20;

            $offset = ($page - 1) * $limit;

            // ==============================
            // 5. Fetch Users (Exclude Password)
            // ==============================
            $this->db->select('id, name, email, role, created_at');
            $this->db->order_by('created_at', 'DESC');
            $this->db->limit($limit, $offset);

            $users = $this->db->get('users')->result_array();
            $total_users = $this->db->count_all('users');

            $total_pages = ($total_users > 0) ? ceil($total_users / $limit) : 1;

            // ==============================
            // 6. Success Response
            // ==============================
            return $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => 'success',
                    'message' => 'Users fetched successfully',
                    'data' => [
                        'users' => $users,
                        'total_users' => $total_users,
                        'page' => $page,
                        'limit' => $limit,
                        'total_pages' => $total_pages
                    ]
                ]));

        } catch (Exception $e) {

            return $this->output
                ->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => 'error',
                    'message' => 'Failed to fetch users.'
                ]));
        }
    }

    // ========================================
    // 5. UPDATE PASSWORD
    // ========================================
    /**
     * User ka password update karo
     * 
     * Method: PUT
     * Endpoint: /api/update-password
     * 
     * Headers:
     * Authorization: Bearer {token}
     * 
     * Request Body (JSON):
     * {
     *     "user_id": 1,
     *     "old_password": "oldpass123",
     *     "new_password": "newpass456"
     * }
     * 
     * Response (Success):
     * {
     *     "status": "success",
     *     "message": "Password updated successfully"
     * }
     */
    public function update_password() {
        try {
            // Authorization header se token lo
            $token = $this->input->get_request_header('Authorization');
            
            // Token format validate karo
            if (!$token || strpos($token, 'Bearer ') !== 0) {
                $response = array(
                    'status' => 'error', 
                    'message' => 'Invalid token format.'
                );
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // "Bearer " prefix remove karo
            $token = str_replace('Bearer ', '', $token);

            // Token decode karo (student ya admin dono kar sakte hain)
            $decodedToken = null;
            try {
                // Student secret se try karo
                $decodedToken = JWT::decode($token, new Key($this->expectedClientSecret, 'HS256'));
            } catch (Exception $e) {
                // Admin secret se try karo
                try {
                    $decodedToken = JWT::decode($token, new Key($this->expectedAdminClientSecret, 'HS256'));
                } catch (Exception $e2) {
                    // Dono fail ho gaye
                    $response = array(
                        'status' => 'error', 
                        'message' => 'Invalid token.'
                    );
                    return $this->output
                        ->set_content_type('application/json')
                        ->set_output(json_encode($response));
                }
            }

            // JSON input data lo
            $data = json_decode(file_get_contents('php://input'), true);

            // Validate required fields
            if (!$data || !isset($data['user_id']) || 
                !isset($data['old_password']) || !isset($data['new_password'])) {
                $response = array(
                    'status' => 'error', 
                    'message' => 'user_id, old_password and new_password are required.'
                );
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            $user_id = (int)$data['user_id'];
            $old_password = $data['old_password'];
            $new_password = $data['new_password'];

            // New password minimum length check (at least 6 characters)
            if (strlen($new_password) < 6) {
                $response = array(
                    'status' => 'error', 
                    'message' => 'New password must be at least 6 characters.'
                );
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // Database se user fetch karo
            $user = $this->User_model->get_user_by_id($user_id);

            // User exist karta hai ya nahi
            if (!$user) {
                $response = array(
                    'status' => 'error', 
                    'message' => 'User not found.'
                );
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // Old password verify karo
            if (!password_verify($old_password, $user['password'])) {
                $response = array(
                    'status' => 'error', 
                    'message' => 'Old password is incorrect.'
                );
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // Check karo ki new password old password se same toh nahi
            if (password_verify($new_password, $user['password'])) {
                $response = array(
                    'status' => 'error', 
                    'message' => 'New password cannot be the same as the old password.'
                );
                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            // New password hash karo using BCrypt
            $new_password_hash = password_hash($new_password, PASSWORD_BCRYPT);

            // Database mein update karo
            $updated = $this->User_model->update_user($user_id, array(
                'password' => $new_password_hash
            ));

            // Check karo ki update successful hua ya nahi
            if ($updated) {
                $response = array(
                    'status' => 'success', 
                    'message' => 'Password updated successfully'
                );
            } else {
                $response = array(
                    'status' => 'error', 
                    'message' => 'Failed to update password'
                );
            }

        } catch (Exception $e) {
            // Error handling
            $response = array(
                'status' => 'error', 
                'message' => 'Password update failed: ' . $e->getMessage()
            );
        }

        // JSON response send karo
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
}