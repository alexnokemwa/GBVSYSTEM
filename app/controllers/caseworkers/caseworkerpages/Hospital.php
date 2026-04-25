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

    // Get current caseworker ID for personal case filtering
    $currentCaseworkerId = $ses->user('caseworkerid');

    // Get referrals for this organization
    $referrals = $referralModel->where(['receiving_org_id' => $orgid]);

    // Get cases referred to this organization and attach referral object
    $allCases = [];
    $referralCases = [];
    if ($referrals) {
      foreach ($referrals as $ref) {
        $case = $caseModel->first(['caseid' => $ref->case_id]);
        if ($case) {
          $case->referral = $ref;
          $allCases[] = $case;

          // Track pending referrals separately (unassigned)
          if ($ref->status === 'pending') {
            $referralCases[] = $case;
          }
        }
      }
    }

    $data['user'] = $ses->user();
    $data['referrals'] = $referrals ?? [];
    $data['new_cases'] = $referralCases; // pending referrals only
    $data['active_files'] = [];
    $data['total_resolved'] = 0;

    if ($allCases) {
      foreach ($allCases as $case) {
        $latest = $caseUpdateModel->first(['caseid' => $case->caseid]);
        $status = $latest ? $latest->status : 'Pending';

        // Show only cases assigned to this caseworker in active files
        $assignedToMe = ($case->referral && $case->referral->receiving_caseworker_id == $currentCaseworkerId);

        if ($status == 'Pending') {
          // Pending cases already in $new_cases
        } elseif ($status == 'In Progress' || $status == 'Medical Exam') {
          if ($assignedToMe) {
            $case->latest_update = $latest;
            $data['active_files'][] = $case;
          }
        } elseif ($status == 'Resolved') {
          $data['total_resolved']++;
        }
      }
    }

    $data['total_reports'] = count($allCases);
    $data['resolved_percent'] = ($data['total_reports'] > 0) ? round(($data['total_resolved'] / $data['total_reports']) * 100) : 0;

    // Stats for dashboard cards
    $data['stats'] = [
      'critical' => count($data['new_cases']), // New referrals are critical priority
    ];

    // Pass all cases and partners for the referral modal
    $data['all_cases'] = $allCases ?? [];
    $allOrgs = $orgModel->where(['county' => $county]);
    $data['partners'] = $allOrgs ? $allOrgs : [];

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
