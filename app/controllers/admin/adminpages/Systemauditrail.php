<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\Session;

/**
 * Systemauditrail class
 */
class Systemauditrail extends Controller
{
    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $data = $admin->getAuditTrailData();
        $this->view('adminviews/adminpages/systemauditrail', $data);
    }

    public function exportaudits()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $events = $admin->getAuditEventsOnly();

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Audit Trail Report</title><style>
            body{font-family:Arial,sans-serif;padding:24px;color:#222;}
            h2{margin:0 0 6px;}
            p{margin:0 0 16px;color:#666;}
            table{width:100%;border-collapse:collapse;font-size:13px;}
            th,td{border:1px solid #ddd;padding:8px;text-align:left;}
            th{background:#f5f5f5;}
            @media print {.no-print{display:none;}}
        </style></head><body>';
        echo '<button class="no-print" onclick="window.print()" style="margin-bottom:12px;">Print</button>';
        echo '<h2>Audit Trail Report</h2>';
        echo '<p>Generated on ' . date('M d, Y H:i') . '</p>';
        echo '<table><thead><tr>
                <th>#</th><th>Timestamp</th><th>User</th><th>Action</th><th>Case</th><th>Status</th>
              </tr></thead><tbody>';

        if (!empty($events)) {
            $i = 1;
            foreach ($events as $event) {
                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td>' . esc(date('Y-m-d H:i:s', strtotime((string) $event->created_at))) . '</td>';
                echo '<td>' . esc((string) ($event->user_name ?: 'System')) . '</td>';
                echo '<td>' . esc((string) $event->update_description) . '</td>';
                echo '<td>' . esc((string) ($event->case_number ?: ('Case #' . $event->caseid))) . '</td>';
                echo '<td>' . esc(ucfirst((string) $event->status)) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="6">No audit events found.</td></tr>';
        }

        echo '</tbody></table></body></html>';
        die;
    }
}
