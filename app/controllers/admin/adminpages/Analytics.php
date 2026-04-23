<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Analytics class
 */
class Analytics extends Controller
{
    public function index()
    {

        $this->view('adminviews/adminpages/Analytics');
    }
}
