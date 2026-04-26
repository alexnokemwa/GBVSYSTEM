<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Caseworkersindividualsignup;
use app\models\Caseworkersorganizationsignup;
use app\models\Session;

/**
 * Workload class
 */
class Workload extends Controller
{
    public function index()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        $cwModel = new Caseworkersindividualsignup();
        $orgModel = new Caseworkersorganizationsignup();
        $caseModel = new Reportcasemodel();
        $caseUpdateModel = new Caseupdatemodel();

        $orgid = $ses->user('orgid');
        $org = $orgModel->first(['orgid' => $orgid]);

        $county = $org ? $org->county : $ses->user('county');
        $ward = $org ? $org->ward : $ses->user('ward');
        $village = $org ? $org->village : $ses->user('village');

        // Get filter parameters from GET request
        $date_from = $_GET['date_from'] ?? '';
        $date_to = $_GET['date_to'] ?? '';
        $filter_caseworker = $_GET['caseworker'] ?? '';

        // Fetch all caseworkers in this organization
        $caseworkers = $cwModel->where(['orgid' => $orgid]);

        // Fetch all cases in this organization
        $allCases = $caseModel->where([
            'orgid' => $orgid,
            'county' => $county,
            'ward' => $ward,
            'village' => $village
        ]);

        $data = [];
        $data['user'] = $ses->user();
        $data['org_name'] = $org ? $org->org_name : 'GBV System';
        $data['total_cases'] = $allCases ? count($allCases) : 0;
        $data['total_caseworkers'] = $caseworkers ? count($caseworkers) : 0;
        $data['caseworkers'] = $caseworkers ?: [];

        // Filter values to pass back to view
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;
        $data['filter_caseworker'] = $filter_caseworker;

        // Calculate workload per caseworker
        $data['workload_data'] = [];
        if ($caseworkers) {
            foreach ($caseworkers as $cw) {
                // Apply caseworker filter
                if (!empty($filter_caseworker) && $cw->caseworkerid != $filter_caseworker) {
                    continue;
                }

                // Get all cases assigned to this caseworker within this organization
                $cwCases = $allCases ? array_filter($allCases, function ($c) use ($cw) {
                    return $c->caseworker_id == $cw->caseworkerid;
                }) : [];

                $activeCount = 0;
                $resolvedCount = 0;

                if (!empty($cwCases)) {
                    foreach ($cwCases as $case) {
                        // Apply date filter on incident_date
                        $incidentDate = $case->incident_date ?? '';
                        if (!empty($date_from) && strtotime($incidentDate) < strtotime($date_from)) {
                            continue;
                        }
                        if (!empty($date_to)) {
                            $dateToEnd = $date_to . ' 23:59:59';
                            if (strtotime($incidentDate) > strtotime($dateToEnd)) {
                                continue;
                            }
                        }

                        // Get latest update status for this case
                        $caseUpdateModel->order_column = 'created_at';
                        $caseUpdateModel->order_type = 'desc';
                        $caseUpdateModel->limit = 1;
                        $updates = $caseUpdateModel->where(['caseid' => $case->caseid]);
                        $latestUpdate = $updates[0] ?? null;
                        $status = strtolower(trim($latestUpdate->status ?? 'pending'));

                        if (in_array($status, ['closed', 'resolved', 'verified'])) {
                            $resolvedCount++;
                        } else {
                            $activeCount++;
                        }
                    }
                }

                $data['workload_data'][] = (object) [
                    'caseworker' => $cw,
                    'active_cases' => $activeCount,
                    'pending_cases' => 0,
                    'resolved_cases' => $resolvedCount,
                    'total_cases' => $activeCount + $resolvedCount,
                    'max_capacity' => 10
                ];
            }
        }

        // Sort by total cases descending
        usort($data['workload_data'], function ($a, $b) {
            return $b->total_cases - $a->total_cases;
        });

        // Calculate org-wide stats
        $totalActive = array_sum(array_map(fn($w) => $w->active_cases, $data['workload_data']));
        $totalResolved = array_sum(array_map(fn($w) => $w->resolved_cases, $data['workload_data']));
        $data['total_active'] = $totalActive;
        $data['total_resolved'] = $totalResolved;
        $data['avg_caseload'] = $data['total_caseworkers'] > 0
            ? round($totalActive / $data['total_caseworkers'], 1)
            : 0;

        // Overloaded workers count
        $data['overloaded_count'] = 0;
        foreach ($data['workload_data'] as $wd) {
            if ($wd->active_cases > 8) {
                $data['overloaded_count']++;
            }
        }

        $this->view('caseworkersviews/caseworkerpages/commonpages/organization/workload', $data);
    }
}
