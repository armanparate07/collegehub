<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class College_api_model extends CI_Model
{
    private $table = 'colleges';

    public function get_verified_colleges_paginated($limit, $offset)
    {
        return $this->db
            ->select('colleges.*')
            ->from($this->table)
            ->where('is_verified', 1)
            ->order_by('rating', 'DESC')
            ->limit($limit, $offset)
            ->get()
            ->result_array();
    }

    public function count_verified_colleges()
    {
        return $this->db
            ->from($this->table)
            ->where('is_verified', 1)
            ->count_all_results();
    }

    public function search_colleges($keyword, $limit, $offset)
    {
        $this->db->select('colleges.*')
                 ->from($this->table)
                 ->where('is_verified', 1)
                 ->group_start()
                    ->like('name', $keyword)
                    ->or_like('city', $keyword)
                    ->or_like('state', $keyword)
                    ->or_like('category', $keyword)
                 ->group_end()
                 ->order_by('rating', 'DESC')
                 ->limit($limit, $offset);

        return $this->db->get()->result_array();
    }

    public function count_search_results($keyword)
    {
        $this->db->from($this->table)
                 ->where('is_verified', 1)
                 ->group_start()
                    ->like('name', $keyword)
                    ->or_like('city', $keyword)
                    ->or_like('state', $keyword)
                    ->or_like('category', $keyword)
                 ->group_end();

        return $this->db->count_all_results();
    }
}
