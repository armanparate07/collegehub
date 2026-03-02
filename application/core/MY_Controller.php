<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller — Base Controller for CollegeHub
 * 
 * Kya karta hai:
 *   - CI_Controller ko extend karta hai
 *   - Do types ke controllers hain:
 *     1. Web_Controller  → Normal web pages (no JWT needed)
 *     2. Api_Controller  → API endpoints (JWT required)
 * 
 * Kyun MY_Controller:
 *   - CodeIgniter 3 automatically is file ko load karta hai
 *   - Sab controllers yahan se extend karenge
 *   - Ek jagah pe auth logic rakhne se DRY principle follow hota hai
 */

// =============================================
// WEB CONTROLLER — Normal pages ke liye
// =============================================
/**
 * Web controllers isko extend karte hain
 * JWT nahi chahiye — session-based auth use hoti hai
 */
class Web_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Web ke liye kuch common setup karna ho toh yahan karo
        // Jaise: $this->load->helper('common');
        log_message('debug', '[Web_Controller] Loaded: ' . get_class($this));
    }
}

// =============================================
// API CONTROLLER — JWT protected endpoints ke liye
// =============================================
/**
 * Saare application/controllers/api/ wale controllers isko extend karte hain
 * 
 * Kaise kaam karta hai:
 *   1. Constructor mein JWT library load hoti hai
 *   2. Header se token extract hota hai
 *   3. Token validate hota hai
 *   4. Invalid/expired → JSON error response
 *   5. Valid → $this->jwt_user mein user data available
 * 
 * Exceptions (JWT check skip):
 *   - Login controller index() — naya token lene ke liye
 *   - Register controller index() — naya user banana ke liye
 */
class Api_Controller extends CI_Controller {

    // Yahan validated user ka data store hoga
    // Kisi bhi child controller mein $this->jwt_user se access karo
    protected $jwt_user = NULL;

    // Yeh routes JWT check se exempt hain (login/register)
    // Format: 'ControllerClass::method'
    protected $exempt_routes = [
        'Login::index',
        'Register::index',
        'Register::test',  // test route bhi exempt
    ];

    public function __construct() {
        parent::__construct();

        // JWT library load karo
        $this->load->library('jwt_token');

        // api_response helper load karo
        $this->load->helper('api_response');

        // Current controller aur method determine karo
        $controller = get_class($this);
        $method     = $this->router->fetch_method();
        $route_key  = $controller . '::' . $method;

        log_message('debug', '[Api_Controller] Request: ' . $route_key);

        // Exempt routes skip karo — login/register ko JWT nahi chahiye
        if (in_array($route_key, $this->exempt_routes)) {
            log_message('debug', '[Api_Controller] Exempt route — JWT check skipped');
            return;
        }

        // ===== JWT VALIDATION START =====

        // Header se token extract karo
        $token = $this->jwt_token->extract_token_from_header();

        // Token nahi mila toh 401 return karo
        if (!$token) {
            $this->_send_unauthorized('Authorization token required. Send: Authorization: Bearer <token>');
            return;
        }

        // Token validate karo
        $result = $this->jwt_token->validate_token($token);

        if (!$result['valid']) {
            // Token invalid ya expired — proper error bhejo
            $this->_send_unauthorized($result['error']);
            return;
        }

        // ✅ Token valid hai — user data store karo
        $this->jwt_user = $result['data'];

        log_message('debug', '[Api_Controller] JWT valid. User ID: ' . $this->jwt_user['id']);
    }

    // =============================================
    // HELPER: Admin check — sirf admin access kare
    // =============================================
    /**
     * Kisi bhi API method ke shuru mein call karo admin-only endpoints pe
     * Usage: $this->require_admin();
     */
    protected function require_admin() {
        if (!$this->jwt_user || $this->jwt_user['role'] !== 'admin') {
            $this->_send_forbidden('Admin access required.');
        }
    }

    // =============================================
    // PRIVATE: Unauthorized response
    // =============================================
    private function _send_unauthorized($message = 'Unauthorized') {
        $this->output
            ->set_status_header(401)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => 'error',
                'code'    => 401,
                'message' => $message
            ]));

        // Execution rok do — aage code mat chale
        exit;
    }

    // =============================================
    // PRIVATE: Forbidden response
    // =============================================
    private function _send_forbidden($message = 'Forbidden') {
        $this->output
            ->set_status_header(403)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => 'error',
                'code'    => 403,
                'message' => $message
            ]));

        exit;
    }
}
