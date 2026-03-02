<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exam_model extends CI_Model {
    private $table = 'exams';

    // Used on public pages — only active exams
    public function get_all_exams() {
        return $this->db->where('is_active', 1)
                        ->order_by('name', 'ASC')
                        ->get($this->table)
                        ->result_array();
    }

    // Used in admin panel — all exams including inactive
    public function get_all_exams_admin() {
        return $this->db->order_by('name', 'ASC')
                        ->get($this->table)
                        ->result_array();
    }

    public function get_by_slug($slug) {
        return $this->db->where('slug', $slug)
                        ->get($this->table)
                        ->row_array();
    }

    public function insert_exam($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update_exam($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete_exam($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}