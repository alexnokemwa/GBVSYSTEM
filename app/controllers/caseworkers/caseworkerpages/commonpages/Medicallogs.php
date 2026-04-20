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
 * Medicallogs  class
 */
class Medicallogs extends Controller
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

    // Filter cases (forensic logs) by locality
    $cases = $caseModel->where([
      'county' => $county,
      'ward' => $ward,
      'village' => $village
    ]);
    $data['user'] = $ses->user();
    $data = [];
    $data['cases'] = [];
    $data['stats'] = [
      'compliance' => 94.2, // Mock for now or calculate if possible
      'exams_this_month' => 0,
      'pending' => 0
    ];

    if ($cases) {
      foreach ($cases as $case) {
        // Get latest update for status
        $caseUpdateModel->order_column = 'created_at';
        $caseUpdateModel->order_type = 'desc';
        $latestUpdate = $caseUpdateModel->first(['caseid' => $case->caseid]);
        $case->status = $latestUpdate ? $latestUpdate->status : 'Pending';

        if ($case->status == 'Pending') {
          $data['stats']['pending']++;
        }

        // Count exams this month
        if (date('m', strtotime($case->incident_date)) == date('m')) {
          $data['stats']['exams_this_month']++;
        }

        $data['cases'][] = $case;
      }
    }

    $this->view('caseworkersviews/caseworkerpages/commonpages/medicallogs', $data);
  }
}
