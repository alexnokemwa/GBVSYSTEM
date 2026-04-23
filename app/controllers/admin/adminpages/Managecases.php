<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Managecases class
 */
class Managecases extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getCaseManagementData();
        $this->view('adminviews/adminpages/managecases', $data);
    }
}
