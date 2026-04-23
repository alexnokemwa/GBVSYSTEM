<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Manageusers class
 */
class Manageusers extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getUserManagementData();
        $this->view('adminviews/adminpages/manageusers', $data);
    }
}
