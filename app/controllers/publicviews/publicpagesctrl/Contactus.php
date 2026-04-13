<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Request;
use app\models\Session;
use app\models\Contactusmodel;

/**
 * Contactus class
 */
class Contactus extends Controller
{
    public function index()
    {
        $ses = new Session();
        if ($ses->isLoggedIn()) {
            $userid = $ses->user("userid");
        } else {
            $userid = null;
        }

        $data['contactus'] = new Contactusmodel();
        $req = new Request();
        if ($req->posted()) {
            $postData = $req->POST();
            $postData['userid'] = $userid;

            $result = $data['contactus']->recordMessage($postData);

            if ($result) {
                $data['success_message_id'] = $result['message_reference'];
                $data['sender_name'] = !empty($postData['name']) ? $postData['name'] : ($ses->isLoggedIn() ? $ses->user("name") : "Friend");
            }

        }

        $this->view('publicviews/publicpagesviews/Contactus', $data);

    }
}
