<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cutoff_model extends CI_Model {

    public function get_eligible_colleges($exam_id, $score, $category = 'general') {
        return $this->db
            ->select('cutoffs.*, colleges.name as college_name, colleges.city,
                      colleges.state, colleges.category as college_category,
                      colleges.rating, courses.name as course_name')
            ->from('cutoffs')
            ->join('colleges', 'colleges.id = cutoffs.college_id')
            ->join('courses', 'courses.id = cutoffs.course_id', 'left')
            ->where('cutoffs.exam_id', $exam_id)
            ->where('cutoffs.category', $category)
            ->where('cutoffs.cutoff_score <=', $score)
            ->where('colleges.is_verified', 1)
            ->order_by('colleges.rating', 'DESC')
            ->get()
            ->result_array();
    }
}