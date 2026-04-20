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
    $caseModel = new \app\models\Reportcasemodel();

    // Get locality from session or org
    $county = $ses->user('county');
    $ward = $ses->user('ward');

    if ($ses->user('orgid')) {
      $org = $orgModel->first(['orgid' => $ses->user('orgid')]);
      if ($org) {
        $county = $org->county;
        $ward = $org->ward ?? $ward;
      }
    }

    // Filter organizations - first by county, if county is empty show all
    if (!empty($county)) {
      $organizations = $orgModel->where(['county' => $county]);
    } else {
      // Fallback: get all organizations
      $organizations = $orgModel->findAll();
    }

    // Get all cases for the referral modal (excluding current org's cases)
    $allCases = $caseModel->where(['county' => $county, 'ward' => $ward]);

    $data = [];
    $data['user'] = $ses->user();
    $data['organizations'] = array_values($organizations ?? []);
    $data['partners'] = array_values($organizations ?? []);
    $data['all_cases'] = $allCases ?? [];

    $this->view('caseworkersviews/caseworkerpages/commonpages/directory', $data);
  }
}
