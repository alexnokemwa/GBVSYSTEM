<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Manageorganization class
 */
class Manageorganization extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getOrganizationData();
        $this->view('adminviews/adminpages/manageorganization', $data);
    }
}
