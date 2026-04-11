<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Termsofservice class
 */
class Termsofservice extends Controller
{
    public function index()
    {

        $this ->view('publicviews/publicpagesviews/Termsofservice');
    }
}
