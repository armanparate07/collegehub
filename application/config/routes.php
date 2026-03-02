<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Default Controller
|--------------------------------------------------------------------------
*/
$route['default_controller']   = 'welcome';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
$route['home'] = 'welcome/index';

/*
|--------------------------------------------------------------------------
| Auth Routes (Student)
|--------------------------------------------------------------------------
*/
$route['login']  = 'auth/login';
$route['signup'] = 'auth/signup';
$route['logout'] = 'auth/logout';

$route['auth/do-login']  = 'auth/do_login';
$route['auth/do_login']  = 'auth/do_login';
$route['auth/do-signup'] = 'auth/do_signup';
$route['auth/do_signup'] = 'auth/do_signup';

/*
|--------------------------------------------------------------------------
| Admin Auth (Separate)
|--------------------------------------------------------------------------
*/
$route['admin/login']    = 'admin/login';
$route['admin/do-login'] = 'admin/do_login';
$route['admin/do_login'] = 'admin/do_login';
$route['admin/logout']   = 'admin/logout';

/*
|--------------------------------------------------------------------------
| Colleges (Student Side)
|--------------------------------------------------------------------------
*/
$route['colleges']                       = 'colleges/index';
$route['colleges/detail/(:num)']         = 'colleges/detail/$1';
$route['colleges/post']                  = 'colleges/post';
$route['colleges/submit']                = 'colleges/submit_college';
$route['colleges/submit_college']        = 'colleges/submit_college';
$route['colleges/my']                    = 'colleges/my';
$route['colleges/post-comment']          = 'colleges/post_comment';
$route['colleges/post_comment']          = 'colleges/post_comment';
$route['colleges/delete-comment/(:num)'] = 'colleges/delete_comment/$1';
$route['colleges/delete_comment/(:num)'] = 'colleges/delete_comment/$1';

/*
|--------------------------------------------------------------------------
| Search
|--------------------------------------------------------------------------
*/
$route['search']                  = 'colleges/search';
$route['api/ajax/search-suggest'] = 'colleges/ajax_suggest';

/*
|--------------------------------------------------------------------------
| Compare
|--------------------------------------------------------------------------
*/
$route['compare'] = 'compare/index';

/*
|--------------------------------------------------------------------------
| Exams
|--------------------------------------------------------------------------
*/
$route['exams']        = 'exams/index';
$route['exams/(:any)'] = 'exams/detail/$1';

/*
|--------------------------------------------------------------------------
| Predictor
|--------------------------------------------------------------------------
*/
$route['predictor']       = 'predictor/index';
$route['predictor/check'] = 'predictor/check';

/*
|--------------------------------------------------------------------------
| Timetable
|--------------------------------------------------------------------------
*/
$route['timetable']          = 'timetable/index';
$route['timetable/generate'] = 'timetable/generate';
$route['timetable/download'] = 'timetable/download';

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
$route['profile']        = 'profile/index';
$route['profile/update'] = 'profile/update';

/*
|--------------------------------------------------------------------------
| Wishlist
|--------------------------------------------------------------------------
*/
$route['wishlist']               = 'wishlist/index';
$route['wishlist/add/(:num)']    = 'wishlist/add/$1';
$route['wishlist/remove/(:num)'] = 'wishlist/remove/$1';

/*
|--------------------------------------------------------------------------
| Admin Panel — Colleges
|--------------------------------------------------------------------------
*/
$route['admin']           = 'admin/dashboard';
$route['admin/dashboard'] = 'admin/dashboard';

$route['admin/add-college']    = 'admin/add_college';
$route['admin/add_college']    = 'admin/add_college';
$route['admin/insert-college'] = 'admin/insert_college';
$route['admin/insert_college'] = 'admin/insert_college';

$route['admin/edit-college/(:num)']   = 'admin/edit_college/$1';
$route['admin/edit_college/(:num)']   = 'admin/edit_college/$1';
$route['admin/update-college/(:num)'] = 'admin/update_college/$1';
$route['admin/update_college/(:num)'] = 'admin/update_college/$1';

$route['admin/verify-college/(:num)'] = 'admin/verify_college/$1';
$route['admin/verify_college/(:num)'] = 'admin/verify_college/$1';
$route['admin/delete-college/(:num)'] = 'admin/delete_college/$1';
$route['admin/delete_college/(:num)'] = 'admin/delete_college/$1';

