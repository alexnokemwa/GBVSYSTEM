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
        $org = new Caseworkersorganizationsignup();
        $req = new Request();

        // Fetch organizations for the dropdown
        $data['row'] = $org->findAll();

        // Check if coming from an invitation link with a pre-selected org
        $data['invited_org'] = trim($_GET['org'] ?? '');

        if ($req->posted()) {
            $postData = $req->POST();
            $orgName = $postData['organization'] ?? '';
            $orgRow = $org->first(['org_name' => $orgName]);

            if ($orgRow) {
                $postData['orgid'] = $orgRow->orgid;
            }
            // If no matching organization, orgid is not set (optional field)

            $data['individualsignup']->individualcaseworkersignup($postData);
        }
        $this->view('caseworkersviews/caseworkeraccounts/Caseworkerindividualsignup', $data);
    }
}
