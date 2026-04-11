<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Contactus class
 */
class Contactus extends Controller
{
    public function index()
    {

        $this ->view('publicviews/publicpagesviews/Contactus');
    }
}
