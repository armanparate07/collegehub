<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * API: Create Post (College)
 * POST /api/create-post
 */
class Create_post extends Api_Controller
{
    public function __construct()
    {
        parent::__construct(); // JWT validate, $this->jwt_user set
        $this->load->model('College_model');
        $this->load->helper('api_response');
    }

    public function create()
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            return api_error($this, 400, 'Invalid JSON payload.');
        }

        if (empty($input['name']) || strlen(trim($input['name'])) < 3) {
            return api_error($this, 400, 'College name is required (min 3 characters).');
        }
        if (empty($input['city']) || empty($input['state']) || empty($input['category'])) {
            return api_error($this, 400, 'City, State and Category are required.');
        }

        $data = [
            'name'          => trim($input['name']),
            'city'          => trim($input['city']),
            'state'         => trim($input['state']),
            'category'      => trim($input['category']),
            'branches'      => isset($input['branches'])      ? trim($input['branches'])      : null,
            'fees'          => isset($input['fees'])          ? trim($input['fees'])          : null,
            'placement'     => isset($input['placement'])     ? trim($input['placement'])     : null,
            'rating'        => isset($input['rating'])        ? trim($input['rating'])        : null,
            'state_rank'    => isset($input['state_rank'])    ? trim($input['state_rank'])    : null,
            'national_rank' => isset($input['national_rank']) ? trim($input['national_rank']) : null,
            'posted_by'     => (int)$this->jwt_user['id'],
            'is_verified'   => 0,
            'created_at'    => date('Y-m-d H:i:s')
        ];

        $inserted = $this->College_model->insert_college($data);

        if (!$inserted) {
            return api_error($this, 500, 'Failed to create college.');
        }

        return api_success($this, [
            'status'  => 'success',
            'message' => 'College created successfully, pending admin verification.'
        ], 201);
    }
}
