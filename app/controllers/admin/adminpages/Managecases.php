<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\Session;

/**
 * Managecases class
 */
class Managecases extends Controller
{
    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $data = $admin->getCaseManagementData();
        // Also get available caseworkers for referral/reassignment modals
        $data['caseworkers'] = $admin->getAvailableCaseworkers();
        $this->view('adminviews/adminpages/managecases', $data);
    }

    public function exportcases()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $cases = $admin->getCasesOnly();

        // Log the export action
        $admin->logAdminAction('export', 'Exported cases list');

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

    public function delete($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managecases');
        }

        $caseId = (int) $id;
        if ($caseId > 0) {
            $admin = new Adminmodel();
            $case = $admin->getRow("SELECT case_number FROM cases WHERE caseid = :caseid", ['caseid' => $caseId]);
            $caseNumber = $case->case_number ?? ('Case #' . $caseId);
            $admin->deleteCaseById($caseId);
            $admin->logAdminAction('delete', "Deleted case {$caseNumber} (ID: {$caseId})");
            message('Case deleted successfully.');
        }

        redirectadmin('managecases');
    }

    /**
     * Refer a case from one caseworker to another
     */
    public function refer($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managecases');
        }

        $caseId = (int) $id;
        $toCaseworkerId = (int) ($_POST['to_caseworker_id'] ?? 0);
        $notes = trim($_POST['referral_notes'] ?? '');

        if ($caseId > 0 && $toCaseworkerId > 0) {
            $admin = new Adminmodel();

            // Get current caseworker
            $case = $admin->getRow("SELECT caseworker_id FROM cases WHERE caseid = :caseid", ['caseid' => $caseId]);
            $fromCaseworkerId = $case->caseworker_id ?? 0;

            if ($fromCaseworkerId > 0 && $admin->referCase($caseId, $fromCaseworkerId, $toCaseworkerId, $notes)) {
                message('Case referred successfully.');
            } else {
                message('Failed to refer case. Please ensure the case has an assigned caseworker.', false);
            }
        } else {
            message('Invalid case ID or receiving caseworker.', false);
        }

        redirectadmin('managecases');
    }

    /**
     * Reassign a case to a different caseworker
     */
    public function reassign($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managecases');
        }

        $caseId = (int) $id;
        $newCaseworkerId = (int) ($_POST['new_caseworker_id'] ?? 0);
        $reason = trim($_POST['reassign_reason'] ?? '');

        if ($caseId > 0 && $newCaseworkerId > 0) {
            $admin = new Adminmodel();
            if ($admin->reassignCase($caseId, $newCaseworkerId, $reason)) {
                message('Case reassigned successfully.');
            } else {
                message('Failed to reassign case.', false);
            }
        } else {
            message('Invalid case ID or receiving caseworker.', false);
        }

        redirectadmin('managecases');
    }
}
