<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Systemauditrail class
 */
class Systemauditrail extends Controller
{
    public function index()
    {

        $this->view('adminviews/adminpages/Systemauditrail');
    }
}
