<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Systemauditrail class
 */
class Systemauditrail extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getAuditTrailData();
        $this->view('adminviews/adminpages/systemauditrail', $data);
    }
}
