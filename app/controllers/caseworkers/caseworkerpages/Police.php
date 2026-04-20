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
 * Police class
 */
class Police extends Controller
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

    // Get locality
    $orgid = $ses->user('orgid');
    $org = $orgModel->first(['orgid' => $orgid]);

    $county = $org ? $org->county : $ses->user('county');
    $ward = $org ? $org->ward : $ses->user('ward');
    $village = $org ? $org->village : $ses->user('village');

    // 1. Fetch New Incoming Cases (Pending)
    $allCases = $caseModel->where([
      'county' => $county,
      'ward' => $ward,
      'village' => $village
    ]);

    $data['new_cases'] = [];
    $data['active_files'] = [];
    $data['total_resolved'] = 0;

    if ($allCases) {
      foreach ($allCases as $case) {
        // Fetch latest status
        $latest = $caseUpdateModel->first(['caseid' => $case->caseid]);
        $status = $latest ? $latest->status : 'Pending';

        if ($status == 'Pending') {
          $data['new_cases'][] = $case;
        } elseif ($status == 'In Progress' || $status == 'Under Investigation') {
          $case->latest_update = $latest;
          $data['active_files'][] = $case;
        } elseif ($status == 'Resolved') {
          $data['total_resolved']++;
        }
      }
    }

    $data['total_reports'] = $allCases ? count($allCases) : 0;
    $data['resolved_percent'] = ($data['total_reports'] > 0) ? round(($data['total_resolved'] / $data['total_reports']) * 100) : 0;
    $data['user'] = $ses->user();

    $this->view('caseworkersviews/caseworkerpages/police', $data);
  }
}
