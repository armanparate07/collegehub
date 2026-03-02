<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Course_model extends CI_Model {
    private $table = 'courses';

    public function get_by_college($college_id) {
        return $this->db->where('college_id', $college_id)
                        ->get($this->table)
                        ->result_array();
    }

    public function insert_course($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update_course($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete_course($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}