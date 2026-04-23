<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Managecaseworkers class
 */
class Managecaseworkers extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getCaseworkerData();
        $this->view('adminviews/adminpages/managecaseworkers', $data);
    }
}
