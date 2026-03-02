<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends Web_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('College_model');
        $this->load->model('User_model');
        $this->load->model('Review_model');
        $this->load->model('Exam_model');
        $this->load->library('form_validation');
        $this->load->helper('auth');

        $method = $this->router->fetch_method();
        if (!in_array($method, ['login', 'do_login'])) {
            admin_only();
        }
    }

    public function login() {
        $this->load->view('admin/login');
    }

    public function do_login() {
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password');

        $admin = $this->db
            ->where('email', $email)
            ->where('role', 'admin')
            ->get('users')
            ->row_array();

        if ($admin && password_verify($password, $admin['password'])) {
            $this->session->set_userdata([
                'user_id'   => $admin['id'],
                'role'      => 'admin',
                'name'      => $admin['name'],
                'logged_in' => TRUE
            ]);
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Invalid admin credentials');
            redirect('admin/login');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('admin/login');
    }

    public function dashboard() {
        $data['total_colleges']    = $this->College_model->count_all_colleges();
        $data['verified_colleges'] = $this->College_model->count_verified_colleges();
        $data['pending_colleges']  = $this->College_model->count_pending_colleges();
        $data['pending_list']      = $this->College_model->get_pending_colleges();

        $this->load->view('templates/header');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    // =====================================================================
    // COLLEGES
    // =====================================================================
    public function add_college() {
        $this->load->view('templates/header');
        $this->load->view('admin/add_college');
        $this->load->view('templates/footer');
    }

    public function insert_college() {
        $data = [
            'name'             => $this->input->post('name', TRUE),
            'city'             => $this->input->post('city', TRUE),
            'state'            => $this->input->post('state', TRUE),
            'category'         => $this->input->post('category', TRUE),
            'branches'         => $this->input->post('branches', TRUE),
            'fees'             => $this->input->post('fees'),
            'rating'           => $this->input->post('rating'),
            'placement'        => $this->input->post('placement', TRUE),
            'state_rank'       => $this->input->post('state_rank') ?: NULL,
            'national_rank'    => $this->input->post('national_rank') ?: NULL,
            'description'      => $this->input->post('description', TRUE),
            'established_year' => $this->input->post('established_year') ?: NULL,
            'accreditation'    => $this->input->post('accreditation', TRUE),
            'affiliation'      => $this->input->post('affiliation', TRUE),
            'website'          => $this->input->post('website', TRUE),
            'phone'            => $this->input->post('phone', TRUE),
            'email'            => $this->input->post('email', TRUE),
            'address'          => $this->input->post('address', TRUE),
            'hostel'           => (int)$this->input->post('hostel'),
            'highest_package'  => $this->input->post('highest_package') ?: NULL,
            'avg_package'      => $this->input->post('avg_package') ?: NULL,
            'top_recruiters'   => $this->input->post('top_recruiters', TRUE),
            'is_featured'      => (int)$this->input->post('is_featured'),
            'is_verified'      => (int)$this->input->post('is_verified') ?: 1,
            'posted_by'        => $this->session->userdata('user_id'),
            'created_at'       => date('Y-m-d H:i:s'),
        ];

        // Handle image upload
        if (!empty($_FILES['college_image']['name'])) {
            $img = $this->_upload_image('college_image', './assets/uploads/colleges/');
            if ($img) $data['image'] = $img;
        }

        $this->College_model->insert_college($data);
        $this->session->set_flashdata('success', 'College added successfully!');
        redirect('admin/colleges');
    }

    public function edit_college($id) {
        $data['college'] = $this->College_model->get_college_by_id((int)$id);
        if (!$data['college']) show_404();
        $this->load->view('templates/header');
        $this->load->view('admin/edit_college', $data);
        $this->load->view('templates/footer');
    }

    /**
     * FIX: update_college now reads a hidden _redirect field to stay on the
     * same page (college detail page) when called from the inline edit panels,
     * and falls back to admin/colleges when called from the full edit form.
     */
    public function update_college($id) {
        $id = (int)$id;

        // Only validate name when coming from the full edit form
        $redirect_to = $this->input->post('_redirect') ?: base_url('admin/colleges');

        $data = $this->input->post(NULL, TRUE);

        // Strip internal fields that must not go into the DB
        unset($data['csrf_test_name'], $data['_redirect']);

        // Handle image upload — FIX: use correct upload path and clear old image
        if (!empty($_FILES['college_image']['name'])) {
            $img = $this->_upload_image('college_image', './assets/uploads/colleges/');
            if ($img) {
                // Delete old image file to avoid orphaned files
                $old = $this->College_model->get_college_by_id($id);
                if (!empty($old['image'])) {
                    $old_path = './assets/uploads/colleges/' . $old['image'];
                    if (file_exists($old_path)) @unlink($old_path);
                }
                $data['image'] = $img;
            }
        }

        // Remove blank numeric fields so they don't overwrite good data with 0
        foreach (['fees','rating','state_rank','national_rank','highest_package','avg_package','hostel','is_featured','is_verified','established_year'] as $f) {
            if (isset($data[$f]) && $data[$f] === '') {
                $data[$f] = NULL;
            }
        }

        $this->College_model->update_college($id, $data);
        $this->session->set_flashdata('success', 'College updated successfully!');

        // FIX: redirect back to the page the edit was triggered from
        redirect($redirect_to);
    }

    /**
     * NEW: Toggle a college's featured status (shown on home page)
     */
    public function toggle_featured($id) {
        $id      = (int)$id;
        $college = $this->College_model->get_college_by_id($id);
        if (!$college) show_404();

        $new = $college['is_featured'] ? 0 : 1;
        $this->College_model->update_college($id, ['is_featured' => $new]);
        $this->session->set_flashdata('success', $new ? 'College added to homepage!' : 'College removed from homepage.');
        redirect($this->input->server('HTTP_REFERER') ?: 'admin/colleges');
    }

    public function verify_college($id) {
        $this->College_model->update_college((int)$id, ['is_verified' => 1]);
        $this->session->set_flashdata('success', 'College verified successfully');
        redirect('admin/dashboard');
    }

    public function delete_college($id) {
        $this->College_model->delete_college((int)$id);
        $this->session->set_flashdata('success', 'College deleted');
        redirect('admin/colleges');
    }

    public function export_colleges() {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=college_list.xls");

        $colleges = $this->db
            ->where('is_verified', 1)
            ->order_by('rating', 'DESC')
            ->get('colleges')
            ->result_array();

        echo "Name\tCity\tState\tCategory\tRating\tState Rank\tNational Rank\n";
        foreach ($colleges as $c) {
            echo html_escape($c['name'])          . "\t";
            echo html_escape($c['city'])          . "\t";
            echo html_escape($c['state'])         . "\t";
            echo html_escape($c['category'])      . "\t";
            echo html_escape($c['rating'])        . "\t";
            echo html_escape($c['state_rank'])    . "\t";
            echo html_escape($c['national_rank']) . "\n";
        }
        exit;
    }

    public function colleges() {
        $data['colleges'] = $this->College_model->get_all_colleges_with_user();
        $this->load->view('templates/header');
        $this->load->view('admin/colleges', $data);
        $this->load->view('templates/footer');
    }

    // =====================================================================
    // USERS
    // =====================================================================
    public function users() {
        $data['users'] = $this->db->get('users')->result_array();
        $this->load->view('templates/header');
        $this->load->view('admin/users', $data);
        $this->load->view('templates/footer');
    }

    public function toggle_user($id) {
        $this->load->model('User_model');
        $user = $this->User_model->get_user_by_id((int)$id);
        if ($user) {
            $new_status = $user['is_active'] ? 0 : 1;
            $this->User_model->update_user((int)$id, ['is_active' => $new_status]);
        }
        redirect('admin/users');
    }

    // =====================================================================
    // REVIEWS
    // =====================================================================
    public function reviews() {
        $this->load->model('Review_model');
        $data['reviews'] = $this->Review_model->get_pending_reviews();
        $this->load->view('templates/header');
        $this->load->view('admin/reviews', $data);
        $this->load->view('templates/footer');
    }

    public function approve_review($id) {
        $this->load->model('Review_model');
        $this->Review_model->approve((int)$id);
        $this->session->set_flashdata('success', 'Review approved!');
        redirect('admin/reviews');
    }

    public function delete_review($id) {
        $this->load->model('Review_model');
        $this->db->where('id', (int)$id)->delete('reviews');
        $this->session->set_flashdata('success', 'Review deleted.');
        redirect('admin/reviews');
    }

    // =====================================================================
    // EXAMS
    // =====================================================================
    public function exams() {
        $this->load->model('Exam_model');
        $data['exams'] = $this->Exam_model->get_all_exams_admin();
        $this->load->view('templates/header');
        $this->load->view('admin/exams', $data);
        $this->load->view('templates/footer');
    }

    public function insert_exam() {
        $data = [
            'name'            => $this->input->post('name', TRUE),
            'slug'            => $this->input->post('slug', TRUE),
            'full_name'       => $this->input->post('full_name', TRUE),
            'conducting_body' => $this->input->post('conducting_body', TRUE),
            'exam_level'      => $this->input->post('exam_level', TRUE),
            'exam_mode'       => $this->input->post('exam_mode', TRUE),
            'frequency'       => $this->input->post('frequency', TRUE),
            'official_url'    => $this->input->post('official_url', TRUE),
            'overview'        => $this->input->post('overview', TRUE),
            'eligibility'     => $this->input->post('eligibility', TRUE),
            'pattern'         => $this->input->post('pattern', TRUE),
            'syllabus'        => $this->input->post('syllabus', TRUE),
            'important_dates' => $this->input->post('important_dates', TRUE),
            'is_active'       => (int)$this->input->post('is_active'),
        ];

        if (!empty($_FILES['exam_image']['name'])) {
            $img = $this->_upload_image('exam_image', './assets/uploads/exams/');
            if ($img) $data['image'] = $img;
        }

        $this->db->insert('exams', $data);
        $this->session->set_flashdata('success', 'Exam added successfully!');
        redirect('admin/exams');
    }

    public function update_exam($id) {
        $data = [
            'name'            => $this->input->post('name', TRUE),
            'slug'            => $this->input->post('slug', TRUE),
            'overview'        => $this->input->post('overview', TRUE),
            'eligibility'     => $this->input->post('eligibility', TRUE),
            'pattern'         => $this->input->post('pattern', TRUE),
            'syllabus'        => $this->input->post('syllabus', TRUE),
            'important_dates' => $this->input->post('important_dates', TRUE),
            'official_url'    => $this->input->post('official_url', TRUE),
            'is_active'       => (int)$this->input->post('is_active'),
        ];

        if (!empty($_FILES['exam_image']['name'])) {
            $img = $this->_upload_image('exam_image', './assets/uploads/exams/');
            if ($img) $data['image'] = $img;
        }

        $this->db->where('id', (int)$id)->update('exams', $data);
        $this->session->set_flashdata('success', 'Exam updated!');
        redirect('admin/exams');
    }

    public function delete_exam($id) {
        $this->db->where('id', (int)$id)->delete('exams');
        $this->session->set_flashdata('success', 'Exam deleted.');
        redirect('admin/exams');
    }

    // =====================================================================
    // CUTOFFS
    // =====================================================================
    public function cutoffs() {
        $data['colleges'] = $this->db->select('id, name, city, state')->where('is_verified', 1)->get('colleges')->result_array();
        $data['exams']    = $this->db->select('id, name')->where('is_active', 1)->get('exams')->result_array();
        $data['courses']  = $this->db->select('id, name')->get('courses')->result_array();

        $this->db->select('cutoffs.*, colleges.name AS college_name, colleges.city, colleges.state, exams.name AS exam_name, courses.name AS course_name')
                 ->from('cutoffs')
                 ->join('colleges', 'colleges.id = cutoffs.college_id', 'left')
                 ->join('exams',    'exams.id = cutoffs.exam_id',       'left')
                 ->join('courses',  'courses.id = cutoffs.course_id',   'left');

        if ($exam_id = (int)$this->input->get('exam_id')) {
            $this->db->where('cutoffs.exam_id', $exam_id);
        }
        if ($cat = $this->input->get('category', TRUE)) {
            $this->db->where('cutoffs.category', $cat);
        }

        $this->db->order_by('cutoffs.id', 'DESC');
        $data['cutoffs']    = $this->db->get()->result_array();
        $data['pagination'] = '';

        $this->load->view('templates/header');
        $this->load->view('admin/cutoffs', $data);
        $this->load->view('templates/footer');
    }

    public function insert_cutoff() {
        $data = [
            'college_id'   => (int)$this->input->post('college_id'),
            'course_id'    => (int)$this->input->post('course_id') ?: NULL,
            'exam_id'      => (int)$this->input->post('exam_id'),
            'category'     => $this->input->post('category', TRUE),
            'cutoff_score' => (float)$this->input->post('cutoff_score'),
            'year'         => (int)$this->input->post('year') ?: date('Y'),
        ];
        $this->db->insert('cutoffs', $data);
        $this->session->set_flashdata('success', 'Cutoff added!');
        redirect('admin/cutoffs');
    }

    public function update_cutoff($id) {
        $data = [
            'college_id'   => (int)$this->input->post('college_id'),
            'exam_id'      => (int)$this->input->post('exam_id'),
            'category'     => $this->input->post('category', TRUE),
            'cutoff_score' => (float)$this->input->post('cutoff_score'),
            'year'         => (int)$this->input->post('year') ?: date('Y'),
        ];
        $this->db->where('id', (int)$id)->update('cutoffs', $data);
        $this->session->set_flashdata('success', 'Cutoff updated!');
        redirect('admin/cutoffs');
    }

    public function delete_cutoff($id) {
        $this->db->where('id', (int)$id)->delete('cutoffs');
        $this->session->set_flashdata('success', 'Cutoff deleted.');
        redirect('admin/cutoffs');
    }

    // =====================================================================
    // LATEST UPDATES (per college)
    // =====================================================================
    public function latest_updates($college_id) {
        $college_id = (int)$college_id;
        $data['college'] = $this->College_model->get_college_by_id($college_id);
        if (!$data['college']) show_404();
        $data['updates'] = $this->db->where('college_id', $college_id)->order_by('created_at', 'DESC')->get('college_updates')->result_array();
        $this->load->view('templates/header');
        $this->load->view('admin/latest_updates', $data);
        $this->load->view('templates/footer');
    }

    public function insert_update($college_id) {
        $college_id = (int)$college_id;
        $data = [
            'college_id'  => $college_id,
            'title'       => $this->input->post('title', TRUE),
            'content'     => $this->input->post('content', TRUE),
            'update_type' => $this->input->post('update_type', TRUE),
            'posted_by'   => $this->session->userdata('user_id'),
            'created_at'  => date('Y-m-d H:i:s'),
        ];
        $this->db->insert('college_updates', $data);
        $this->session->set_flashdata('success', 'Update added!');
        redirect('admin/latest_updates/' . $college_id);
    }

    public function delete_update($id) {
        $row = $this->db->where('id', (int)$id)->get('college_updates')->row_array();
        $this->db->where('id', (int)$id)->delete('college_updates');
        $this->session->set_flashdata('success', 'Update deleted.');
        redirect('admin/latest_updates/' . ($row['college_id'] ?? ''));
    }

    // =====================================================================
    // COURSE OVERVIEW (per college)
    // =====================================================================
    public function course_overview($college_id) {
        $college_id = (int)$college_id;
        $data['college'] = $this->College_model->get_college_by_id($college_id);
        if (!$data['college']) show_404();
        $data['courses'] = $this->db->where('college_id', $college_id)->order_by('name', 'ASC')->get('courses')->result_array();
        $this->load->view('templates/header');
        $this->load->view('admin/course_overview', $data);
        $this->load->view('templates/footer');
    }

    public function insert_course($college_id) {
        $college_id = (int)$college_id;
        $data = [
            'college_id'  => $college_id,
            'name'        => $this->input->post('name', TRUE),
            'duration'    => $this->input->post('duration', TRUE),
            'fees'        => $this->input->post('fees'),
            'seats'       => (int)$this->input->post('seats'),
            'description' => $this->input->post('description', TRUE),
        ];
        $this->db->insert('courses', $data);
        $this->session->set_flashdata('success', 'Course added!');
        redirect('admin/course_overview/' . $college_id);
    }

    public function delete_course($id) {
        $row = $this->db->where('id', (int)$id)->get('courses')->row_array();
        $this->db->where('id', (int)$id)->delete('courses');
        $this->session->set_flashdata('success', 'Course deleted.');
        redirect('admin/course_overview/' . ($row['college_id'] ?? ''));
    }

    // =====================================================================
    // PRIVATE HELPER
    // =====================================================================
    private function _upload_image($field, $path) {
        if (!is_dir($path)) @mkdir($path, 0755, TRUE);

        $this->load->library('upload');
        $config = [
            'upload_path'   => $path,
            'allowed_types' => 'jpg|jpeg|png|webp|gif',
            'max_size'      => 3072,   // 3 MB
            'encrypt_name'  => TRUE,
        ];
        $this->upload->initialize($config);
        if ($this->upload->do_upload($field)) {
            return $this->upload->data('file_name');
        }
        log_message('error', '[Admin::_upload_image] ' . $this->upload->display_errors());
        return NULL;
    }
}