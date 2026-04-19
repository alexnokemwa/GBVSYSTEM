<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Caseworkersorganizationsignup;
use app\models\Session;

/**
 * Directory  class
 */
class Directory extends Controller
{
  public function index()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    $orgModel = new Caseworkersorganizationsignup();

    // Get locality from session or org
    $county = $ses->user('county');

    if ($ses->user('orgid')) {
      $org = $orgModel->first(['orgid' => $ses->user('orgid')]);
      if ($org) {
        $county = $org->county;
      }
    }

    // Filter organizations by county for local support network
    $organizations = $orgModel->where([
      'county' => $county
    ]);

    $data = [];
    $data['organizations'] = $organizations ? $organizations : [];

    $this->view('caseworkersviews/caseworkerpages/commonpages/directory', $data);
  }
}
