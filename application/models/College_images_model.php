<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class College_images_model extends CI_Model {
    private $table = 'college_images';

    public function get_by_college($college_id) {
        return $this->db->where('college_id', $college_id)
                        ->order_by('sort_order', 'ASC')
                        ->get($this->table)
                        ->result_array();
    }

    public function add_image($college_id, $image_path, $caption = '', $sort_order = 0) {
        $data = [
            'college_id'  => $college_id,
            'image_path'  => $image_path,
            'caption'     => $caption,
            'sort_order'  => $sort_order
        ];
        return $this->db->insert($this->table, $data);
    }

    public function delete_image($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}