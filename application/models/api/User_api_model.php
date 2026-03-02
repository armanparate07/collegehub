<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_api_model extends CI_Model
{
    private $table = 'users';

    public function get_users_paginated($limit, $offset)
    {
        return $this->db
            ->select('id, name, email, role, created_at')
            ->from($this->table)
            ->order_by('created_at', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->result_array();
    }

    public function count_users()
    {
        return $this->db
            ->from($this->table)
            ->count_all_results();
    }
}
