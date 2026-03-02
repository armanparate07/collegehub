<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * admin_only
 * 
 * Kya karta hai:
 *   - Check karta hai ki user logged-in hai aur role = admin hai
 *   - Saath me JWT token ki validity bhi check karega
 */
function admin_only()
{
    $ci =& get_instance();
    $ci->load->library(['session', 'jwt_token']);

    if (
        !$ci->session->userdata('logged_in') ||
        $ci->session->userdata('role') !== 'admin'
    ) {
        redirect('admin/login');
        exit;
    }

    _check_jwt_for_web($ci);
}

/**
 * user_only
 * 
 * Kya karta hai:
 *   - Normal logged-in user check
 *   - JWT validity bhi verify
 */
function user_only()
{
    $ci =& get_instance();
    $ci->load->library(['session', 'jwt_token']);

    if (
        !$ci->session->userdata('logged_in') ||
        !$ci->session->userdata('user_id')
    ) {
        redirect('auth/login');
        exit;
    }

    _check_jwt_for_web($ci);
}

/**
 * PRIVATE: _check_jwt_for_web
 * 
 * Kya karta hai:
 *   - Session me stored JWT token ki expiry/time check
 *   - Agar expire ho gaya to logout + login pe redirect
 */
function _check_jwt_for_web($ci)
{
    $token     = $ci->session->userdata('jwt_token');
    $token_exp = (int) $ci->session->userdata('token_exp');

    // Token ya expiry missing ho
    if (!$token || !$token_exp) {
        $ci->session->sess_destroy();
        $ci->session->set_flashdata('error', 'Session expired. Please login again.');
        redirect('auth/login');
        exit;
    }

    // Time based quick check
    if (time() > $token_exp) {
        $ci->session->sess_destroy();
        $ci->session->set_flashdata('error', 'Session expired. Please login again.');
        redirect('auth/login');
        exit;
    }

    // JWT structurally bhi sahi hai ya nahi
    $result = $ci->jwt_token->validate_token($token);

    if (!$result['valid']) {
        $ci->session->sess_destroy();
        $ci->session->set_flashdata('error', $result['error'] ?: 'Session expired. Please login again.');
        redirect('auth/login');
        exit;
    }
}
