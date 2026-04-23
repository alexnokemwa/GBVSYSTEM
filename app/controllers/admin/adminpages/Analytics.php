<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Analytics class
 */
class Analytics extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getAnalyticsData();
        $this->view('adminviews/adminpages/analytics', $data);
    }
}
