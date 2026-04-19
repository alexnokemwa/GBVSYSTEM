<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\core\Model;
use app\models\Request;
use app\models\Caseworkersindividualsignup;
use app\models\Caseworkersorganizationsignup;

/**
 * Caseworkerindividualsignup class
 */
class Caseworkerindividualsignup extends Controller
{
    public function index()
    {


        $data['individualsignup'] = new Caseworkersindividualsignup();
        $req = new Request();
        if ($req->posted()) {
            $orgName = $_POST['organization'] ?? '';
            $org = new Caseworkersorganizationsignup();
            $orgRow = $org->first(['org_name' => $orgName]);

            if ($orgRow) {
                $_POST['orgid'] = $orgRow->orgid;
            } else {
                $_POST['orgid'] = null;
            }

            $data['individualsignup']->individualcaseworkersignup($_POST);
        }
        $this->view('caseworkersviews/caseworkeraccounts/Caseworkerindividualsignup', $data);
    }
}
