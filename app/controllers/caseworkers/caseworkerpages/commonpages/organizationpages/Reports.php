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
use app\models\User;

/**
 * Reports class
 */
class Reports extends Controller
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

        $orgid = $ses->user('orgid');
        $org = $orgModel->first(['orgid' => $orgid]);

        $county = $org ? $org->county : $ses->user('county');
        $ward = $org ? $org->ward : $ses->user('ward');
        $village = $org ? $org->village : $ses->user('village');

        // Get filter parameters from GET request
        $date_from = $_GET['date_from'] ?? '';
        $date_to = $_GET['date_to'] ?? '';
        $filter_status = $_GET['status'] ?? '';
        $filter_type = $_GET['type'] ?? '';
        $filter_caseworker = $_GET['caseworker'] ?? '';

        // Build base query conditions
        $conditions = [
            'orgid' => $orgid,
            'county' => $county,
            'ward' => $ward,
            'village' => $village
        ];

        // Fetch all cases matching org location
        $cases = $caseModel->where($conditions);

        $data = [];
        $data['user'] = $ses->user();
        $data['org_name'] = $org ? $org->org_name : 'GBV System';
        $data['reports'] = [];
        $data['total_reports'] = 0;
        $data['completed_reports'] = 0;
        $data['draft_reports'] = 0;
        $data['reports_this_month'] = 0;

        // Filter values to pass back to view
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;
        $data['filter_status'] = $filter_status;
        $data['filter_type'] = $filter_type;
        $data['filter_caseworker'] = $filter_caseworker;

        $currentMonth = date('Y-m');

        if ($cases) {
            foreach ($cases as $case) {
                // Get latest update for status
                $caseUpdateModel->order_column = 'created_at';
                $caseUpdateModel->order_type = 'desc';
                $caseUpdateModel->limit = 1;
                $updates = $caseUpdateModel->where(['caseid' => $case->caseid]);
                $latestUpdate = $updates[0] ?? null;

                $status = $latestUpdate ? strtolower(trim($latestUpdate->status)) : 'pending';
                $case->status = $latestUpdate ? $latestUpdate->status : 'Pending';
                $case->latest_description = $latestUpdate ? $latestUpdate->update_description : 'No updates recorded';
                $case->latest_update_date = $latestUpdate ? $latestUpdate->created_at : null;

                // Map fields for report display
                $case->title = $case->incident_type;
                $case->report_type = ucfirst(strtolower($case->incident_type));
                $case->created_at = $case->incident_date;

                // Get created by name
                if ($case->userid) {
                    $userModel = new User();
                    $user = $userModel->first(['userid' => $case->userid]);
                    $case->created_by_name = $user ? $user->name : 'N/A';
                } else {
                    $case->created_by_name = 'N/A';
                }

                // Apply date filter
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

                // Apply status filter
                $statusKey = '';
                if (in_array($status, ['closed', 'resolved', 'verified'])) {
                    $statusKey = 'completed';
                } elseif (in_array($status, ['pending', 'draft'])) {
                    $statusKey = 'draft';
                } else {
                    $statusKey = 'in_progress';
                }
                if (!empty($filter_status) && $statusKey !== $filter_status) {
                    continue;
                }

                // Apply type filter
                $typeKey = strtolower($case->incident_type ?? '');
                if (!empty($filter_type)) {
                    $filterTypeLower = strtolower($filter_type);
                    if (!str_contains($typeKey, $filterTypeLower)) {
                        continue;
                    }
                }

                // Apply caseworker filter
                if (!empty($filter_caseworker)) {
                    if (!isset($case->caseworker_id) || $case->caseworker_id != $filter_caseworker) {
                        continue;
                    }
                }

                // Status counts for stats
                if (in_array($status, ['closed', 'resolved', 'verified'])) {
                    $data['completed_reports']++;
                } elseif (in_array($status, ['pending', 'draft'])) {
                    $data['draft_reports']++;
                }

                // This month count
                if (date('Y-m', strtotime($case->incident_date)) === $currentMonth) {
                    $data['reports_this_month']++;
                }

                $data['reports'][] = $case;
            }
        }

        $data['total_reports'] = count($data['reports']);

        // Fetch caseworkers for report attribution
        $caseworkers = $cwModel->where(['orgid' => $orgid]);
        $data['caseworkers'] = $caseworkers ?: [];

        $this->view('caseworkersviews/caseworkerpages/commonpages/organization/reports', $data);
    }
}
