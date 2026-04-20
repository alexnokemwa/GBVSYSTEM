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
 * Police class
 */
class Police extends Controller
{
  private function getLatestCaseUpdate(Caseupdatemodel $caseUpdateModel, $caseId)
  {
    $updates = $caseUpdateModel->where(['caseid' => $caseId], [], ['created_at' => 'DESC'], 1);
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
    $cwModel = new \app\models\Caseworkersindividualsignup();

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
    $data['new_cases_total'] = 0;

    // Fetch cases where user is lead officer
    $investigationModel = new \app\models\Investigationmodel();
    $myInvestigations = $investigationModel->where(['lead_officer_id' => $ses->user('caseworkerid'), 'status' => 'active']);
    $myInvCaseIds = $myInvestigations ? array_column($myInvestigations, 'case_id') : [];

    // Fetch cases referred to this organization
    $referralModel = new \app\models\Referralmodel();
    $myReferrals = $referralModel->where(['receiving_org_id' => $orgid, 'status' => 'pending']);
    $myRefCaseIds = $myReferrals ? array_column($myReferrals, 'case_id') : [];

    $activeCaseIds = array_unique(array_merge($myInvCaseIds, $myRefCaseIds));

    if ($allCases) {
      foreach ($allCases as $case) {
        $latest = $this->getLatestCaseUpdate($caseUpdateModel, $case->caseid);
        $status = $latest ? $latest->status : 'Pending';

        if ($status == 'Pending') {
          $data['new_cases'][] = $case;
        } elseif ($status == 'Resolved') {
          $data['total_resolved']++;
        }

        // Add to active files if specifically assigned/referred or if in progress in local area
        if (in_array($case->caseid, $activeCaseIds) || $status == 'In Progress' || $status == 'Under Investigation') {
          $case->latest_update = $latest;
          $data['active_files'][] = $case;
        }
      }
    }

    $pager = new Pager(5);
    $data['new_cases_total'] = count($data['new_cases']);
    $data['new_cases'] = array_slice($data['new_cases'], $pager->offset, $pager->limit);
    $data['new_cases_pager'] = $pager;

    // Deduplicate active files just in case
    $data['active_files'] = array_values(array_filter($data['active_files'], function ($v, $k) use ($data) {
      static $ids = [];
      if (in_array($v->caseid, $ids))
        return false;
      $ids[] = $v->caseid;
      return true;
    }, ARRAY_FILTER_USE_BOTH));

    // Filter to only truly active cases (not closed or resolved)
    $data['active_files'] = array_filter($data['active_files'], function ($case) {
      $status = $case->latest_update->status ?? 'Pending';
      return !in_array($status, ['Closed', 'Resolved']);
    });

    $data['total_reports'] = $allCases ? count($allCases) : 0;
    $data['all_cases'] = $allCases ?? [];
    $data['resolved_percent'] = ($data['total_reports'] > 0) ? round(($data['total_resolved'] / $data['total_reports']) * 100) : 0;

    // Calculate critical cases count
    $data['critical_count'] = 0;
    if (!empty($data['active_files'])) {
      foreach ($data['active_files'] as $file) {
        if (isset($file->priority) && $file->priority == 'Critical') {
          $data['critical_count']++;
        }
      }
    }

    // Calculate active response percentage (active cases / total reports)
    $data['active_response_percent'] = ($data['total_reports'] > 0) ? round((count($data['active_files']) / $data['total_reports']) * 100) : 0;

    $data['user'] = $ses->user();
    $data['county'] = $county;
    $data['ward'] = $ward;
    $data['village'] = $village;

    // Fetch all organizations for referral dropdown
    $allOrgs = $orgModel->where(['county' => $county]);
    $data['partners'] = $allOrgs ? $allOrgs : [];

    // Fetch fellow officers for investigation assignment
    $data['officers'] = $cwModel->where(['orgid' => $orgid, 'professional_role' => 'Police Officer']);


    $this->view('caseworkersviews/caseworkerpages/police', $data);
  }

  public function receive_walkin()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $caseModel = new Reportcasemodel();
      $orgModel = new Caseworkersorganizationsignup();

      // Get locality from caseworker's organization
      $orgid = $ses->user('orgid');
      $org = $orgModel->first(['orgid' => $orgid]);

      $data = $_POST;
      $data['caseworker_id'] = $ses->user('caseworkerid');
      $data['orgid'] = $orgid;

      // Fill missing fields from organization/session
      $data['county'] = $org ? $org->county : $ses->user('county');
      $data['ward'] = $org ? $org->ward : $ses->user('ward');
      $data['village'] = $org ? $org->village : $ses->user('village');

      // Add default reporting mode
      $data['reporting_mode'] = 'registered';

      // We need to implement recordWalkInCase or just use recordcase with no files
      // Since recordcase handles multiple things, we'll try to use it with empty files array
      $result = $caseModel->recordcase($data, ['evidence_file_path' => ['name' => [0 => '']]]);

