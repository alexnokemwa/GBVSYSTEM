<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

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
            $postData = $req->POST();
            $orgName = $postData['organization'] ?? '';
            $org = new Caseworkersorganizationsignup();
            $orgRow = $org->first(['org_name' => $orgName]);

            if ($orgRow) {
                $postData['orgid'] = $orgRow->orgid;
            } else {
                $postData['orgid'] = null;
            }
            show($postData);
            $data['individualsignup']->individualcaseworkersignup($postData);
        }
        $this->view('caseworkersviews/caseworkeraccounts/Caseworkerindividualsignup', $data);
    }
}
