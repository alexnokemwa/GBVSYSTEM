<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Caseworkersorganizationsignup;
use app\models\Caseworkersindividualsignup;
use app\models\Pager;
use app\models\Session;

/**
 * Incidentreports  class
 */
class Incidentreports extends Controller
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
    $caseUpdateModel = new Caseupdatemodel();
    $orgModel = new Caseworkersorganizationsignup();
    $caseworkerModel = new Caseworkersindividualsignup();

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
    $data['user'] = $ses->user();
    $data['cases'] = [];
    $data['all_cases'] = [];
    $data['total_cases'] = 0;
    $data['stats'] = [
      'critical' => 0,
      'pending' => 0,
      'resolved' => 0
    ];
    $data['hotspots'] = [];
    $data['staffing_readiness'] = [];

    $hotspotSourceCases = $caseModel->where([
      'county' => $county,
      'ward' => $ward
    ]);

$hotspots = [];
    if ($hotspotSourceCases) {
      foreach ($hotspotSourceCases as $hotspotCase) {
        $villageName = trim((string) ($hotspotCase->village ?? ''));
        $wardName = trim((string) ($hotspotCase->ward ?? ''));
        
        if (empty($villageName)) {
          $villageName = $wardName ?: 'Unknown Area';
        }
        
        $locationKey = $villageName . '|' . $wardName;

        if (!isset($hotspots[$locationKey])) {
          $hotspots[$locationKey] = (object) [
            'village' => $villageName,
            'ward' => $wardName,
            'count' => 0,
            'critical_count' => 0,
            'latitude_total' => 0,
            'longitude_total' => 0,
            'coordinate_count' => 0,
          ];
        }

        $hotspots[$locationKey]->count++;

        $normalizedPriority = strtolower(trim((string) ($hotspotCase->priority ?? 'standard')));
        if ($normalizedPriority === 'critical') {
          $hotspots[$locationKey]->critical_count++;
        }

        if ($hotspotCase->latitude !== null && $hotspotCase->latitude !== '' && $hotspotCase->longitude !== null && $hotspotCase->longitude !== '') {
          $hotspots[$locationKey]->latitude_total += (float) $hotspotCase->latitude;
          $hotspots[$locationKey]->longitude_total += (float) $hotspotCase->longitude;
          $hotspots[$locationKey]->coordinate_count++;
        }
      }
    }

    foreach ($hotspots as $hotspot) {
      $hotspot->latitude = $hotspot->coordinate_count > 0 ? $hotspot->latitude_total / $hotspot->coordinate_count : null;
      $hotspot->longitude = $hotspot->coordinate_count > 0 ? $hotspot->longitude_total / $hotspot->coordinate_count : null;
      unset($hotspot->latitude_total, $hotspot->longitude_total, $hotspot->coordinate_count);
    }

usort($hotspots, function ($a, $b) {
      return [$b->critical_count, $b->count] <=> [$a->critical_count, $a->count];
    });
    $data['hotspots'] = array_slice($hotspots, 0, 10);

    $staffingRoles = [
      'Police Officer' => ['label' => 'Police Team', 'icon' => 'local_police'],
      'Community Worker' => ['label' => 'Counseling Team', 'icon' => 'psychology'],
      'Legal Assistance' => ['label' => 'Legal Aid', 'icon' => 'gavel'],
      'Doctor' => ['label' => 'Emergency Medics', 'icon' => 'local_hospital'],
    ];
    $staffingSummary = [];

    foreach ($staffingRoles as $role => $meta) {
      $staffingSummary[$role] = (object) [
        'role' => $role,
        'label' => $meta['label'],
        'icon' => $meta['icon'],
        'active' => 0,
        'pending' => 0,
        'suspended' => 0,
      ];
    }

    $orgCaseworkers = [];
    if ($ses->user('orgid')) {
      $orgCaseworkers = $caseworkerModel->where(['orgid' => $ses->user('orgid')]);
    }

    if ($orgCaseworkers) {
      foreach ($orgCaseworkers as $caseworker) {
        $role = $caseworker->professional_role ?? '';
        if (!isset($staffingSummary[$role])) {
          continue;
        }

        $status = strtolower(trim((string) ($caseworker->status ?? 'pending')));
        if (!isset($staffingSummary[$role]->{$status})) {
          continue;
        }

        $staffingSummary[$role]->{$status}++;
      }
    }

    $data['staffing_readiness'] = array_values($staffingSummary);

    if ($cases) {
      foreach ($cases as $case) {
        $latestUpdate = $this->getLatestCaseUpdate($caseUpdateModel, $case->caseid);
        $case->latest_update = $latestUpdate;
        $case->status = $latestUpdate->status ?? 'Pending';
        $case->latest_description = $latestUpdate->update_description ?? $case->description ?? 'No updates recorded';

        $normalizedStatus = strtolower(trim((string) $case->status));
        $priority = $case->priority ?? 'Standard';
        $normalizedPriority = strtolower(trim((string) $priority));

        if ($normalizedPriority === 'critical') {
          $data['stats']['critical']++;
        }

        if ($normalizedStatus === 'pending') {
          $data['stats']['pending']++;
        } elseif ($normalizedStatus === 'closed') {
          $data['stats']['resolved']++;
        }

        $data['cases'][] = $case;
      }
    }

    $data['all_cases'] = $data['cases'];
    $pager = new Pager(5);
    $data['total_cases'] = count($data['cases']);
    $data['cases'] = array_slice($data['cases'], $pager->offset, $pager->limit);
    $data['pager'] = $pager;

    $this->view('caseworkersviews/caseworkerpages/commonpages/incidentreports', $data);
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
      $caseUpdateModel->order_column = 'created_at';
      $caseUpdateModel->order_type = 'desc';
      $case->updates = $caseUpdateModel->where(['caseid' => $id]);
      $case->latest_update = $case->updates[0] ?? null;
      $case->created_at_fmt = date("F j, Y, g:i a", strtotime($case->created_at));

      header('Content-Type: application/json');
      echo json_encode($case);
      exit;
    }

    echo json_encode(['error' => 'Case not found']);
    exit;
  }
}
