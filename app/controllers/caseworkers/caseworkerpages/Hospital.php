<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Hospital class
 */
class Hospital extends Controller
{
  public function index()
  {

    $this->view('caseworkersviews/caseworkerpages/hospital');
  }
}
