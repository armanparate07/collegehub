<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('api_success')) {
    function api_success($CI, $data = [], $status_code = 200)
    {
        $CI->output
            ->set_status_header($status_code)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}

if (!function_exists('api_error')) {
    function api_error($CI, $status_code = 400, $message = 'Something went wrong')
    {
        $CI->output
            ->set_status_header($status_code)
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => 'error',
                'message' => $message
            ]));
    }
}

if (!function_exists('get_pagination')) {
    function get_pagination($CI, $default_limit = 10, $max_limit = 100)
    {
        $page  = (int) $CI->input->get('page');
        $limit = (int) $CI->input->get('limit');

        $page  = $page > 0 ? $page : 1;
        $limit = $limit > 0 ? $limit : $default_limit;
        if ($limit > $max_limit) $limit = $max_limit;

        $offset = ($page - 1) * $limit;

        return [$page, $limit, $offset];
    }
}
