<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users';

    public function get_user_by_email($email) {
        return $this->db
            ->where('email', $email)
            ->get($this->table)
            ->row_array();
    }

    public function get_user_by_id($id) {
        return $this->db
            ->where('id', (int) $id)
            ->get($this->table)
            ->row_array();
    }

    public function create_user($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update_user($id, $data) {
        return $this->db
            ->where('id', (int) $id)
            ->update($this->table, $data);
    }

    public function email_exists($email) {
        return $this->db
            ->where('email', $email)
            ->count_all_results($this->table) > 0;
    }
}