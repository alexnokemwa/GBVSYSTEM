<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Caseworkersorganizationsignup;
use app\models\Session;

/**
 * Caserecords  class
 */
class Caserecords extends Controller
{
  public function index()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    $caseModel = new Reportcasemodel();
    $orgModel = new Caseworkersorganizationsignup();
    $caseUpdateModel = new Caseupdatemodel();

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

    // Filter cases by locality
    $cases = $caseModel->where([
      'county' => $county,
      'ward' => $ward,
      'village' => $village
    ]);

    // Fetch latest status and counts
    $data = [];
    $data['cases'] = [];
    $data['stats'] = [
      'open' => 0,
      'resolved' => 0,
      'under_review' => 0
    ];

    if ($cases) {
      foreach ($cases as $case) {
        // Get latest update for status
        $caseUpdateModel->order_column = 'created_at';
        $caseUpdateModel->order_type = 'desc';
        $latestUpdate = $caseUpdateModel->first(['caseid' => $case->caseid]);
        $case->status = $latestUpdate ? $latestUpdate->status : 'Pending';

        // Add to stats
        $statusKey = strtolower(str_replace(' ', '_', $case->status));
        if (isset($data['stats'][$statusKey])) {
          $data['stats'][$statusKey]++;
        } else if ($case->status == 'Pending') {
          $data['stats']['open']++;
        }

        $data['cases'][] = $case;
      }
    }

    $this->view('caseworkersviews/caseworkerpages/commonpages/caserecords', $data);
  }
}
