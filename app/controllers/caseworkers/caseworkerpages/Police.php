<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Police class
 */
class Police extends Controller
{
  public function index()
  {

    $this->view('caseworkersviews/caseworkerpages/police');
  }
}
