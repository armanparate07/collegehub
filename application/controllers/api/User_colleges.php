<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * API: User-wise colleges
 * GET /api/user-colleges?user_id=1&page=1&limit=3
 * JWT required
 */
class User_colleges extends Api_Controller
{
    public function __construct()
    {
        parent::__construct(); // JWT validate
        $this->load->model('College_model');
        $this->load->helper('api_response');
    }

    public function index()
    {
        // Optional: allow only same user or admin
        $request_user_id = (int)$this->input->get('user_id');
        if ($request_user_id <= 0) {
            return api_error($this, 400, 'User ID is required.');
        }

        // Example restriction: only that user or admin can see
        if ($this->jwt_user['role'] !== 'admin' && (int)$this->jwt_user['id'] !== $request_user_id) {
            return api_error($this, 403, 'You are not allowed to view these colleges.');
        }

        $page  = (int)$this->input->get('page');
        $limit = (int)$this->input->get('limit');

        $page  = $page  > 0 ? $page  : 1;
        $limit = $limit > 0 ? $limit : 3;
        if ($limit > 100) $limit = 100;

        $offset = ($page - 1) * $limit;

        $colleges      = $this->College_model->get_user_colleges_paginated($request_user_id, $limit, $offset);
        $total_results = $this->College_model->count_colleges_by_user($request_user_id);
        $total_pages   = $limit > 0 ? ceil($total_results / $limit) : 0;

        return api_success($this, [
            'status'  => 'success',
            'message' => 'User colleges fetched successfully.',
            'data'    => [
                'colleges'      => $colleges,
                'total_results' => (int)$total_results,
                'page'          => (int)$page,
                'limit'         => (int)$limit,
                'total_pages'   => (int)$total_pages,
                'user_id'       => $request_user_id
            ]
        ], 200);
    }
}
