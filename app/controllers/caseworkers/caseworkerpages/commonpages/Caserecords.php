<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Caseworkersorganizationsignup;
use app\models\Pager;
use app\models\Session;

/**
 * Caserecords  class
 */
class Caserecords extends Controller
{
  private function getLatestCaseUpdate(Caseupdatemodel $caseUpdateModel, $caseId)
  {
    $caseUpdateModel->order_column = 'created_at';
    $caseUpdateModel->order_type = 'desc';
    $updates = $caseUpdateModel->where(['caseid' => $caseId]);

    return $updates[0] ?? null;
  }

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
    $data['user'] = $ses->user();
    $data['cases'] = [];
    $data['all_cases'] = [];
    $data['total_cases'] = 0;
    $data['stats'] = [
      'open' => 0,
      'resolved' => 0,
      'under_review' => 0
    ];

    if ($cases) {
      foreach ($cases as $case) {
        $latestUpdate = $this->getLatestCaseUpdate($caseUpdateModel, $case->caseid);
        $case->latest_update = $latestUpdate;
        $case->status = $latestUpdate->status ?? 'Pending';
        $case->latest_description = $latestUpdate->update_description ?? $case->description ?? 'No updates recorded';

        $normalizedStatus = strtolower(trim((string) $case->status));

        if ($normalizedStatus === 'pending') {
          $data['stats']['open']++;
        } elseif ($normalizedStatus === 'closed') {
          $data['stats']['resolved']++;
        } else {
          $data['stats']['under_review']++;
        }

        $data['cases'][] = $case;
      }
    }

    $data['all_cases'] = $data['cases'];
    $pager = new Pager(5);
    $data['total_cases'] = count($data['cases']);
    $data['cases'] = array_slice($data['cases'], $pager->offset, $pager->limit);
    $data['pager'] = $pager;

    $this->view('caseworkersviews/caseworkerpages/commonpages/caserecords', $data);
  }
}
