<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Caseworkersorganizationsignup;
use app\models\Caseworkersindividualsignup;
use app\models\Referralmodel;
use app\models\Session;

/**
 * Hospital class
 */
class Hospital extends Controller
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
    $cwModel = new Caseworkersindividualsignup();
    $referralModel = new Referralmodel();

    $orgid = $ses->user('orgid');
    $org = $orgModel->first(['orgid' => $orgid]);

    $county = $org ? $org->county : $ses->user('county');
    $ward = $org ? $org->ward : $ses->user('ward');
    $village = $org ? $org->village : $ses->user('village');

    // Get referrals for this organization
    $referrals = $referralModel->where(['receiving_org_id' => $orgid]);
    
    // Get cases referred to this organization
    $allCases = [];
    $referralCases = [];
    if ($referrals) {
      foreach ($referrals as $ref) {
        $case = $caseModel->first(['caseid' => $ref->case_id]);
        if ($case) {
          $case->referral = $ref;
          $allCases[] = $case;
          
          // Track pending referrals separately
          if ($ref->status === 'pending') {
            $referralCases[] = $case;
          }
        }
      }
    }

    $data['user'] = $ses->user();
    $data['referrals'] = $referrals ?? [];
    $data['new_cases'] = [];
    $data['active_files'] = [];
    $data['total_resolved'] = 0;

    if ($allCases) {
      foreach ($allCases as $case) {
        $latest = $caseUpdateModel->first(['caseid' => $case->caseid]);
        $status = $latest ? $latest->status : 'Pending';

        if ($status == 'Pending') {
          $data['new_cases'][] = $case;
        } elseif ($status == 'In Progress' || $status == 'Medical Exam') {
          $case->latest_update = $latest;
          $data['active_files'][] = $case;
        } elseif ($status == 'Resolved') {
          $data['total_resolved']++;
        }
      }
    }

    $data['total_reports'] = count($allCases);
    $data['resolved_percent'] = ($data['total_reports'] > 0) ? round(($data['total_resolved'] / $data['total_reports']) * 100) : 0;

    $this->view('caseworkersviews/caseworkerpages/hospital', $data);
  }

  public function accept_referral()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $referralModel = new Referralmodel();
      $caseUpdateModel = new Caseupdatemodel();

      $referralId = $_POST['referral_id'] ?? null;
      $caseId = $_POST['case_id'] ?? null;
      $notes = $_POST['notes'] ?? '';
      $caseworkerId = $ses->user('caseworkerid');

      if ($referralId && $caseId) {
        // Update referral status
        $referralModel->acceptReferral($referralId, $caseworkerId, $notes);

        // Log in case updates
        $caseUpdateData = [
          'caseid' => $caseId,
          'caseworker_id' => $caseworkerId,
          'status' => 'Medical Exam',
          'update_description' => "Referral accepted. " . ($notes ? "Notes: " . $notes : "")
        ];
        $caseUpdateModel->insert($caseUpdateData);

        message("Referral accepted successfully!");
      } else {
        message("Failed to accept referral. Missing required data.");
      }
    }

    redirectcaseworker('hospital');
  }
}
