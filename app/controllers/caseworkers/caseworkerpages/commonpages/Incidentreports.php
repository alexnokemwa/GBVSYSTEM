<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

/**
 * Incidentreports  class
 */
class Incidentreports extends Controller
{
  public function index()
  {

    $this->view('caseworkersviews/caseworkerpages/commonpages/incidentreports');
  }
}
