<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Adminhome class
 */
class Adminhome extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getDashboardData();
        $this->view('adminviews/adminpages/adminhome', $data);
    }
}
