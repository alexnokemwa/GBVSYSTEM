<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\Session;

/**
 * Managesignupcodes class
 */
class Managesignupcodes extends Controller
{
    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $data = $admin->getSignupCodesData();
        $this->view('adminviews/adminpages/managesignupcodes', $data);
    }

    public function exportcodes()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $signup_codes = $admin->query("
            SELECT signupid, role, status, created_at, expires_at, used_at 
            FROM admin_signup_codes 
            ORDER BY created_at DESC
        ") ?: [];

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Signup Codes List</title><style>
            body{font-family:Arial,sans-serif;padding:24px;color:#222;}
            h2{margin:0 0 6px;}
            p{margin:0 0 16px;color:#666;}
            table{width:100%;border-collapse:collapse;font-size:13px;}
            th,td{border:1px solid #ddd;padding:8px;text-align:left;}
            th{background:#f5f5f5;}
            @media print {.no-print{display:none;}}
        </style></head><body>';
        echo '<button class="no-print" onclick="window.print()" style="margin-bottom:12px;">Print</button>';
        echo '<h2>Admin Signup Codes</h2>';
        echo '<p>Generated on ' . date('M d, Y H:i') . '</p>';
        echo '<table><thead><tr>
                <th>#</th><th>Code</th><th>Role</th><th>Status</th><th>Created</th><th>Expires</th><th>Used At</th>
              </tr></thead><tbody>';

        if (!empty($signup_codes)) {
            foreach ($signup_codes as $i => $code) {
                echo '<tr>';
                echo '<td>' . ($i + 1) . '</td>';
                echo '<td>' . esc($code->signupid) . '</td>';
                echo '<td>' . esc(ucwords(str_replace('_', ' ', $code->role))) . '</td>';
                echo '<td>' . esc(ucfirst($code->status)) . '</td>';
                echo '<td>' . date('M d, Y', strtotime((string) $code->created_at)) . '</td>';
                echo '<td>' . ($code->expires_at ? date('M d, Y', strtotime((string) $code->expires_at)) : 'Never') . '</td>';
                echo '<td>' . ($code->used_at ? date('M d, Y H:i', strtotime((string) $code->used_at)) : '-') . '</td>';
                echo '</tr>';
            }
        }
        echo '</tbody></table></body></html>';
        die;
    }

    public function create()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managesignupcodes');
        }

        $admin = new Adminmodel();
        $signupid = trim($_POST['signupid'] ?? '');
        $role = $_POST['role'] ?? 'super_admin';
        $expires_at = $_POST['expires_at'] ?? null;

        if (empty($signupid)) {
            message('Signup ID is required', 'error');
            redirectadmin('managesignupcodes/create');
            return;
        }

        // Check if signupid already exists
        $existing = $admin->getRow("SELECT id FROM admin_signup_codes WHERE signupid = :signupid", ['signupid' => $signupid]);
        if ($existing) {
            message('Signup ID already exists', 'error');
            redirectadmin('managesignupcodes/create');
            return;
        }

        $admin->query(
            "INSERT INTO admin_signup_codes (signupid, role, expires_at, created_at) 
             VALUES (:signupid, :role, :expires_at, NOW())",
            [
                'signupid' => $signupid,
                'role' => $role,
                'expires_at' => $expires_at ?: null
            ]
        );

        message('Signup code created successfully', 'success');
        redirectadmin('managesignupcodes');
    }

    public function revoke($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managesignupcodes');
        }

        $id = (int) $id;
        if ($id > 0) {
            $admin = new Adminmodel();
            $admin->query(
                "UPDATE admin_signup_codes SET status = 'revoked' WHERE id = :id AND status = 'active'",
                ['id' => $id]
            );
            message('Signup code revoked successfully', 'success');
        }

        redirectadmin('managesignupcodes');
    }

    public function delete($id = null)
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectadmin('managesignupcodes');
        }

        $id = (int) $id;
        if ($id > 0) {
            $admin = new Adminmodel();
            $admin->query("DELETE FROM admin_signup_codes WHERE id = :id", ['id' => $id]);
            message('Signup code deleted successfully', 'success');
        }

        redirectadmin('managesignupcodes');
    }
}
