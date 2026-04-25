<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Admin;
use app\models\Request;

/**
 * Adminsignup class
 */
class Adminsignup extends Controller
{
    public function index()
    {

        $data['admin'] = new Admin();
        $req = new Request();
        if ($req->posted()) {
            $data['admin']->signup($_POST);

        }
        $this->view('adminviews/adminaccounts/adminsignup', $data);
    }
}
