<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\Session;

/**
 * Manageorganization class
 */
class Manageorganization extends Controller
{
    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $data = $admin->getOrganizationData();
        $this->view('adminviews/adminpages/manageorganization', $data);
    }

    public function delete($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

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
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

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
        if ($currentStatus === 'approved') {
            $newStatus = 'suspended';
        } elseif ($currentStatus === 'pending') {
            $newStatus = 'approved';
        } elseif ($currentStatus === 'suspended') {
            $newStatus = 'approved';
        } else {
            $newStatus = 'approved';
        }

        $admin->query("UPDATE organizations SET status = ? WHERE orgid = ?", [$newStatus, $orgId]);

        $statusLabel = ($newStatus === 'approved') ? 'approved' : 'suspended';
        message("Organization {$statusLabel} successfully.");

        redirectadmin('manageorganization');
    }

    public function addorganization()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('manageorganization');
        }

        $orgModel = new \app\models\Caseworkersorganizationsignup();

        // Prepare data with all required fields
        $data = [
            'org_name' => trim((string) ($_POST['org_name'] ?? '')),
            'org_email' => trim((string) ($_POST['org_email'] ?? '')),
            'org_phone_number' => trim((string) ($_POST['org_phone_number'] ?? '')),
            'org_idno' => trim((string) ($_POST['org_idno'] ?? '')),
            'org_type' => trim((string) ($_POST['org_type'] ?? '')),
            'admin_name' => trim((string) ($_POST['admin_name'] ?? '')),
            'county' => trim((string) ($_POST['county'] ?? '')),
            'ward' => trim((string) ($_POST['ward'] ?? '')),
            'village' => trim((string) ($_POST['village'] ?? '')),
            'password' => bin2hex(random_bytes(8)), // Generate a random password for admin-created orgs
            'status' => 'approved', // Admin-created orgs are approved by default
        ];

        // Validate using the model's validation rules
        if ($orgModel->validate($data)) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $orgModel->insert($data);
            message('Organization registered successfully.');
        } else {
            // Store validation errors in session to display on the page
            $errorMessages = [];
            foreach ($orgModel->errors as $field => $msg) {
                $errorMessages[] = ucfirst(str_replace('_', ' ', $field)) . ': ' . $msg;
            }
            message('Validation failed: ' . implode('; ', $errorMessages));
        }

        redirectadmin('manageorganization');
    }

    public function exportorganizations()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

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
