<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wishlist_model extends CI_Model {
    private $table = 'wishlist';

    public function add($user_id, $college_id) {
        $data = [
            'user_id'    => $user_id,
            'college_id' => $college_id
        ];
        return $this->db->insert($this->table, $data);
    }

    public function remove($user_id, $college_id) {
        return $this->db->where('user_id', $user_id)
                        ->where('college_id', $college_id)
                        ->delete($this->table);
    }

    public function is_wishlisted($user_id, $college_id) {
        return $this->db->where('user_id', $user_id)
                        ->where('college_id', $college_id)
                        ->count_all_results($this->table) > 0;
    }

    public function get_user_wishlist($user_id) {
        return $this->db->select('wishlist.*, colleges.name, colleges.city, colleges.state, colleges.rating, colleges.image')
                        ->from($this->table)
                        ->join('colleges', 'colleges.id = wishlist.college_id')
                        ->where('wishlist.user_id', $user_id)
                        ->order_by('wishlist.created_at', 'DESC')
                        ->get()
                        ->result_array();
    }
}