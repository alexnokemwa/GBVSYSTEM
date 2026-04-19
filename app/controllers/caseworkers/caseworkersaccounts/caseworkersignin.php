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

                // Attempt individual sign-in
                $data['caseworkerindividualsignin']->caseworkerindividualsignin($_POST);

                // If individual sign-in fails (and doesn't redirect), 
                // attempt organization sign-in only if user was not found among individuals
                if (!$data['caseworkerindividualsignin']->first(['email' => $login])) {
                    $data['organizationsignin']->caseworkerorganizationsignin($_POST);
                }
            }
        }


        $this->view('caseworkersviews/caseworkeraccounts/Caseworkersignin', $data);
    }
}
