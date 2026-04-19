<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Request;
use app\models\Caseworkersindividualsignup;
use app\models\Caseworkersorganizationsignup;

/**
 * Caseworkersignin class
 */
class Caseworkersignin extends Controller
{
    public function index()
    {
        $data['caseworkerindividualsignin'] = new Caseworkersindividualsignup();
        $data['organizationsignin'] = new Caseworkersorganizationsignup();
        $req = new Request();
        if ($req->posted()) {
            $login = trim((string) $req->post('login'));

            if ($login !== '') {
                $_POST['email'] = $login;
                $_POST['org_email'] = $login;

                $data['caseworkerindividualsignin']->caseworkerindividualsignin($_POST);

                if ($data['organizationsignin']->getError('org_email')) {
                    $data['organizationsignin']->caseworkerorganizationsignin($_POST);
                }
            }
        }


        $this->view('caseworkersviews/caseworkeraccounts/Caseworkersignin', $data);
    }
}
