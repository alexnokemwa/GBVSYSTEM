<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\User;
use app\models\Session;

/**
 * Manageusers class
 */
class Manageusers extends Controller
{
    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $data = $admin->getUserManagementData();
        $this->view('adminviews/adminpages/manageusers', $data);
    }

    public function suspend($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('manageusers');
        }

        $userId = (int) $id;
        if ($userId > 0) {
            $admin = new Adminmodel();
            $record = $admin->getRow("SHOW COLUMNS FROM users LIKE 'status'");
            if (!$record) {
                message('Status column is missing. Run database/users_status_migration.sql first.');
                redirectadmin('manageusers');
            }
            $admin->suspendUserById($userId);
            message('User account suspended successfully.');
        }

        redirectadmin('manageusers');
    }

    public function delete($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('manageusers');
        }

        $userId = (int) $id;
        if ($userId > 0) {
            $admin = new Adminmodel();
            $admin->deleteUserById($userId);
            message('User account deleted successfully.');
        }

        redirectadmin('manageusers');
    }

    public function activate($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('manageusers');
        }

        $userId = (int) $id;
        if ($userId > 0) {
            $admin = new Adminmodel();
            $record = $admin->getRow("SHOW COLUMNS FROM users LIKE 'status'");
            if (!$record) {
                message('Status column is missing. Run database/users_status_migration.sql first.');
                redirectadmin('manageusers');
            }
            $admin->activateUserById($userId);
            message('User account activated successfully.');
        }

        redirectadmin('manageusers');
    }

    public function adduser()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('manageusers');
        }

        $user = new User();
        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'phone_number' => trim((string) ($_POST['phone_number'] ?? '')),
            'idno' => trim((string) ($_POST['idno'] ?? '')),
            'county' => trim((string) ($_POST['county'] ?? '')),
            'ward' => trim((string) ($_POST['ward'] ?? '')),
            'village' => trim((string) ($_POST['village'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
            'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
        ];

        if (!$user->validate($data)) {
            $firstError = !empty($user->errors) ? reset($user->errors) : 'Please check the input fields and try again.';
            message((string) $firstError);
            redirectadmin('manageusers');
        }

        $insertData = $data;
        unset($insertData['confirm_password']);
        $insertData['password'] = password_hash($insertData['password'], PASSWORD_DEFAULT);
        $insertData['status'] = 'active';
        $user->insert($insertData);

        message('User account created successfully.');
        redirectadmin('manageusers');
    }

    public function exportusers()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $users = $admin->getUsersOnly();

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Users List</title><style>
            body{font-family:Arial,sans-serif;padding:24px;color:#222;}
            h2{margin:0 0 6px;}
            p{margin:0 0 16px;color:#666;}
            table{width:100%;border-collapse:collapse;font-size:13px;}
            th,td{border:1px solid #ddd;padding:8px;text-align:left;}
            th{background:#f5f5f5;}
            @media print {.no-print{display:none;}}
        </style></head><body>';
        echo '<button class="no-print" onclick="window.print()" style="margin-bottom:12px;">Print</button>';
        echo '<h2>Users List</h2>';
        echo '<p>Generated on ' . date('M d, Y H:i') . '</p>';
        echo '<table><thead><tr>
                <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>ID No</th><th>County</th><th>Ward</th><th>Village</th><th>Status</th><th>Joined</th>
              </tr></thead><tbody>';

        if (!empty($users)) {
            $i = 1;
            foreach ($users as $record) {
                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td>' . esc((string) $record->name) . '</td>';
                echo '<td>' . esc((string) $record->email) . '</td>';
                echo '<td>' . esc((string) $record->phone_number) . '</td>';
                echo '<td>' . esc((string) $record->idno) . '</td>';
                echo '<td>' . esc((string) $record->county) . '</td>';
                echo '<td>' . esc((string) $record->ward) . '</td>';
                echo '<td>' . esc((string) $record->village) . '</td>';
                echo '<td>' . esc(ucfirst((string) $record->status)) . '</td>';
                echo '<td>' . esc(date('M d, Y', strtotime((string) $record->created_at))) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="10">No users found.</td></tr>';
        }

        echo '</tbody></table></body></html>';
        die;
    }
}
