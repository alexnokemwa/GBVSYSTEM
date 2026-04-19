<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Request;
use app\models\Caseworkersorganizationsignup;

/**
 * Caseworkersignin class
 */
class Caseworkersignin extends Controller
{
    public function index()
    {
        $data['organizationsignin'] = new Caseworkersorganizationsignup();

        $req = new Request();
        if ($req->posted()) {
            $data['organizationsignin']->caseworkerorganizationsignin($_POST);
        }

        $this->view('caseworkersviews/caseworkeraccounts/Caseworkersignin', $data);
    }
}
