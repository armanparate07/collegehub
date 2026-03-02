<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register_api_model extends CI_Model
{
    private $table = 'users';

    public function register_user($data)
    {
        $name     = trim($data['name']);
        $email    = trim($data['email']);
        $password = $data['password'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['status' => FALSE, 'error' => 'Invalid email format.'];
        }

        $exists = $this->db
            ->where('email', $email)
            ->get($this->table)
            ->row_array();

        if ($exists) {
            return ['status' => FALSE, 'error' => 'Email already registered.'];
        }

        $insertData = [
            'name'       => $name,
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_BCRYPT),
            'role'       => 'student',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert($this->table, $insertData);

        if ($this->db->affected_rows() > 0) {
            return ['status' => TRUE];
        }

        return ['status' => FALSE, 'error' => 'Failed to register user.'];
    }
}
