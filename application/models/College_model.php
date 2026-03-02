<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class College_model extends CI_Model {

    private $table = 'colleges';

    /**
     * FIX: get_featured_colleges now uses the is_featured flag that admin controls.
     * Falls back to highest-rated verified colleges if none are marked featured.
     */
    public function get_featured_colleges($limit = 3) {
        // First try: admin-selected featured colleges
        $featured = $this->db
            ->select('colleges.*')
            ->where('is_verified', 1)
            ->where('is_featured', 1)
            ->order_by('rating', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result_array();

        if (!empty($featured)) return $featured;

        // Fallback: top rated verified colleges
        return $this->db
            ->select('colleges.*')
            ->where('is_verified', 1)
            ->order_by('rating', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result_array();
    }

    public function get_verified_colleges($limit, $offset) {
        return $this->db
            ->select('colleges.*')
            ->where('is_verified', 1)
            ->order_by('rating', 'DESC')
            ->limit($limit, $offset)
            ->get($this->table)
            ->result_array();
    }

    public function count_verified_colleges() {
        return $this->db
            ->where('is_verified', 1)
            ->count_all_results($this->table);
    }

    public function get_verified_by_category($category, $limit, $offset) {
        return $this->db
            ->select('colleges.*')
            ->where('is_verified', 1)
            ->where('category', $category)
            ->order_by('rating', 'DESC')
            ->limit($limit, $offset)
            ->get($this->table)
            ->result_array();
    }

    public function count_verified_by_category($category) {
        return $this->db
            ->where('is_verified', 1)
            ->where('category', $category)
            ->count_all_results($this->table);
    }

    public function search_colleges($keyword, $limit, $offset) {
        $this->db->select('colleges.*');
        $this->db->where('is_verified', 1);
        $this->db->group_start();
        $this->db->like('name', $keyword);
        $this->db->or_like('city', $keyword);
        $this->db->or_like('state', $keyword);
        $this->db->or_like('category', $keyword);
        $this->db->group_end();
        $this->db->order_by('rating', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get($this->table)->result_array();
    }

    public function count_search_results($keyword) {
        $this->db->where('is_verified', 1);
        $this->db->group_start();
        $this->db->like('name', $keyword);
        $this->db->or_like('city', $keyword);
        $this->db->or_like('state', $keyword);
        $this->db->or_like('category', $keyword);
        $this->db->group_end();
        return $this->db->count_all_results($this->table);
    }

    public function get_college_by_id($id) {
        return $this->db
            ->select('colleges.*')
            ->where('id', (int)$id)
            ->get($this->table)
            ->row_array();
    }

    public function get_college_by_slug($slug) {
        return $this->db
            ->select('colleges.*')
            ->where('slug', $slug)
            ->get($this->table)
            ->row_array();
    }

    public function insert_college($data) {
        // Auto-generate slug if not provided
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = $this->_make_slug($data['name']);
        }
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_college($id, $data) {
        // Regenerate slug if name changed
        if (!empty($data['name']) && empty($data['slug'])) {
            $data['slug'] = $this->_make_slug($data['name']);
        }
        return $this->db->where('id', (int)$id)->update($this->table, $data);
    }

    public function delete_college($id) {
        return $this->db->where('id', (int)$id)->delete($this->table);
    }

    public function get_all_colleges_with_user() {
        return $this->db
            ->select('colleges.*, users.name AS posted_by_name')
            ->from($this->table)
            ->join('users', 'users.id = colleges.posted_by', 'left')
            ->order_by('colleges.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function count_all_colleges() {
        return $this->db->count_all($this->table);
    }

    public function count_pending_colleges() {
        return $this->db->where('is_verified', 0)->count_all_results($this->table);
    }

    public function get_pending_colleges() {
        return $this->db
            ->select('colleges.*, users.name AS posted_by_name')
            ->from($this->table)
            ->join('users', 'users.id = colleges.posted_by', 'left')
            ->where('colleges.is_verified', 0)
            ->order_by('colleges.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_all_for_compare() {
        return $this->db
            ->select('id, name, city, state, category, rating')
            ->where('is_verified', 1)
            ->order_by('name', 'ASC')
            ->get($this->table)
            ->result_array();
    }

    public function get_colleges_for_compare($ids) {
        return $this->db
            ->select('colleges.*')
            ->where_in('id', $ids)
            ->get($this->table)
            ->result_array();
    }

    public function get_colleges_by_user($user_id, $limit = 10) {
        return $this->db
            ->select('colleges.*')
            ->where('posted_by', (int)$user_id)
            ->order_by('created_at', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result_array();
    }

    public function get_user_colleges_paginated($user_id, $limit, $offset) {
        return $this->db
            ->select('colleges.*')
            ->where('posted_by', (int)$user_id)
            ->order_by('created_at', 'DESC')
            ->limit($limit, $offset)
            ->get($this->table)
            ->result_array();
    }

    public function count_colleges_by_user($user_id) {
        return $this->db->where('posted_by', (int)$user_id)->count_all_results($this->table);
    }

    // ── Private helpers ──────────────────────────────────────────
    private function _make_slug($name) {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
        // Ensure uniqueness
        $original = $slug; $i = 1;
        while ($this->db->where('slug', $slug)->count_all_results($this->table) > 0) {
            $slug = $original . '-' . $i++;
        }
        return $slug;
    }
}