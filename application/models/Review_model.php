<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review_model extends CI_Model {
    private $table = 'reviews';

    public function get_approved_reviews($college_id) {
        return $this->db->select('reviews.*, users.name as user_name')
            ->from($this->table)
            ->join('users', 'users.id = reviews.user_id', 'left')
            ->where('reviews.college_id', $college_id)
            ->where('reviews.is_approved', 1)
            ->order_by('reviews.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function insert_review($data) {
        return $this->db->insert($this->table, $data);
    }

    public function get_avg_rating($college_id) {
        $row = $this->db->select_avg('rating')
            ->where('college_id', $college_id)
            ->where('is_approved', 1)
            ->get($this->table)
            ->row_array();
        return round($row['rating'] ?? 0, 1);
    }

    public function get_pending_reviews() {
        return $this->db->select('reviews.*, users.name, colleges.name as college_name')
            ->from($this->table)
            ->join('users', 'users.id = reviews.user_id')
            ->join('colleges', 'colleges.id = reviews.college_id')
            ->where('reviews.is_approved', 0)
            ->get()
            ->result_array();
    }

    public function approve($id) {
        return $this->db->where('id', $id)->update($this->table, ['is_approved' => 1]);
    }

    public function delete_review($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}