$route['admin/export-colleges'] = 'admin/export_colleges';
$route['admin/export_colleges'] = 'admin/export_colleges';
$route['admin/colleges']        = 'admin/colleges';
$route['admin/users']           = 'admin/users';
$route['admin/reviews']         = 'admin/reviews';
$route['admin/toggle_user/(:num)'] = 'admin/toggle_user/$1';

/*
|--------------------------------------------------------------------------
| Admin Panel — Exams  (NEW)
|--------------------------------------------------------------------------
*/
$route['admin/exams']               = 'admin/exams';
$route['admin/insert_exam']         = 'admin/insert_exam';
$route['admin/update_exam/(:num)']  = 'admin/update_exam/$1';
$route['admin/delete_exam/(:num)']  = 'admin/delete_exam/$1';

/*
|--------------------------------------------------------------------------
| Admin Panel — Cutoffs  (NEW — fixes 404)
|--------------------------------------------------------------------------
*/
$route['admin/cutoffs']               = 'admin/cutoffs';
$route['admin/insert_cutoff']         = 'admin/insert_cutoff';
$route['admin/update_cutoff/(:num)']  = 'admin/update_cutoff/$1';
$route['admin/delete_cutoff/(:num)']  = 'admin/delete_cutoff/$1';

/*
|--------------------------------------------------------------------------
| Admin Panel — Latest Updates  (NEW)
|--------------------------------------------------------------------------
*/
$route['admin/latest_updates/(:num)']  = 'admin/latest_updates/$1';
$route['admin/insert_update/(:num)']   = 'admin/insert_update/$1';
$route['admin/delete_update/(:num)']   = 'admin/delete_update/$1';

/*
|--------------------------------------------------------------------------
| Admin Panel — Course Overview  (NEW)
|--------------------------------------------------------------------------
*/
$route['admin/course_overview/(:num)'] = 'admin/course_overview/$1';
$route['admin/insert_course/(:num)']   = 'admin/insert_course/$1';
$route['admin/delete_course/(:num)']   = 'admin/delete_course/$1';

/*
|--------------------------------------------------------------------------
| Admin Panel — Reviews
|--------------------------------------------------------------------------
*/
$route['admin/approve_review/(:num)'] = 'admin/approve_review/$1';
$route['admin/delete_review/(:num)']  = 'admin/delete_review/$1';

/*
|--------------------------------------------------------------------------
| AI Chatbot
|--------------------------------------------------------------------------
*/
$route['chatbot/chat'] = 'chatbot/chat';

/*
|--------------------------------------------------------------------------
| API Routes (Legacy)
|--------------------------------------------------------------------------
*/
$route['api/api/generate_token']  = 'api/api/generateJwtToken';
$route['api/api/login']           = 'api/api/login';
$route['api/api/search-college']  = 'api/api/search_college';
$route['api/api/user-list']       = 'api/api/user_list';
$route['api/api/update-password'] = 'api/api/update_password';

/*
|--------------------------------------------------------------------------
| API Routes (Clean)
|--------------------------------------------------------------------------
*/
$route['api/register']['post'] = 'api/register/index';
$route['api/login']['post']    = 'api/login/index';

$route['api/dashboard/users']['get']    = 'api/dashboard/users';
$route['api/dashboard/colleges']['get'] = 'api/dashboard/colleges';
$route['api/dashboard/search']['get']   = 'api/Dashboard/search';

$route['api/register/test']['get'] = 'api/register/test';

$route['api/create-post']['post']      = 'api/Create_post/create';
$route['api/category-colleges']['get'] = 'api/Category_search/by_category';
$route['api/user-colleges']['get']     = 'api/User_colleges/index';

/*
|--------------------------------------------------------------------------
| Dev / Test
|--------------------------------------------------------------------------
*/
$route['test']         = 'test/index';
$route['test-session'] = 'colleges/test_session';

/*
|--------------------------------------------------------------------------
| Aptitude / Prep
|--------------------------------------------------------------------------
*/
$route['aptitude']              = 'prep/index';
$route['aptitude/generate']     = 'prep/generate';
$route['aptitude/download']     = 'prep/download';
$route['prep']                  = 'prep/index';
$route['prep/generate']         = 'prep/generate';
$route['prep/download']         = 'prep/download';