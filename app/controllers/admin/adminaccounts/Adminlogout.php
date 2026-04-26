<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Controller;
use app\models\Session;
use app\models\Adminmodel;

/**
 * adminlogout class
 */
class Adminlogout extends Controller
{

    public function index()
    {
        $ses = new Session();
        $adminUser = $ses->user();

        // Log the logout action before clearing session
        if ($adminUser && !empty($adminUser->adminid)) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $adminLog = new Adminmodel();
            $adminLog->logAdminAction('logout', "Admin {$adminUser->full_name} logged out from IP: {$ip}");
        }

        $ses->logout();
        redirectadmin('adminsignin');
    }

}
