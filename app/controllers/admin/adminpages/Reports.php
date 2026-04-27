<?php

namespace app\controllers;

defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Adminmodel;
use app\models\Session;

/**
 * Reports class - Centralized reporting hub
 */
class Reports extends Controller
{
    private $reportTypes = [
        'cases' => [
            'label' => 'Cases Report',
            'description' => 'Comprehensive case data with filters for date, county, priority, status, and incident type',
            'filters' => ['date_from', 'date_to', 'county', 'incident_type', 'priority', 'status']
        ],
        'users' => [
            'label' => 'Users Report',
            'description' => 'Survivor account registrations and profile data',
            'filters' => ['date_from', 'date_to', 'county']
        ],
        'caseworkers' => [
            'label' => 'Case Workers Report',
            'description' => 'Case worker assignments, case loads, and performance metrics',
            'filters' => ['date_from', 'status', 'department']
        ],
        'organizations' => [
            'label' => 'Organizations Report',
            'description' => 'Partner organizations and service providers',
            'filters' => ['date_from', 'date_to', 'org_type', 'county']
        ],
        'audit' => [
            'label' => 'Audit Trail Report',
            'description' => 'System activity logs and audit records',
            'filters' => ['date_from', 'date_to', 'status']
        ],
        'incidents' => [
            'label' => 'Incident Analytics',
            'description' => 'Geographic and typology analysis of incidents',
            'filters' => ['date_from', 'date_to', 'county', 'incident_type']
        ]
    ];

    public function index()
    {
        $session = new Session();
        if (!$session->isAdminLoggedIn()) {
            redirectadmin('adminsignin');
        }

        $admin = new Adminmodel();
        $selectedReport = $_GET['report'] ?? 'cases';
        $format = $_GET['format'] ?? 'html';

        if (!array_key_exists($selectedReport, $this->reportTypes)) {
            $selectedReport = 'cases';
        }

        $filters = $this->captureFilters($selectedReport);
        $counties = $admin->getDistinctCounties();
        $incidentTypes = $admin->getDistinctIncidentTypes();
        $reportData = $this->generateReport($admin, $selectedReport, $filters);

        $data = [
            'selected_report' => $selectedReport,
            'selectedReport' => $selectedReport, // also camelCase for convenience
            'report_types' => $this->reportTypes,
            'filters' => $filters,
            'data' => $reportData,
            'counties' => $counties,
            'incident_types' => $incidentTypes,
        ];

        if ($format !== 'html') {
            $this->exportReport($selectedReport, $reportData, $format, $filters);
        } else {
            $this->view('adminviews/adminpages/reports', $data);
        }
    }

    private function captureFilters(string $reportType): array
    {
        $allowed = $this->reportTypes[$reportType]['filters'] ?? [];
        $filters = [];
        foreach ($allowed as $key) {
            if (isset($_GET[$key]) && $_GET[$key] !== '') {
                $filters[$key] = trim($_GET[$key]);
            }
        }
        return $filters;
    }

    private function generateReport(Adminmodel $admin, string $reportType, array $filters): array
    {
        $params = $this->buildFilterParams($filters);
        $whereClause = $this->buildWhereClause($filters, $reportType);

        return match ($reportType) {
            'cases' => $this->getCasesReport($admin, $whereClause, $params),
            'users' => $this->getUsersReport($admin, $whereClause, $params),
            'caseworkers' => $this->getCaseworkersReport($admin, $whereClause, $params),
            'organizations' => $this->getOrganizationsReport($admin, $whereClause, $params),
            'audit' => $this->getAuditReport($admin, $whereClause, $params),
            'incidents' => $this->getIncidentsReport($admin, $whereClause, $params),
            default => $this->getCasesReport($admin, $whereClause, $params),
        };
    }