      if ($result) {
        message("Case received successfully! Case Number: " . $result['case_number']);
      } else {
        $errorMsg = "Failed to record case. ";
        if (!empty($caseModel->errors)) {
          $errorMsg .= implode(", ", $caseModel->errors);
        }
        message($errorMsg);
      }
    }

    redirectcaseworker('police');
  }

  public function refer_case()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $referralModel = new \app\models\Referralmodel();
      $caseUpdateModel = new \app\models\Caseupdatemodel();
      $orgModel = new \app\models\Caseworkersorganizationsignup();

      $data = $_POST;
      $data['referring_caseworker_id'] = $ses->user('caseworkerid');
      $data['status'] = 'pending';

      if ($referralModel->createReferral($data)) {
        // Fetch target org name for the update message
        $targetOrg = $orgModel->first(['orgid' => $data['receiving_org_id']]);
        $orgName = $targetOrg ? $targetOrg->org_name : 'Partner Organization';

        // Log the referral in case updates
        $updateData = [
          'caseid' => $data['case_id'],
          'caseworker_id' => $ses->user('caseworkerid'),
          'status' => 'Referred',
          'update_description' => "Case referred to {$orgName}. Priority: {$data['priority_level']}. Notes: {$data['notes']}"
        ];
        $caseUpdateModel->insert($updateData);

        // Note: Case status is already updated via case_updates table (status: Referred)
        // The case update insert above handles status tracking

        message("Case successfully referred to {$orgName}!");
      } else {
        message("Failed to refer case. " . (isset($referralModel->errors) ? implode(", ", $referralModel->errors) : ""));
      }
    }

    redirectcaseworker('police');
  }

  public function start_investigation()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $investigationModel = new \app\models\Investigationmodel();
      $caseUpdateModel = new \app\models\Caseupdatemodel();
      $cwModel = new \app\models\Caseworkersindividualsignup();

      $data = $_POST;
      $data['status'] = 'active';

      if ($investigationModel->startInvestigation($data)) {
        // Fetch lead officer name
        $leadOfficer = $cwModel->first(['caseworkerid' => $data['lead_officer_id']]);
        $officerName = $leadOfficer ? $leadOfficer->full_name : 'Assigned Officer';

        // Log the investigation in case updates
        $updateData = [
          'caseid' => $data['case_id'],
          'caseworker_id' => $ses->user('caseworkerid'),
          'status' => 'Under Investigation',
          'update_description' => "Investigation started. Lead Officer: {$officerName}. Priority: {$_POST['priority_level']}. Notes: {$_POST['investigation_notes']}"
        ];
        $caseUpdateModel->insert($updateData);

        message("Investigation started successfully! Assigned to {$officerName}");
      } else {
        message("Failed to start investigation. " . (isset($investigationModel->errors) ? implode(", ", $investigationModel->errors) : ""));
      }
    }

    redirectcaseworker('police');
  }

  public function get_case_details($id = null)
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      echo json_encode(['error' => 'Unauthorized']);
      exit;
    }

    if (!$id) {
      echo json_encode(['error' => 'No ID provided']);
      exit;
    }

    $caseModel = new Reportcasemodel();
    $caseUpdateModel = new Caseupdatemodel();

    $case = $caseModel->first(['caseid' => $id]);
    if ($case) {
      // Get all updates with newest first
      $case->updates = $caseUpdateModel->where(['caseid' => $id], [], ['created_at' => 'DESC']);
      $case->latest_update = $case->updates[0] ?? null;

      // Formatting date for JS
      $case->created_at_fmt = date("F j, Y, g:i a", strtotime($case->created_at));

      header('Content-Type: application/json');
      echo json_encode($case);
      exit;
    } else {
      echo json_encode(['error' => 'Case not found']);
      exit;
    }
  }

  public function update_case()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      redirectcaseworker('caseworkersignin');
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $caseUpdateModel = new Caseupdatemodel();

      $data = $_POST;
      // Note: userid is not set as caseworkers are not in users table, so it remains NULL

      if ($caseUpdateModel->insert($data)) {
        message("Case updated successfully!");
      } else {
        message("Failed to update case. " . (isset($caseUpdateModel->errors) ? implode(", ", $caseUpdateModel->errors) : ""));
      }
    }

    redirectcaseworker('police');
  }

  public function get_case_updates($id = null)
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
      echo json_encode(['success' => false, 'error' => 'Unauthorized']);
      exit;
    }

    if (!$id) {
      echo json_encode(['success' => false, 'error' => 'No ID provided']);
      exit;
    }

    $caseUpdateModel = new Caseupdatemodel();
    $updates = $caseUpdateModel->where(['caseid' => $id], [], ['created_at' => 'DESC'], 5); // Get latest 5 updates

    if ($updates) {
      header('Content-Type: application/json');
      echo json_encode(['success' => true, 'updates' => $updates]);
      exit;
    } else {
      echo json_encode(['success' => false, 'error' => 'No updates found']);
      exit;
    }
  }
}
