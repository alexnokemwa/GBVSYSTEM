<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Directory  class
 */
class Directory extends Controller
{
  public function index()
  {

    $this->view('caseworkersviews/caseworkerpages/commonpages/directory');
  }
}
