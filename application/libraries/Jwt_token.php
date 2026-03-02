<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use Firebase\JWT\BeforeValidException;

class Jwt_token {

    private $CI;
    private $secret_key;
    private $algorithm   = 'HS256';
    private $expiry_time;

    public function __construct()
    {
        $this->CI =& get_instance();

        // Config se secret & expiry lo
        $this->secret_key  = $this->CI->config->item('jwt_secret');
        $this->expiry_time = (int) $this->CI->config->item('jwt_token_ttl');

        if (empty($this->secret_key)) {
            log_message('error', '[Jwt_token] jwt_secret config missing');
        }
        if (empty($this->expiry_time)) {
            $this->expiry_time = 1200; // default 20 min
        }
    }

    // -------------- Token generate --------------
    public function generate_token(array $user_data)
    {
        $issued_at = time();
        $expire    = $issued_at + $this->expiry_time;

        $payload = [
            'iss'  => base_url(),
            'aud'  => base_url(),
            'iat'  => $issued_at,
            'exp'  => $expire,
            'data' => [
                'id'    => (int) $user_data['id'],
                'email' => $user_data['email'],
                'role'  => $user_data['role'],
                'name'  => $user_data['name']
            ]
        ];

        return JWT::encode($payload, $this->secret_key, $this->algorithm);
    }

    // -------------- Token validate --------------
    public function validate_token($token)
    {
        if (empty($token)) {
            return [
                'valid' => FALSE,
                'data'  => NULL,
                'error' => 'Token not provided.',
                'code'  => 401
            ];
        }

        try {
            $decoded = JWT::decode($token, new Key($this->secret_key, $this->algorithm));
            $payload = (array) $decoded;
            $payload['data'] = (array) $payload['data'];

            return [
                'valid' => TRUE,
                'data'  => $payload['data'],
                'error' => NULL,
                'code'  => 200
            ];

        } catch (ExpiredException $e) {
            return [
                'valid' => FALSE,
                'data'  => NULL,
                'error' => 'Token expired. Please login again.',
                'code'  => 401
            ];
        } catch (SignatureInvalidException $e) {
            return [
                'valid' => FALSE,
                'data'  => NULL,
                'error' => 'Invalid token signature.',
                'code'  => 401
            ];
        } catch (BeforeValidException $e) {
            return [
                'valid' => FALSE,
                'data'  => NULL,
                'error' => 'Token not yet valid.',
                'code'  => 401
            ];
        } catch (Exception $e) {
            return [
                'valid' => FALSE,
                'data'  => NULL,
                'error' => 'Invalid token.',
                'code'  => 401
            ];
        }
    }

    // -------------- Header se token nikaalo --------------
    public function extract_token_from_header()
    {
        $auth = $this->CI->input->get_request_header('Authorization', TRUE);
        if ($auth && preg_match('/Bearer\s(\S+)/', $auth, $m)) {
            return $m[1];
        }
        return NULL;
    }

    public function get_expiry_time()
    {
        return $this->expiry_time;
    }

    public function get_expiry_datetime()
    {
        return date('Y-m-d H:i:s', time() + $this->expiry_time);
    }
}
