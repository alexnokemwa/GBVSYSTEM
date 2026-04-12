<?php

namespace app\controllers;

// deny access to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Request;
use app\models\Session;

/**
 * Reportcase class
 */
class Reportcase extends Controller
{
    public function index()
    {
        $ses = new Session();
        if ($ses->isLoggedIn()) {
            $userid = $ses->user("userid");
            $reporting_mode = "registered";
        } else {
            $userid = null;
            $reporting_mode = "anonymous";
        }

        $data['reportcase'] = new Reportcasemodel();
        $req = new Request();

        if ($req->posted()) {
            $files = $req->files();
            $postData = $req->POST();

            // Add session data to post data
            $postData['userid'] = $userid;
            $postData['reporting_mode'] = $reporting_mode;
            // show($postData);

            // Call recordcase method (handles success internally and returns array on success)
            $result = $data['reportcase']->recordcase($postData, $files);

            if ($result) {
                // Success! Pass data to the view to show the modal
                $data['success_case_id'] = $result['case_number'];
                $data['reporter_name'] = $ses->isLoggedIn() ? $ses->user("name") : "Anonymous";
            }
        }

        $this->view('publicviews/publicpagesviews/Reportcase', $data);
    }
}