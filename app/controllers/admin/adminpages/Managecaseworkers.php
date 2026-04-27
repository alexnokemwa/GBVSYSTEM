<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\Caseworkersindividualsignup;
use app\models\Session;

/**
 * Managecaseworkers class
 */
class Managecaseworkers extends Controller
{
    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $data = $admin->getCaseworkerData();
        $this->view('adminviews/adminpages/managecaseworkers', $data);
    }

    public function suspend($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managecaseworkers');
        }

        $caseworkerId = (int) $id;
        if ($caseworkerId > 0) {
            $admin = new Adminmodel();
            $admin->suspendCaseworkerById($caseworkerId);
            message('Case worker account suspended successfully.');
        }

        redirectadmin('managecaseworkers');
    }

    public function delete($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managecaseworkers');
        }

        $caseworkerId = (int) $id;
        if ($caseworkerId > 0) {
            $admin = new Adminmodel();
            $admin->deleteCaseworkerById($caseworkerId);
            message('Case worker account deleted successfully.');
        }

        redirectadmin('managecaseworkers');
    }

    public function activate($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managecaseworkers');
        }

        $caseworkerId = (int) $id;
        if ($caseworkerId > 0) {
            $admin = new Adminmodel();
            $admin->activateCaseworkerById($caseworkerId);
            message('Case worker account activated successfully.');
        }

        redirectadmin('managecaseworkers');
    }

    public function addcaseworker()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managecaseworkers');
        }

        $caseworker = new Caseworkersindividualsignup();
        $data = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'staff_id' => trim((string) ($_POST['staff_id'] ?? '')),
            'department' => trim((string) ($_POST['department'] ?? '')),
            'organization' => trim((string) ($_POST['organization'] ?? '')),
            'orgid' => (int) ($_POST['orgid'] ?? 0),
            'professional_role' => trim((string) ($_POST['professional_role'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone_number' => trim((string) ($_POST['phone_number'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
            'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
        ];

        if (!$caseworker->validate($data)) {
            $firstError = !empty($caseworker->errors) ? reset($caseworker->errors) : 'Please check the input fields and try again.';
            message((string) $firstError);
            redirectadmin('managecaseworkers');
        }

        $insertData = $data;
        unset($insertData['confirm_password']);
        $insertData['password'] = password_hash($insertData['password'], PASSWORD_DEFAULT);
        $insertData['status'] = 'active';
        $caseworker->insert($insertData);

        message('Case worker account created successfully.');
        redirectadmin('managecaseworkers');
    }

    public function exportcaseworkers()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $workers = $admin->getCaseworkersOnly();

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Case Workers List</title><style>
            body{font-family:Arial,sans-serif;padding:24px;color:#222;}
            h2{margin:0 0 6px;}
            p{margin:0 0 16px;color:#666;}
            table{width:100%;border-collapse:collapse;font-size:13px;}
            th,td{border:1px solid #ddd;padding:8px;text-align:left;}
            th{background:#f5f5f5;}
            @media print {.no-print{display:none;}}
        </style></head><body>';
        echo '<button class="no-print" onclick="window.print()" style="margin-bottom:12px;">Print</button>';
        echo '<h2>Case Workers List</h2>';
        echo '<p>Generated on ' . date('M d, Y H:i') . '</p>';
        echo '<table><thead><tr>
                <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Department</th><th>Organization</th><th>Status</th><th>Joined</th>
              </tr></thead><tbody>';

        if (!empty($workers)) {
            $i = 1;
            foreach ($workers as $worker) {
                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td>' . esc((string) $worker->full_name) . '</td>';
                echo '<td>' . esc((string) $worker->email) . '</td>';
                echo '<td>' . esc((string) $worker->phone_number) . '</td>';
                echo '<td>' . esc((string) $worker->professional_role) . '</td>';
                echo '<td>' . esc((string) $worker->department) . '</td>';
                echo '<td>' . esc((string) $worker->organization) . '</td>';
                echo '<td>' . esc(ucfirst((string) $worker->status)) . '</td>';
                echo '<td>' . esc(date('M d, Y', strtotime((string) $worker->created_at))) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="9">No case workers found.</td></tr>';
        }

        echo '</tbody></table></body></html>';
        die;
    }
}
