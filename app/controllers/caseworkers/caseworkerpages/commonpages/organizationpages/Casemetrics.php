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
 * Casemetrics class
 */
class Casemetrics extends Controller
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

        // Get filter parameters from GET request
        $date_from = $_GET['date_from'] ?? '';
        $date_to = $_GET['date_to'] ?? '';

        // Fetch all cases in this organization
        $cases = $caseModel->where([
            'orgid' => $orgid,
            'county' => $county,
            'ward' => $ward,
            'village' => $village
        ]);

        $data = [];
        $data['user'] = $ses->user();
        $data['org_name'] = $org ? $org->org_name : 'GBV System';
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;
        $data['total_cases'] = 0;
        $data['metrics'] = [
            'physical' => 0,
            'emotional' => 0,
            'financial' => 0,
            'sexual' => 0
        ];
        $data['status_breakdown'] = [
            'pending' => 0,
            'in_progress' => 0,
            'resolved' => 0,
            'referred' => 0
        ];
        $data['monthly_trend'] = [];
        $data['ward_breakdown'] = [];

        if ($cases) {
            foreach ($cases as $case) {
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

                $data['total_cases']++;

                // Get latest update status for this case
                $caseUpdateModel->order_column = 'created_at';
                $caseUpdateModel->order_type = 'desc';
                $caseUpdateModel->limit = 1;
                $updates = $caseUpdateModel->where(['caseid' => $case->caseid]);
                $latestUpdate = $updates[0] ?? null;
                $status = $latestUpdate ? strtolower(trim($latestUpdate->status)) : 'pending';

                // Category counts
                $type = strtolower($case->incident_type ?? '');
                if (str_contains($type, 'physical'))
                    $data['metrics']['physical']++;
                elseif (str_contains($type, 'emotional'))
                    $data['metrics']['emotional']++;
                elseif (str_contains($type, 'financial'))
                    $data['metrics']['financial']++;
                elseif (str_contains($type, 'sexual'))
                    $data['metrics']['sexual']++;

                // Status counts
                if (in_array($status, ['closed', 'resolved', 'verified'])) {
                    $data['status_breakdown']['resolved']++;
                } elseif (in_array($status, ['referred', 'ngo support', 'counseling'])) {
                    $data['status_breakdown']['referred']++;
                } elseif (in_array($status, ['in progress', 'under investigation', 'active'])) {
                    $data['status_breakdown']['in_progress']++;
                } else {
                    $data['status_breakdown']['pending']++;
                }

                // Monthly trend (by incident month)
                $month = date('Y-m', strtotime($case->incident_date));
                if (!isset($data['monthly_trend'][$month])) {
                    $data['monthly_trend'][$month] = 0;
                }
                $data['monthly_trend'][$month]++;

                // Ward breakdown
                $wardName = $case->ward ?? 'Unknown';
                if (!isset($data['ward_breakdown'][$wardName])) {
                    $data['ward_breakdown'][$wardName] = 0;
                }
                $data['ward_breakdown'][$wardName]++;
            }
        }

        // Sort monthly trend chronologically
        ksort($data['monthly_trend']);

        // Additional computed stats for UI
        $data['active_cases'] = $data['status_breakdown']['in_progress'] + $data['status_breakdown']['pending'];
        $data['resolved_cases'] = $data['status_breakdown']['resolved'];
        $data['avg_resolution_days'] = 0; // placeholder

        // Prepare case type distribution for UI (associative array type => count)
        $data['case_type_distribution'] = [
            'Physical Assault' => $data['metrics']['physical'],
            'Sexual Assault' => $data['metrics']['sexual'],
            'Psychological' => $data['metrics']['emotional'],
            'Economic Abuse' => $data['metrics']['financial'],
            'Neglect' => 0,
            'Other' => 0
        ];

        // Prepare monthly data for table (array of objects)
        $data['monthly_data'] = [];
        $prevCount = 0;
        foreach ($data['monthly_trend'] as $month => $newCount) {
            $trend = $newCount > $prevCount ? 'up' : (($newCount < $prevCount) ? 'down' : 'stable');
            $data['monthly_data'][] = (object) [
                'month_name' => date('F Y', strtotime($month)),
                'new_cases' => $newCount,
                'resolved' => 0, // not tracked yet
                'trend' => $trend
            ];
            $prevCount = $newCount;
        }

        $this->view('caseworkersviews/caseworkerpages/commonpages/organization/casemetrics', $data);
    }
}
