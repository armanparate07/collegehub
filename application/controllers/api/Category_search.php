<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * API: Category-wise colleges
 * GET /api/category-colleges?category=ENGINEERING&page=1&limit=10
 */
class Category_search extends Api_Controller
{
    public function __construct()
    {
        parent::__construct(); // JWT validate
        $this->load->model('College_model');
        $this->load->helper('api_response');
    }

    public function by_category()
    {
        $category = $this->input->get('category', TRUE);
        $category = $category ? trim($category) : '';

        if ($category === '') {
            return api_error($this, 400, 'Category is required.');
        }

        $page  = (int)$this->input->get('page');
        $limit = (int)$this->input->get('limit');

        $page  = $page  > 0 ? $page  : 1;
        $limit = $limit > 0 ? $limit : 10;
        if ($limit > 100) $limit = 100;

        $offset = ($page - 1) * $limit;

        $colleges      = $this->College_model->get_verified_by_category($category, $limit, $offset);
        $total_results = $this->College_model->count_verified_by_category($category);
        $total_pages   = $limit > 0 ? ceil($total_results / $limit) : 0;

        return api_success($this, [
            'status'  => 'success',
            'message' => 'Colleges fetched successfully.',
            'data'    => [
                'colleges'      => $colleges,
                'total_results' => (int)$total_results,
                'page'          => (int)$page,
                'limit'         => (int)$limit,
                'total_pages'   => (int)$total_pages,
                'category'      => $category
            ]
        ], 200);
    }
}
