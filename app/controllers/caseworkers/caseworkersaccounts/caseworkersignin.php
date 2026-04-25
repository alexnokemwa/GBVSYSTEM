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

                // Check if this email belongs to an organization first
                $orgExists = $data['organizationsignin']->first(['org_email' => $login]);

                if ($orgExists) {
                    // This is an organization account - try organization sign-in
                    $data['organizationsignin']->caseworkerorganizationsignin($_POST);
                } else {
                    // Not an organization - try individual caseworker sign-in
                    $data['caseworkerindividualsignin']->caseworkerindividualsignin($_POST);
                }
            }
        }


        $this->view('caseworkersviews/caseworkeraccounts/Caseworkersignin', $data);
    }
}
