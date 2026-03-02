<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Colleges extends Web_Controller {

    protected $user_info = null;

    public function __construct() {
        parent::__construct();
        $this->load->model(['College_model','Comment_model','Review_model','Course_model','Wishlist_model']);
        $this->load->library(['pagination','form_validation','session']);
        $this->load->helper(['url','form','security','api']);

        if ($this->session->userdata('user_id')) {
            $uid = (int)$this->session->userdata('user_id');
            $this->user_info = [
                'name'           => $this->session->userdata('name'),
                'email'          => $this->session->userdata('email'),
                'role'           => $this->session->userdata('role'),
                'total_colleges' => $this->College_model->count_colleges_by_user($uid),
                'colleges'       => $this->College_model->get_colleges_by_user($uid, 10),
            ];
        }
    }

    public function index() {
        $perPage       = 9;
        $page          = max(1, (int)($this->input->get('page') ?: 1));
        $offset        = ($page - 1) * $perPage;
        $category      = trim($this->input->get('category',      TRUE) ?: '');
        $keyword       = trim($this->input->get('q',             TRUE) ?: '');
        $state_filter  = trim($this->input->get('state',         TRUE) ?: '');
        $fee_min       = (int)($this->input->get('fee_min')  ?: 0);
        $fee_max       = (int)($this->input->get('fee_max')  ?: 0);
        $min_rating    = (float)($this->input->get('rating') ?: 0);
        $accreditation = trim($this->input->get('accreditation', TRUE) ?: '');
        $sort          = trim($this->input->get('sort',          TRUE) ?: 'rating_desc');

        // Build query
        $this->db->select('colleges.*')->from('colleges')->where('is_verified', 1);
        if ($category)      $this->db->where('category', $category);
        if ($state_filter)  $this->db->where('state', $state_filter);
        if ($fee_min > 0)   $this->db->where('fees >=', $fee_min);
        if ($fee_max > 0)   $this->db->where('fees <=', $fee_max);
        if ($min_rating > 0) $this->db->where('rating >=', $min_rating);
        if ($accreditation) $this->db->where('accreditation', $accreditation);
        if ($keyword) {
            $this->db->group_start()
                ->like('name', $keyword)->or_like('city', $keyword)
                ->or_like('state', $keyword)->or_like('branches', $keyword)
                ->group_end();
        }
        $total_rows = $this->db->count_all_results('', FALSE);

        // Sort
        switch ($sort) {
            case 'rating_asc':   $this->db->order_by('rating', 'ASC');          break;
            case 'fees_asc':     $this->db->order_by('CAST(fees AS UNSIGNED)', 'ASC');  break;
            case 'fees_desc':    $this->db->order_by('CAST(fees AS UNSIGNED)', 'DESC'); break;
            case 'rank_asc':     $this->db->order_by('national_rank', 'ASC');   break;
            case 'newest':       $this->db->order_by('created_at', 'DESC');     break;
            default:             $this->db->order_by('rating', 'DESC');         break; // rating_desc
        }
        $colleges = $this->db->limit($perPage, $offset)->get()->result_array();

        // Get distinct states for sidebar dropdown
        // FALSE prevents CI from wrapping DISTINCT in backticks → avoids "Unknown column 'DISTINCT'" error
        $states = $this->db->select('DISTINCT state', FALSE)->where('is_verified', 1)
                    ->order_by('state', 'ASC')->get('colleges')->result_array();

        $qs   = array_filter(['category'=>$category,'q'=>$keyword,'state'=>$state_filter,
                              'fee_min'=>$fee_min ?: '','fee_max'=>$fee_max ?: '',
                              'rating'=>$min_rating ?: '','accreditation'=>$accreditation,'sort'=>$sort]);
        $bUrl = base_url('colleges') . ($qs ? '?'.http_build_query($qs).'&' : '?');

        $cfg = [
            'base_url'=>$bUrl,'total_rows'=>$total_rows,'per_page'=>$perPage,
            'page_query_string'=>TRUE,'query_string_segment'=>'page','use_page_numbers'=>TRUE,'reuse_query_string'=>FALSE,
            'full_tag_open'=>'<nav><ul class="pagination justify-content-center">','full_tag_close'=>'</ul></nav>',
            'first_link'=>FALSE,'last_link'=>FALSE,'prev_link'=>'&laquo;','next_link'=>'&raquo;',
            'num_tag_open'=>'<li class="page-item">','num_tag_close'=>'</li>',
            'cur_tag_open'=>'<li class="page-item active"><a class="page-link" href="#">','cur_tag_close'=>'</a></li>',
            'prev_tag_open'=>'<li class="page-item">','prev_tag_close'=>'</li>',
            'next_tag_open'=>'<li class="page-item">','next_tag_close'=>'</li>',
            'attributes'=>['class'=>'page-link'],
        ];
        $this->pagination->initialize($cfg);

        $data = [
            'colleges'         => $colleges,
            'current_category' => $category,
            'keyword'          => $keyword,
            'state_filter'     => $state_filter,
            'fee_min'          => $fee_min,
            'fee_max'          => $fee_max,
            'min_rating'       => $min_rating,
            'accreditation'    => $accreditation,
            'sort'             => $sort,
            'total_rows'       => $total_rows,
            'states'           => $states,
            'pagination'       => $this->pagination->create_links(),
            'user_info'        => $this->user_info,
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('colleges/index',   $data);
        $this->load->view('templates/footer');
    }

    public function detail($id) {
        $id = (int)$id;
        $data['college'] = $this->College_model->get_college_by_id($id);
        if (!$data['college']) show_404();
        $data['comments']    = $this->Comment_model->get_comments_by_college($id);
        $data['reviews']     = $this->Review_model->get_approved_reviews($id);
        $data['courses']     = $this->Course_model->get_by_college($id);
        $data['avg_rating']  = $this->Review_model->get_avg_rating($id);
        $data['in_wishlist'] = FALSE;
        if ($this->session->userdata('user_id'))
            $data['in_wishlist'] = $this->Wishlist_model->is_wishlisted((int)$this->session->userdata('user_id'),$id);
        $data['user_info'] = $this->user_info;
        $this->load->view('templates/header',$data);
        $this->load->view('colleges/detail',$data);
        $this->load->view('templates/footer');
    }

    public function my() {
        if (!$this->session->userdata('user_id')) { redirect('auth/login'); return; }
        $uid=$this->session->userdata('user_id'); $perPage=10; $page=max(1,(int)($this->input->get('page')?:1)); $offset=($page-1)*$perPage;
        $data=['colleges'=>$this->College_model->get_user_colleges_paginated($uid,$perPage,$offset),'total_colleges'=>$this->College_model->count_colleges_by_user($uid)];
        $cfg=['base_url'=>base_url('colleges/my'),'total_rows'=>$data['total_colleges'],'per_page'=>$perPage,'page_query_string'=>TRUE,'query_string_segment'=>'page','use_page_numbers'=>TRUE,'reuse_query_string'=>TRUE,'full_tag_open'=>'<nav><ul class="pagination justify-content-center">','full_tag_close'=>'</ul></nav>','num_tag_open'=>'<li class="page-item">','num_tag_close'=>'</li>','cur_tag_open'=>'<li class="page-item active"><a class="page-link" href="#">','cur_tag_close'=>'</a></li>','attributes'=>['class'=>'page-link']];
        $this->pagination->initialize($cfg); $data['pagination']=$this->pagination->create_links(); $data['user_info']=$this->user_info;
        $this->load->view('templates/header',$data); $this->load->view('colleges/my_colleges',$data); $this->load->view('templates/footer');
    }

    public function search() {
        $keyword=trim($this->input->get('q',TRUE)?:'');
        if(strlen($keyword)<2){redirect('colleges');return;}
        $perPage=9; $page=max(1,(int)($this->input->get('page')?:1)); $offset=($page-1)*$perPage;
        $total_rows=$this->College_model->count_search_results($keyword);
        $colleges=$this->College_model->search_colleges($keyword,$perPage,$offset);
        $cfg=['base_url'=>base_url('colleges').'?q='.urlencode($keyword).'&','total_rows'=>$total_rows,'per_page'=>$perPage,'page_query_string'=>TRUE,'query_string_segment'=>'page','use_page_numbers'=>TRUE,'reuse_query_string'=>FALSE,'full_tag_open'=>'<nav><ul class="pagination justify-content-center">','full_tag_close'=>'</ul></nav>','num_tag_open'=>'<li class="page-item">','num_tag_close'=>'</li>','cur_tag_open'=>'<li class="page-item active"><a class="page-link" href="#">','cur_tag_close'=>'</a></li>','attributes'=>['class'=>'page-link']];
        $this->pagination->initialize($cfg);
        $data=['colleges'=>$colleges,'keyword'=>$keyword,'total_rows'=>$total_rows,'pagination'=>$this->pagination->create_links(),'user_info'=>$this->user_info];
        $this->load->view('templates/header',$data); $this->load->view('colleges/search_result',$data); $this->load->view('templates/footer');
    }

    public function post() {
        if (!$this->session->userdata('user_id')){redirect('auth/login');return;}
        $data['user_info']=$this->user_info;
        $this->load->view('templates/header',$data); $this->load->view('colleges/post',$data); $this->load->view('templates/footer');
    }

    public function submit_college() {
        if (!$this->session->userdata('user_id')){redirect('auth/login');return;}
        $this->College_model->insert_college(['name'=>$this->input->post('name',TRUE),'city'=>$this->input->post('city',TRUE),'state'=>$this->input->post('state',TRUE),'category'=>$this->input->post('category',TRUE),'branches'=>$this->input->post('branches',TRUE),'fees'=>$this->input->post('fees',TRUE),'rating'=>$this->input->post('rating',TRUE),'placement'=>$this->input->post('placement',TRUE),'state_rank'=>$this->input->post('state_rank',TRUE),'national_rank'=>$this->input->post('national_rank',TRUE),'is_verified'=>0,'posted_by'=>(int)$this->session->userdata('user_id'),'created_at'=>date('Y-m-d H:i:s')]);
        $this->session->set_flashdata('success','College submitted for review!');
        redirect('colleges/my');
    }

    public function post_review() {
        if (!$this->session->userdata('user_id')){redirect('auth/login');return;}
        $cid=(int)$this->input->post('college_id');
        $this->Review_model->insert_review(['college_id'=>$cid,'user_id'=>(int)$this->session->userdata('user_id'),'rating'=>(int)$this->input->post('rating'),'title'=>$this->input->post('title',TRUE),'review'=>$this->input->post('review',TRUE),'is_approved'=>0,'created_at'=>date('Y-m-d H:i:s')]);
        $this->session->set_flashdata('success','Review submitted! Awaiting approval.');
        redirect('colleges/detail/'.$cid.'#reviews');
    }

    public function post_comment() {
        if (!$this->session->userdata('user_id')){redirect('auth/login');return;}
        $cid=(int)$this->input->post('college_id');
        $this->Comment_model->insert_comment(['college_id'=>$cid,'user_id'=>(int)$this->session->userdata('user_id'),'comment'=>$this->input->post('comment',TRUE),'created_at'=>date('Y-m-d H:i:s')]);
        redirect('colleges/detail/'.$cid.'#qa');
    }

    public function delete_comment($id) {
        if (!$this->session->userdata('user_id')){redirect('auth/login');return;}
        $cm=$this->Comment_model->get_comment_by_id((int)$id);
        if($cm && ($cm['user_id']==$this->session->userdata('user_id')||$this->session->userdata('role')==='admin'))
            $this->Comment_model->delete_comment((int)$id);
        redirect('colleges/detail/'.($cm['college_id']??'').'#qa');
    }

    public function ajax_suggest() {
        $kw=$this->input->get('q',TRUE);
        if(strlen($kw)<2){header('Content-Type:application/json');echo json_encode(['suggestions'=>[]]);return;}
        $rows=$this->db->select('id,name,city,state')->from('colleges')->where('is_verified',1)->group_start()->like('name',$kw)->or_like('city',$kw)->or_like('state',$kw)->group_end()->limit(10)->get()->result_array();
        header('Content-Type:application/json');
        echo json_encode(['suggestions'=>array_map(fn($r)=>['value'=>$r['name'].' — '.$r['city'],'data'=>base_url('colleges/detail/'.$r['id'])],$rows)]);
    }

    public function test_session(){echo '<pre>';print_r($this->session->userdata());echo '</pre>';}
}