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
 * Counseling class
 */
class Counseling extends Controller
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

    $orgid = $ses->user('orgid');
    $org = $orgModel->first(['orgid' => $orgid]);

    $county = $org ? $org->county : $ses->user('county');
    $ward = $org ? $org->ward : $ses->user('ward');
    $village = $org ? $org->village : $ses->user('village');
    $orgid = $ses->user('orgid');

    // Get cases referred to this organization
    $referralModel = new \app\models\Referralmodel();
    $referrals = $referralModel->where(['receiving_org_id' => $orgid]);
    
    $allCases = [];
    if ($referrals) {
      foreach ($referrals as $ref) {
        $case = $caseModel->first(['caseid' => $ref->case_id]);
        if ($case) {
          $allCases[] = $case;
        }
      }
    }

    $data['user'] = $ses->user();
    $data['new_cases'] = [];
    $data['active_files'] = [];
    $data['total_resolved'] = 0;

    if ($allCases) {
      foreach ($allCases as $case) {
        $latest = $caseUpdateModel->first(['caseid' => $case->caseid]);
        $status = $latest ? $latest->status : 'Pending';

        if ($status == 'Pending') {
          $data['new_cases'][] = $case;
        } elseif ($status == 'In Progress' || $status == 'Counseling') {
          $case->latest_update = $latest;
          $data['active_files'][] = $case;
        } elseif ($status == 'Resolved') {
          $data['total_resolved']++;
        }
      }
    }

    $data['total_reports'] = count($allCases);
    $data['resolved_percent'] = ($data['total_reports'] > 0) ? round(($data['total_resolved'] / $data['total_reports']) * 100) : 0;

    $this->view('caseworkersviews/caseworkerpages/counselingcenter', $data);
  }
}