    private function buildWhereClause(array $filters, string $reportType): string
    {
        $where = "WHERE 1=1";

        switch ($reportType) {
            case 'cases':
            case 'incidents':
                if (!empty($filters['date_from']))
                    $where .= " AND c.created_at >= :date_from";
                if (!empty($filters['date_to']))
                    $where .= " AND c.created_at <= :date_to";
                if (!empty($filters['county']))
                    $where .= " AND c.county = :county";
                if (!empty($filters['incident_type']))
                    $where .= " AND c.incident_type = :incident_type";
                if (!empty($filters['priority']))
                    $where .= " AND c.priority = :priority";
                if (isset($filters['status']) && $filters['status'] !== '')
                    $where .= " AND latest.status = :status";
                break;

            case 'users':
                if (!empty($filters['date_from']))
                    $where .= " AND u.created_at >= :date_from";
                if (!empty($filters['date_to']))
                    $where .= " AND u.created_at <= :date_to";
                if (!empty($filters['county']))
                    $where .= " AND u.county = :county";
                break;

            case 'caseworkers':
                if (!empty($filters['date_from']))
                    $where .= " AND cw.created_at >= :date_from";
                if (!empty($filters['date_to']))
                    $where .= " AND cw.created_at <= :date_to";
                if (!empty($filters['status']))
                    $where .= " AND cw.status = :status";
                if (!empty($filters['department']))
                    $where .= " AND cw.department = :department";
                break;

            case 'organizations':
                if (!empty($filters['date_from']))
                    $where .= " AND o.date_created >= :date_from";
                if (!empty($filters['date_to']))
                    $where .= " AND o.date_created <= :date_to";
                if (!empty($filters['org_type']))
                    $where .= " AND o.org_type = :org_type";
                if (!empty($filters['county']))
                    $where .= " AND o.county = :county";
                break;

            case 'audit':
                if (!empty($filters['date_from']))
                    $where .= " AND cu.created_at >= :date_from";
                if (!empty($filters['date_to']))
                    $where .= " AND cu.created_at <= :date_to";
                if (isset($filters['status']) && $filters['status'] !== '')
                    $where .= " AND cu.status = :status";
                break;
        }

        return $where;
    }

    private function buildFilterParams(array $filters): array
    {
        $params = [];
        foreach ($filters as $key => $value) {
            $params[$key] = ($key === 'date_from') ? $value . ' 00:00:00' : (($key === 'date_to') ? $value . ' 23:59:59' : $value);
        }
        return $params;
    }

