<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Managecases class
 */
class Managecases extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getCaseManagementData();
        $this->view('adminviews/adminpages/managecases', $data);
    }

    public function exportcases()
    {
        $admin = new Adminmodel();
        $cases = $admin->getCasesOnly();

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Cases List</title><style>
            body{font-family:Arial,sans-serif;padding:24px;color:#222;}
            h2{margin:0 0 6px;}
            p{margin:0 0 16px;color:#666;}
            table{width:100%;border-collapse:collapse;font-size:13px;}
            th,td{border:1px solid #ddd;padding:8px;text-align:left;}
            th{background:#f5f5f5;}
            @media print {.no-print{display:none;}}
        </style></head><body>';
        echo '<button class="no-print" onclick="window.print()" style="margin-bottom:12px;">Print</button>';
        echo '<h2>Cases List</h2>';
        echo '<p>Generated on ' . date('M d, Y H:i') . '</p>';
        echo '<table><thead><tr>
                <th>#</th><th>Case Number</th><th>Priority</th><th>Incident Type</th><th>County</th><th>Case Worker</th><th>Status</th><th>Date</th>
              </tr></thead><tbody>';

        if (!empty($cases)) {
            $i = 1;
            foreach ($cases as $case) {
                $caseNumber = $case->case_number ?: ('Case #' . $case->caseid);
                $priority = $case->priority ?: 'Standard';
                $incidentType = $case->incident_type ?: 'N/A';
                $county = $case->county ?: 'N/A';
                $workerName = $case->caseworker_name ?: 'Unassigned';
                $status = $case->latest_status ?: 'pending';
                $date = date('M d, Y', strtotime((string) $case->created_at));

                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td>' . esc((string) $caseNumber) . '</td>';
                echo '<td>' . esc((string) $priority) . '</td>';
                echo '<td>' . esc((string) $incidentType) . '</td>';
                echo '<td>' . esc((string) $county) . '</td>';
                echo '<td>' . esc((string) $workerName) . '</td>';
                echo '<td>' . esc(ucfirst((string) $status)) . '</td>';
                echo '<td>' . esc($date) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="8">No cases found.</td></tr>';
        }

        echo '</tbody></table></body></html>';
        die;
    }
}
