<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Comment_model extends CI_Model {

    private $table = 'comments';

    public function get_comments_by_college($college_id) {
        return $this->db
            ->select('comments.*, users.name as user_name')
            ->from($this->table)
            ->join('users', 'users.id = comments.user_id', 'left')
            ->where('comments.college_id', (int) $college_id)
            ->order_by('comments.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_comment_by_id($id) {
        return $this->db
            ->where('id', (int) $id)
            ->get($this->table)
            ->row_array();
    }

    public function insert_comment($data) {
        return $this->db->insert($this->table, $data);
    }

    public function delete_comment($id) {
        return $this->db
            ->where('id', (int) $id)
            ->delete($this->table);
    }

    public function count_comments_by_college($college_id) {
        return $this->db
            ->where('college_id', (int) $college_id)
            ->count_all_results($this->table);
    }
}