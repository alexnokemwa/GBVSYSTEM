<?php

namespace app\Controllers;

defined('ROOTPATH') OR exit('Access Denied!');
use app\core\Controller;
use app\models\Session;

/**
 * caseworker logout class
 */
class Caseworkerlogout extends Controller
{
    public function index()
    {
        $ses = new Session;
        $ses->logout();
        redirectcaseworker('caseworkerhome');
    }

}
