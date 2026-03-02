<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_api_model extends CI_Model
{
    // Yeh private property hi har query me use hogi
    private $table = 'users';

    // WITH password (sirf internal use)
    private function get_user_with_password($email)
    {
        // Yahan FROM table ko explicit rakha hai taaki "No tables used" na aaye
        return $this->db
            ->from($this->table)          // FROM `users`
            ->where('email', $email)
            ->get()
            ->row_array();
    }

    // WITHOUT password (public data)
    public function get_user_by_email($email)
    {
        return $this->db
            ->select('id, name, email, role, created_at')
            ->from($this->table)
            ->where('email', $email)
            ->get()
            ->row_array();
    }

    public function validate_login($email, $password)
    {
        // IMPORTANT: yahin se hamesha model ka hi $this->table use hoga
        $user = $this->get_user_with_password($email);

        if (!$user) {
            return ['status' => FALSE, 'error' => 'Invalid email or password.'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['status' => FALSE, 'error' => 'Invalid email or password.'];
        }

        unset($user['password']);

        return ['status' => TRUE, 'user' => $user];
    }
}