    private function getCasesReport(Adminmodel $admin, string $where, array $params): array
    {
        $data['rows'] = $admin->query("
            SELECT c.caseid, c.case_number, c.priority, c.county, c.incident_type, c.created_at,
                   cw.full_name AS caseworker_name, latest.status AS latest_status
            FROM cases c
            LEFT JOIN caseworkers cw ON cw.caseworkerid = c.caseworker_id
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (SELECT caseid, MAX(created_at) AS max_created_at FROM caseupdates GROUP BY caseid) cu2
                  ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $where
            ORDER BY c.created_at DESC
        ", $params) ?: [];

        $data['summary'] = $admin->getRow("
            SELECT COUNT(*) AS total,
                   SUM(CASE WHEN priority = 'Critical' THEN 1 ELSE 0 END) AS critical,
                   SUM(CASE WHEN priority = 'Urgent' THEN 1 ELSE 0 END) AS urgent,
                   COUNT(DISTINCT county) AS counties,
                   SUM(CASE WHEN latest.status = 'Open' THEN 1 ELSE 0 END) AS open,
                   SUM(CASE WHEN latest.status = 'In Progress' THEN 1 ELSE 0 END) AS in_progress,
                   SUM(CASE WHEN latest.status = 'Resolved' THEN 1 ELSE 0 END) AS resolved
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (SELECT caseid, MAX(created_at) AS max_created_at FROM caseupdates GROUP BY caseid) cu2
                  ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $where
        ", $params) ?: (object) [];

        $data['county_breakdown'] = $admin->query("
            SELECT county, COUNT(*) AS count
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (SELECT caseid, MAX(created_at) AS max_created_at FROM caseupdates GROUP BY caseid) cu2
                  ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $where
            GROUP BY county ORDER BY count DESC
        ", $params) ?: [];

        $data['incident_breakdown'] = $admin->query("
            SELECT incident_type, COUNT(*) AS count
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (SELECT caseid, MAX(created_at) AS max_created_at FROM caseupdates GROUP BY caseid) cu2
                  ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $where
            GROUP BY incident_type ORDER BY count DESC
        ", $params) ?: [];

        $data['monthly_trend'] = $admin->query("
            SELECT DATE_FORMAT(created_at, '%b %Y') AS month, COUNT(*) AS total_cases
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (SELECT caseid, MAX(created_at) AS max_created_at FROM caseupdates GROUP BY caseid) cu2
                  ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $where AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY YEAR(created_at), MONTH(created_at), DATE_FORMAT(created_at, '%b %Y')
            ORDER BY created_at ASC
        ", $params) ?: [];

        return $data;
    }

    private function getUsersReport(Adminmodel $admin, string $where, array $params): array
    {
        $data['rows'] = $admin->query("
            SELECT userid, name, email, phone_number, county, ward, village, created_at
            FROM users u $where ORDER BY created_at DESC
        ", $params) ?: [];

        $data['summary'] = $admin->getRow("
            SELECT COUNT(*) AS total, COUNT(DISTINCT county) AS counties,
                   DATE_FORMAT(MIN(created_at), '%b %Y') AS first_registration,
                   DATE_FORMAT(MAX(created_at), '%b %Y') AS latest_registration
            FROM users u $where
        ", $params) ?: (object) [];

        $data['county_breakdown'] = $admin->query("
            SELECT county, COUNT(*) AS count FROM users u $where
            GROUP BY county ORDER BY count DESC
        ", $params) ?: [];

        return $data;
    }

    private function getCaseworkersReport(Adminmodel $admin, string $where, array $params): array
    {
        $data['rows'] = $admin->query("
            SELECT cw.caseworkerid, cw.full_name, cw.email, cw.professional_role,
                   cw.department, cw.status, cw.created_at, o.org_name,
                   COALESCE(cl.case_count, 0) AS case_count
            FROM caseworkers cw
            LEFT JOIN organizations o ON o.orgid = cw.orgid
            LEFT JOIN (SELECT caseworker_id, COUNT(*) AS case_count FROM cases WHERE caseworker_id IS NOT NULL GROUP BY caseworker_id) cl
                   ON cl.caseworker_id = cw.caseworkerid
            $where ORDER BY cw.created_at DESC
        ", $params) ?: [];

        $data['summary'] = $admin->getRow("
            SELECT COUNT(*) AS total,
                   SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active,
                   SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                   SUM(CASE WHEN status = 'suspended' THEN 1 ELSE 0 END) AS suspended
            FROM caseworkers cw $where
        ", $params) ?: (object) [];

        return $data;
    }

    private function getOrganizationsReport(Adminmodel $admin, string $where, array $params): array
    {
        $data['rows'] = $admin->query("
            SELECT orgid, org_name, org_email, org_type, admin_name, county, ward, date_created
            FROM organizations o $where ORDER BY date_created DESC
        ", $params) ?: [];

        $data['summary'] = $admin->getRow("
            SELECT COUNT(*) AS total,
                   SUM(CASE WHEN org_type = 'NGO' THEN 1 ELSE 0 END) AS ngos,
                   SUM(CASE WHEN org_type LIKE '%Hospital%' OR org_type LIKE '%Medical%' THEN 1 ELSE 0 END) AS medical_facilities,
                   COUNT(DISTINCT county) AS counties_covered
            FROM organizations o $where
        ", $params) ?: (object) [];

        return $data;
    }

    private function getAuditReport(Adminmodel $admin, string $where, array $params): array
    {
        $data['rows'] = $admin->query("
            SELECT cu.updateid, cu.created_at, cu.update_description, cu.status,
                   cu.caseid, c.case_number, u.name AS user_name
            FROM caseupdates cu
            LEFT JOIN cases c ON c.caseid = cu.caseid
            LEFT JOIN users u ON u.userid = cu.userid
            $where ORDER BY cu.created_at DESC
        ", $params) ?: [];

        $data['summary'] = $admin->getRow("
            SELECT COUNT(*) AS total,
                   SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
                   SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved
            FROM caseupdates cu $where
        ", $params) ?: (object) [];

        return $data;
    }

    private function getIncidentsReport(Adminmodel $admin, string $where, array $params): array
    {
        return $this->getCasesReport($admin, $where, $params);
    }

    private function exportReport(string $reportType, array $reportData, string $format, array $filters): void
    {
        $rows = $reportData['rows'] ?? [];
        $filename = $reportType . '_report_' . date('Y-m-d_H-i-s');

        switch ($format) {
            case 'csv':
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename=' . $filename . '.csv');
                $output = fopen('php://output', 'w');
                fputcsv($output, $this->getCsvHeaders($reportType));
                foreach ($rows as $row) {
                    fputcsv($output, $this->flattenRow($reportType, $row));
                }
                fclose($output);
                exit;

            case 'print':
            default:
                header('Content-Type: text/html; charset=utf-8');
                echo '<!DOCTYPE html><html><head><title>' . ucfirst($reportType) . ' Report</title><style>
                    body{font-family:Arial,sans-serif;padding:24px;color:#222;background:#fff;}
                    h2{margin:0 0 6px;font-weight:900;}
                    p{margin:0 0 16px;color:#666;font-size:12px;}
                    table{width:100%;border-collapse:collapse;font-size:12px;margin-top:12px;}
                    th,td{border:1px solid #ddd;padding:8px;text-align:left;}
                    th{background:#f5f5f5;font-weight:600;text-transform:uppercase;font-size:10px;letter-spacing:1px;}
                    tr:nth-child(even){background:#fafafa;}
                    @media print{.no-print{display:none;}}
                </style></head><body>';
                echo '<button class="no-print" onclick="window.print()" style="margin-bottom:20px;padding:8px 16px;cursor:pointer;">Print</button>';
                echo '<h2>' . ucfirst($reportType) . ' Report</h2>';
                echo '<p>Generated on ' . date('F j, Y g:i a') . $this->buildFilterSummary($filters) . '</p>';
                echo '<table><thead><tr>' . implode('', array_map(fn($h) => '<th>' . $h . '</th>', $this->getCsvHeaders($reportType))) . '</tr></thead><tbody>';
                foreach ($rows as $row) {
                    echo '<tr>';
                    foreach ($this->flattenRow($reportType, $row) as $cell) {
                        echo '<td>' . htmlspecialchars((string) $cell) . '</td>';
                    }
                    echo '</tr>';
                }
                echo '</tbody></table></body></html>';
                exit;
        }
    }

    private function getCsvHeaders(string $reportType): array
    {
        return match ($reportType) {
            'cases' => ['Case #', 'Incident Type', 'County', 'Priority', 'Status', 'Case Worker', 'Reported Date'],
            'users' => ['User ID', 'Name', 'Email', 'Phone', 'County', 'Ward', 'Village', 'Registered'],
            'caseworkers' => ['ID', 'Full Name', 'Email', 'Role', 'Department', 'Status', 'Organization', 'Case Load', 'Joined'],
            'organizations' => ['Org Name', 'Type', 'Admin', 'Email', 'County', 'Established'],
            'audit' => ['Update ID', 'Case #', 'User', 'Description', 'Status', 'Date'],
            'incidents' => ['Case #', 'Incident Type', 'County', 'Priority', 'Status', 'Reported'],
            default => ['ID', 'Data'],
        };
    }

    private function flattenRow(string $reportType, object $row): array
    {
        return match ($reportType) {
            'cases' => [
                $row->case_number ?: ('#' . $row->caseid),
                $row->incident_type,
                $row->county,
                $row->priority,
                $row->latest_status ?: 'Unknown',
                $row->caseworker_name ?: 'Unassigned',
                date('Y-m-d', strtotime((string) $row->created_at)),
            ],
            'users' => [
                $row->userid,
                $row->name,
                $row->email,
                $row->phone_number,
                $row->county,
                $row->ward,
                $row->village,
                date('Y-m-d', strtotime((string) $row->created_at)),
            ],
            'caseworkers' => [
                $row->caseworkerid,
                $row->full_name,
                $row->email,
                $row->professional_role,
                $row->department,
                $row->status,
                $row->org_name ?: 'Unassigned',
                $row->case_count ?? 0,
                date('Y-m-d', strtotime((string) $row->created_at)),
            ],
            'organizations' => [
                $row->org_name,
                $row->org_type,
                $row->admin_name,
                $row->org_email,
                $row->county,
                date('Y-m-d', strtotime((string) $row->date_created)),
            ],
            'audit' => [
                $row->updateid,
                $row->case_number ?: 'N/A',
                $row->user_name,
                $row->update_description,
                $row->status,
                date('Y-m-d H:i', strtotime((string) $row->created_at)),
            ],
            'incidents' => [
                $row->case_number ?: ('#' . $row->caseid),
                $row->incident_type,
                $row->county,
                $row->priority,
                $row->latest_status ?: 'Unknown',
                date('Y-m-d', strtotime((string) $row->created_at)),
            ],
            default => [$row],
        };
    }

    private function buildFilterSummary(array $filters): string
    {
        if (empty($filters))
            return '';
        $parts = [' | Filters:'];
        foreach ($filters as $key => $value) {
            $parts[] = ucfirst(str_replace('_', ' ', $key)) . ' = ' . $value;
        }
        return implode(', ', $parts);
    }
}
