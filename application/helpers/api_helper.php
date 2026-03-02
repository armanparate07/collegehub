<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * get_or_create_token
 *
 * Ye purani functionality ke liye rakho (jahan reuse chahiye ho to).
 * Abhi hum Create Post / Category ke liye force_new_token use karenge.
 */
if (!function_exists('get_or_create_token')) {
    function get_or_create_token()
    {
        $CI =& get_instance();
        $CI->load->library(['session', 'jwt_token']);

        $token     = $CI->session->userdata('jwt_token');
        $token_exp = (int) $CI->session->userdata('token_exp');

        if ($token && $token_exp > time()) {
            return $token;
        }

        $user_id = $CI->session->userdata('user_id');
        $email   = $CI->session->userdata('email');
        $role    = $CI->session->userdata('role');
        $name    = $CI->session->userdata('name');

        if (!$user_id) {
            return NULL;
        }

        $user_data = [
            'id'    => $user_id,
            'email' => $email,
            'role'  => $role,
            'name'  => $name
        ];

        $new_token = $CI->jwt_token->generate_token($user_data);

        $CI->session->set_userdata([
            'jwt_token' => $new_token,
            'token_exp' => time() + $CI->jwt_token->get_expiry_time()
        ]);

        return $new_token;
    }
}

/**
 * force_new_token
 *
 * Har call pe BILKUL NAYA token generate karega.
 * Isko Create Post / Category listing ke liye use karenge.
 */
if (!function_exists('force_new_token')) {
    function force_new_token()
    {
        $CI =& get_instance();
        $CI->load->library(['session', 'jwt_token']);

        $user_id = $CI->session->userdata('user_id');
        $email   = $CI->session->userdata('email');
        $role    = $CI->session->userdata('role');
        $name    = $CI->session->userdata('name');

        if (!$user_id) {
            return NULL; // Not logged in
        }

        $user_data = [
            'id'    => $user_id,
            'email' => $email,
            'role'  => $role,
            'name'  => $name
        ];

        $new_token = $CI->jwt_token->generate_token($user_data);

        $CI->session->set_userdata([
            'jwt_token' => $new_token,
            'token_exp' => time() + $CI->jwt_token->get_expiry_time()
        ]);

        return $new_token;
    }
}

/**
 * callApi
 *
 * Web se backend API ko call karega.
 * Yahan hum assume kar rahe hain ke token (old ya fresh) session me padha hua hai.
 */
if (!function_exists('callApi')) {
    function callApi($apiLink, $post_data = NULL, $method = 'POST')
    {
        $CI =& get_instance();
        $CI->load->helper('url');
        $CI->load->library('session');

        $curl = curl_init();

        // Session se latest token lo (chahe get_or_create_token se ho ya force_new_token se)
        $token = $CI->session->userdata('jwt_token');

        $headers = [
            'Content-Type: application/json'
        ];

        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $url = base_url() . $apiLink;

        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ];

        if ($post_data !== NULL) {
            $options[CURLOPT_POSTFIELDS] = $post_data;
        }

        curl_setopt_array($curl, $options);

        $response = curl_exec($curl);
        $err      = curl_error($curl);
        curl_close($curl);

        if ($err) {
            log_message('error', '[api_helper] callApi cURL error: ' . $err . ' | Link: ' . $apiLink);
            return NULL;
        }

        return json_decode($response, true);
    }
}
