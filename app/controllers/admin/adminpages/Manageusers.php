<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Manageusers class
 */
class Manageusers extends Controller
{
    public function index()
    {

        $this->view('adminviews/adminpages/Manageusers');
    }
}
