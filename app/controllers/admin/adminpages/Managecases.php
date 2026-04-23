<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Managecases class
 */
class Managecases extends Controller
{
    public function index()
    {

        $this->view('adminviews/adminpages/Managecases');
    }
}
