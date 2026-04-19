<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Request;
use app\models\Caseworkersorganizationsignup;

/**
 * Caseworkerorganizationsignup class
 */
class Caseworkerorganizationsignup extends Controller
{
    public function index()
    {

        $data['organizationsignup'] = new Caseworkersorganizationsignup();
        $req = new Request();
        if ($req->posted()) {
            show($_POST);
            $data['organizationsignup']->Signuporganization($_POST);

        }

        $this->view('caseworkersviews/caseworkeraccounts/Caseworkerorganizationsignup', $data);
    }
}
