<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Controller;
use app\models\Session;

/**
 * adminlogout class
 */
class Adminlogout extends Controller
{

    public function index()
    {
        $ses = new Session();
        $ses->logout();
        redirectadmin('adminsignin');
    }

}
