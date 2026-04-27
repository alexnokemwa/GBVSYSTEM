<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\Session;

/**
 * Adminhome class
 */
class Adminhome extends Controller
{
    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $dashboard = $admin->getDashboardData();
        $analytics = $admin->getAnalyticsData();

        // Merge data: counts from dashboard, charts from analytics
        $data = [
            'counts' => $dashboard['counts'] ?? (object) [],
            'recent_cases' => $dashboard['recent_cases'] ?? [],
            'recent_activity' => $dashboard['recent_activity'] ?? [],
            // Chart data
            'monthly_case_counts' => $analytics['monthly_case_counts'] ?? [],
            'county_distribution' => $analytics['county_distribution'] ?? [],
            'incident_types' => $analytics['incident_types'] ?? [],
            'priority_distribution' => $analytics['priority_distribution'] ?? [],
        ];

        $this->view('adminviews/adminpages/adminhome', $data);
    }

    public function exportreport()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $dashboardData = $admin->getDashboardData();
        $counts = $dashboardData['counts'];
        $recent_activity = $dashboardData['recent_activity'];
        $recent_cases = $dashboardData['recent_cases'];

        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Systems Overview Report</title><style>
            body{font-family:Arial,sans-serif;padding:24px;color:#222; background:#fff;}
            h2{margin:0 0 6px; font-weight:900;}
            h3{margin:0 0 16px; font-weight:700; color:#666;}
            p{margin:0 0 24px;color:#666;}
            .section{margin-bottom:32px; padding-bottom:24px; border-bottom:1px solid #eee;}
            .section:last-child{border-bottom:none;}
            .stats-grid{display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:24px;}
            .stat-box{background:#f8f9fa; padding:16px; border-radius:8px; border-left:4px solid #dc3545;}
            .stat-box h4{margin:0 0 8px; font-size:11px; text-transform:uppercase; letter-spacing:1px; color:#666;}
            .stat-box .value{font-size:24px; font-weight:700; color:#222;}
            table{width:100%;border-collapse:collapse;font-size:13px; margin-top:12px;}
            th,td{border:1px solid #ddd;padding:10px;text-align:left;}
            th{background:#f5f5f5; font-weight:600;}
            tr:nth-child(even){background:#fafafa;}
            .activity-item{border-left:3px solid #0d6efd; padding:8px 12px; margin-bottom:8px; background:#f8f9fa;}
            .activity-item .date{font-size:11px; color:#666; margin-top:4px;}
            .badge{display:inline-block; padding:2px 8px; font-size:11px; font-weight:600; border-radius:4px;}
            .badge-critical{background:#dc3545; color:#fff;}
            .badge-urgent{background:#fd7e14; color:#fff;}
            .badge-standard{background:#198754; color:#fff;}
            @media print{.no-print{display:none;}}
        </style></head><body>';
        echo '<button class="no-print" onclick="window.print()" style="margin-bottom:20px; padding:8px 16px; cursor:pointer;">Print Report</button>';
        echo '<h2>GBV Support Kenya - Systems Overview</h2>';
        echo '<p>Report generated on ' . date('F j, Y g:i a') . '</p>';

        echo '<div class="section">';
        echo '<h3>Dashboard Summary</h3>';
        echo '<div class="stats-grid">';
        echo '<div class="stat-box"><h4>Total Cases</h4><div class="value">' . number_format((int) ($counts->total_cases ?? 0)) . '</div></div>';
        echo '<div class="stat-box"><h4>Organizations</h4><div class="value">' . number_format((int) ($counts->total_organizations ?? 0)) . '</div></div>';
        echo '<div class="stat-box"><h4>Pending Workers</h4><div class="value">' . number_format((int) ($counts->pending_workers ?? 0)) . '</div></div>';
        echo '<div class="stat-box"><h4>Total Updates</h4><div class="value">' . number_format((int) ($counts->total_updates ?? 0)) . '</div></div>';
        echo '</div></div>';

        if (!empty($recent_cases)) {
            echo '<div class="section">';
            echo '<h3>Recent Cases</h3>';
            echo '<table><thead><tr><th>#</th><th>Case Number</th><th>Incident Type</th><th>County</th><th>Priority</th><th>Date</th></tr></thead><tbody>';
            foreach ($recent_cases as $i => $case) {
                $priorityClass = strtolower((string) ($case->priority ?? 'standard'));
                if ($priorityClass === 'critical')
                    $badgeClass = 'badge-critical';
                elseif ($priorityClass === 'urgent')
                    $badgeClass = 'badge-urgent';
                else
                    $badgeClass = 'badge-standard';
                echo '<tr>';
                echo '<td>' . ($i + 1) . '</td>';
                echo '<td>' . esc($case->case_number ?: ('Case #' . $case->caseid)) . '</td>';
                echo '<td>' . esc($case->incident_type) . '</td>';
                echo '<td>' . esc($case->county) . '</td>';
                echo '<td><span class="badge ' . $badgeClass . '">' . esc($case->priority ?: 'Standard') . '</span></td>';
                echo '<td>' . date('M d, Y', strtotime((string) $case->created_at)) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table></div>';
        }

        if (!empty($recent_activity)) {
            echo '<div class="section">';
            echo '<h3>Recent Activity</h3>';
            foreach ($recent_activity as $activity) {
                echo '<div class="activity-item">';
                echo '<div style="font-weight:600; font-size:14px;">' . esc($activity->status ?: 'Update Logged') . '</div>';
                echo '<div style="font-size:13px; color:#555;">' . esc(($activity->case_number ?: 'Case update') . ': ' . substr((string) $activity->update_description, 0, 100)) . '</div>';
                echo '<div class="date">' . date('M d, Y g:i a', strtotime((string) $activity->created_at)) . '</div>';
                echo '</div>';
            }
            echo '</div>';
        }

        echo '</body></html>';
        die;
    }
}
