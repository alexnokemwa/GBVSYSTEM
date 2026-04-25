<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;

/**
 * Manageorganization class
 */
class Manageorganization extends Controller
{
    public function index()
    {
        $admin = new Adminmodel();
        $data = $admin->getOrganizationData();
        $this->view('adminviews/adminpages/manageorganization', $data);
    }

    public function delete($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('manageorganization');
        }

        $orgId = (int) $id;
        if ($orgId > 0) {
            $admin = new Adminmodel();
            $admin->deleteOrganizationById($orgId);
            message('Organization deleted successfully.');
        }

        redirectadmin('manageorganization');
    }

    /**
     * Toggle organization status (approve/suspend/activate)
     */
    public function togglestatus()
    {
        $orgId = (int) ($_GET['id'] ?? 0);
        if ($orgId <= 0) {
            message('Invalid organization ID.');
            redirectadmin('manageorganization');
        }

        $admin = new Adminmodel();
        $org = $admin->getRow("SELECT status FROM organizations WHERE orgid = ?", [$orgId]);

        if (!$org) {
            message('Organization not found.');
            redirectadmin('manageorganization');
        }

        $currentStatus = strtolower(trim($org->status ?? 'pending'));
        if ($currentStatus === 'active') {
            $newStatus = 'suspended';
        } elseif ($currentStatus === 'pending') {
            $newStatus = 'active';
        } else {
            $newStatus = 'active';
        }

        $admin->query("UPDATE organizations SET status = ? WHERE orgid = ?", [$newStatus, $orgId]);

        $statusLabel = ($newStatus === 'active') ? 'approved' : 'suspended';
        message("Organization {$statusLabel} successfully.");

        redirectadmin('manageorganization');
    }

    public function addorganization()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('manageorganization');
        }

        $admin = new Adminmodel();
        $data = [
            'org_name' => trim((string) ($_POST['org_name'] ?? '')),
            'org_email' => trim((string) ($_POST['org_email'] ?? '')),
            'org_type' => trim((string) ($_POST['org_type'] ?? '')),
            'admin_name' => trim((string) ($_POST['admin_name'] ?? '')),
            'county' => trim((string) ($_POST['county'] ?? '')),
            'ward' => trim((string) ($_POST['ward'] ?? '')),
        ];

        $admin->query("
            INSERT INTO organizations (org_name, org_email, org_type, admin_name, county, ward, date_created)
            VALUES (:org_name, :org_email, :org_type, :admin_name, :county, :ward, NOW())
        ", $data);

        message('Organization registered successfully.');
        redirectadmin('manageorganization');
    }

    public function exportorganizations()
    {
        $admin = new Adminmodel();
        $organizations = $admin->getOrganizationsOnly();

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Organizations List</title><style>
            body{font-family:Arial,sans-serif;padding:24px;color:#222;}
            h2{margin:0 0 6px;}
            p{margin:0 0 16px;color:#666;}
            table{width:100%;border-collapse:collapse;font-size:13px;}
            th,td{border:1px solid #ddd;padding:8px;text-align:left;}
            th{background:#f5f5f5;}
            @media print {.no-print{display:none;}}
        </style></head><body>';
        echo '<button class="no-print" onclick="window.print()" style="margin-bottom:12px;">Print</button>';
        echo '<h2>Organizations List</h2>';
        echo '<p>Generated on ' . date('M d, Y H:i') . '</p>';
        echo '<table><thead><tr>
                <th>#</th><th>Organization</th><th>Email</th><th>Type</th><th>Admin</th><th>County</th><th>Ward</th><th>Registered</th>
              </tr></thead><tbody>';

        if (!empty($organizations)) {
            $i = 1;
            foreach ($organizations as $org) {
                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td>' . esc((string) $org->org_name) . '</td>';
                echo '<td>' . esc((string) $org->org_email) . '</td>';
                echo '<td>' . esc((string) $org->org_type) . '</td>';
                echo '<td>' . esc((string) $org->admin_name) . '</td>';
                echo '<td>' . esc((string) $org->county) . '</td>';
                echo '<td>' . esc((string) $org->ward) . '</td>';
                echo '<td>' . esc(date('M d, Y', strtotime((string) $org->date_created))) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="8">No organizations found.</td></tr>';
        }

        echo '</tbody></table></body></html>';
        die;
    }
}
