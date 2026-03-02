<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| AUTO-LOAD PACKAGES
|--------------------------------------------------------------------------
*/
$autoload['packages'] = array();

/*
|--------------------------------------------------------------------------
| AUTO-LOAD LIBRARIES
|--------------------------------------------------------------------------
| Yeh libraries automatically load hongi har page pe
*/
$autoload['libraries'] = array(
    'database',           // Database library
    'session',            // Session library (login ke liye)
    'form_validation'     // Form validation library
);

/*
|--------------------------------------------------------------------------
| AUTO-LOAD DRIVERS
|--------------------------------------------------------------------------
*/
$autoload['drivers'] = array();

/*
|--------------------------------------------------------------------------
| AUTO-LOAD HELPER FILES
|--------------------------------------------------------------------------
| Helper functions automatically load honge
*/
$autoload['helper'] = array(
    'url',
    'form',
    'security',
    'text',
    'file',
    'api',          // <-- yeh add karo
    'auth',
    'api_response'
);

/*
|--------------------------------------------------------------------------
| AUTO-LOAD CONFIG FILES
|--------------------------------------------------------------------------
*/
$autoload['config'] = array();

/*
|--------------------------------------------------------------------------
| AUTO-LOAD LANGUAGE FILES
|--------------------------------------------------------------------------
*/
$autoload['language'] = array();

/*
|--------------------------------------------------------------------------
| AUTO-LOAD MODELS
|--------------------------------------------------------------------------
| Models ko yahan AUTO-LOAD mat karo
| Controller mein manually load karo performance ke liye
*/
$autoload['model'] = array();