<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Timetable_model extends CI_Model {
    private $table = 'timetables';

    public function save($user_id, $title, $data) {
        $insert = [
            'user_id' => $user_id,
            'title'   => $title,
            'data'    => json_encode($data)
        ];
        return $this->db->insert($this->table, $insert);
    }

    public function get_user_timetables($user_id) {
        return $this->db->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->get($this->table)
                        ->result_array();
    }
}