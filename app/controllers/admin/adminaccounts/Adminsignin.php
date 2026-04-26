<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Admin;
use app\models\Request;
use app\models\Adminmodel;

/**
 * Adminsignin class
 */
class Adminsignin extends Controller
{
    public function index()
    {
        $data['admin'] = new Admin();
        $req = new Request();
        if ($req->posted()) {
            $adminModel = new Admin();
            $row = $adminModel->first(['email' => $_POST['email'] ?? '']);
            if ($row && password_verify($_POST['password'] ?? '', $row->password)) {
                // Log the login action before redirect
                $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
                $adminLog = new Adminmodel();
                $adminLog->logAdminAction('login', "Admin {$row->full_name} logged in from IP: {$ip}");
            }
            $data['admin']->login($_POST);
        }
        $this->view('adminviews/adminaccounts/adminsignin', $data);
    }
}
