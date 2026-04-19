<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseworkersorganizationsignup;
use app\models\Session;

/**
 * Incidentreports  class
 */
class Incidentreports extends Controller
{
  public function index()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    $caseModel = new Reportcasemodel();
    $orgModel = new Caseworkersorganizationsignup();

    // Get locality from session or org
    $county = $ses->user('county');
    $ward = $ses->user('ward');
    $village = $ses->user('village');

    if ($ses->user('orgid')) {
      $org = $orgModel->first(['orgid' => $ses->user('orgid')]);
      if ($org) {
        $county = $org->county;
        $ward = $org->ward;
        $village = $org->village;
      }
    }

    // Filter cases (incident reports) by locality
    $cases = $caseModel->where([
      'county' => $county,
      'ward' => $ward,
      'village' => $village
    ]);

    $data = [];
    $data['cases'] = $cases ? $cases : [];
    $data['stats'] = [
      'critical' => 0,
      'pending' => 0,
      'resolved' => 0
    ];

    if ($cases) {
      foreach ($cases as $case) {
        // Simple priority/status mapping for demo
        // In a real app, this would come from a column or join
        $data['stats']['pending']++;
      }
    }

    $this->view('caseworkersviews/caseworkerpages/commonpages/incidentreports', $data);
  }
}
