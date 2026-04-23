<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Notifications class
 */
class Notifications extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getNotificationData();
        $this->view('adminviews/adminpages/notifications', $data);
    }
}
