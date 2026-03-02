<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard Controller — JWT Protected
 * 
 * Kya karta hai: Dashboard data return karta hai
 * Kyun protected: Sirf logged-in users hi access kar sakte hain
 * Kaise: Api_Controller ka constructor JWT validate karta hai automatically
 * 
 * Agar token nahi diya ya invalid hai →
 *   MY_Controller automatically 401 JSON return karega
 *   Yahan koi code nahi chalega
 */
class Dashboard extends Api_Controller {

    public function __construct() {
        parent::__construct(); // ← Yahan JWT validate ho jaata hai automatically

        $this->load->model('api/User_api_model', 'user_api');
        $this->load->model('api/College_api_model', 'college_api');
        $this->load->helper('api_response');
    }

    // GET: /api/dashboard/users
    // JWT required — valid token chahiye
    // Admin only — sirf admin access kar sakta hai
    public function users() {

        // Admin check — student token se yeh nahi chalega
        $this->require_admin();

        list($page, $limit, $offset) = get_pagination($this, 20, 100);

        $users       = $this->user_api->get_users_paginated($limit, $offset);
        $total_users = $this->user_api->count_users();
        $total_pages = $limit > 0 ? ceil($total_users / $limit) : 0;

        return api_success($this, [
            'status'  => 'success',
            'message' => 'Users fetched successfully',
            // $this->jwt_user mein current logged-in user ka data hai
            'requested_by' => $this->jwt_user['email'],
            'data' => [
                'users'       => $users,
                'total_users' => (int) $total_users,
                'page'        => (int) $page,
                'limit'       => (int) $limit,
                'total_pages' => (int) $total_pages
            ]
        ], 200);
    }

    // GET: /api/dashboard/colleges
    // JWT required — student aur admin dono access kar sakte hain
    public function colleges() {

        // Koi role restriction nahi — sab logged-in users dekh sakte hain
        list($page, $limit, $offset) = get_pagination($this, 10, 100);

        $colleges      = $this->college_api->get_verified_colleges_paginated($limit, $offset);
        $total_results = $this->college_api->count_verified_colleges();
        $total_pages   = $limit > 0 ? ceil($total_results / $limit) : 0;

        return api_success($this, [
            'status'  => 'success',
            'message' => 'Colleges fetched successfully',
            'data' => [
                'colleges'      => $colleges,
                'total_results' => (int) $total_results,
                'page'          => (int) $page,
                'limit'         => (int) $limit,
                'total_pages'   => (int) $total_pages
            ]
        ], 200);
    }

    // GET: /api/dashboard/search?keyword=eng
    public function search() {

        $keyword = $this->input->get('keyword', TRUE);
        $keyword = $keyword ? trim($keyword) : '';

        if (strlen($keyword) < 2) {
            return api_error($this, 400, 'Keyword must be at least 2 characters.');
        }

        list($page, $limit, $offset) = get_pagination($this, 10, 100);

        $colleges      = $this->college_api->search_colleges($keyword, $limit, $offset);
        $total_results = $this->college_api->count_search_results($keyword);
        $total_pages   = $limit > 0 ? ceil($total_results / $limit) : 0;

        return api_success($this, [
            'status'  => 'success',
            'message' => 'Search completed successfully',
            'data' => [
                'colleges'      => $colleges,
                'total_results' => (int) $total_results,
                'page'          => (int) $page,
                'limit'         => (int) $limit,
                'total_pages'   => (int) $total_pages,
                'keyword'       => $keyword
            ]
        ], 200);
    }
}
