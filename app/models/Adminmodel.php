<?php

namespace app\models;

defined('ROOTPATH') or exit('Access Denied!');

use app\core\Model;

class Adminmodel
{
    use Model;

    protected $table = 'cases';
    private ?bool $usersStatusColumnExists = null;

    private function hasUsersStatusColumn(): bool
    {
        if ($this->usersStatusColumnExists !== null) {
            return $this->usersStatusColumnExists;
        }

        $column = $this->getRow("SHOW COLUMNS FROM users LIKE 'status'");
        $this->usersStatusColumnExists = $column ? true : false;

        return $this->usersStatusColumnExists;
    }

    public function getDashboardData(): array
    {
        $counts = $this->getRow("
            SELECT
                (SELECT COUNT(*) FROM cases) AS total_cases,
                (SELECT COUNT(*) FROM organizations) AS total_organizations,
                (SELECT COUNT(*) FROM caseworkers WHERE status = 'pending') AS pending_workers,
                (SELECT COUNT(*) FROM caseupdates) AS total_updates
        ") ?: (object) [];

        $recent_activity = $this->query("
            SELECT cu.created_at, cu.status, cu.update_description, c.case_number
            FROM caseupdates cu
            LEFT JOIN cases c ON c.caseid = cu.caseid
            ORDER BY cu.created_at DESC
            LIMIT 5
        ") ?: [];

        $recent_cases = $this->query("
            SELECT caseid, case_number, county, priority, incident_type, created_at
            FROM cases
            ORDER BY created_at DESC
            LIMIT 5
        ") ?: [];

        return [
            'counts' => $counts,
            'recent_activity' => $recent_activity,
            'recent_cases' => $recent_cases,
        ];
    }

    public function getUserManagementData(): array
    {
        $userStatusSelect = $this->hasUsersStatusColumn() ? "COALESCE(status, 'active')" : "'active'";

        $summary = $this->getRow("
            SELECT
                (SELECT COUNT(*) FROM users) AS total_users,
                (SELECT COUNT(*) FROM users) AS survivor_accounts,
                (SELECT COUNT(*) FROM caseworkers) AS case_workers,
                (SELECT COUNT(*) FROM caseworkers WHERE status = 'pending') AS pending_approval
        ") ?: (object) [];

        $accounts = $this->query("
            SELECT
                CAST(userid AS CHAR) AS record_id,
                userid AS source_id,
                'users' AS source_table,
                name AS display_name,
                email,
                'Survivor Account' AS account_type,
                {$userStatusSelect} AS account_status,
                created_at
            FROM users
            UNION ALL
            SELECT
                CAST(caseworkerid AS CHAR) AS record_id,
                caseworkerid AS source_id,
                'caseworkers' AS source_table,
                full_name AS display_name,
                email,
                'Case Worker' AS account_type,
                status AS account_status,
                created_at
            FROM caseworkers
            UNION ALL
            SELECT
                CAST(orgid AS CHAR) AS record_id,
                orgid AS source_id,
                'organizations' AS source_table,
                admin_name AS display_name,
                org_email AS email,
                'Partner Admin' AS account_type,
                'active' AS account_status,
                date_created AS created_at
            FROM organizations
            ORDER BY created_at DESC
            LIMIT 10
        ") ?: [];

        return [
            'summary' => $summary,
            'accounts' => $accounts,
        ];
    }

    public function suspendUserById(int $userId): void
    {
        if (!$this->hasUsersStatusColumn()) {
            return;
        }

        $this->query("
            UPDATE users
            SET status = 'suspended'
            WHERE userid = :userid
        ", ['userid' => $userId]);
    }

    public function activateUserById(int $userId): void
    {
        if (!$this->hasUsersStatusColumn()) {
            return;
        }

        $this->query("
            UPDATE users
            SET status = 'active'
            WHERE userid = :userid
        ", ['userid' => $userId]);
    }

    public function deleteUserById(int $userId): void
    {
        $this->query("
            DELETE FROM users
            WHERE userid = :userid
        ", ['userid' => $userId]);
    }

    public function getUsersOnly(): array
    {
        $userStatusSelect = $this->hasUsersStatusColumn() ? "COALESCE(status, 'active')" : "'active'";

        return $this->query("
            SELECT
                userid,
                name,
                email,
                phone_number,
                idno,
                county,
                ward,
                village,
                {$userStatusSelect} AS status,
                created_at
            FROM users
            ORDER BY created_at DESC
        ") ?: [];
    }

    public function getOrganizationData(): array
    {
        $summary = $this->getRow("
            SELECT
                COUNT(*) AS total_organizations,
                SUM(CASE WHEN org_type = 'NGO' THEN 1 ELSE 0 END) AS ngos,
                SUM(CASE WHEN org_type LIKE '%Hospital%' OR org_type LIKE '%Medical%' THEN 1 ELSE 0 END) AS medical_facilities,
                COUNT(DISTINCT county) AS counties_covered
            FROM organizations
        ") ?: (object) [];

        $organizations = $this->query("
            SELECT orgid, org_name, org_email, org_type, admin_name, county, ward, date_created
            FROM organizations
            ORDER BY date_created DESC
            LIMIT 10
        ") ?: [];

        return [
            'summary' => $summary,
            'organizations' => $organizations,
        ];
    }

    public function getCaseworkerData(): array
    {
        $summary = $this->getRow("
            SELECT
                COUNT(*) AS total_workers,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_workers,
                COUNT(DISTINCT orgid) AS active_orgs,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_workers
            FROM caseworkers
        ") ?: (object) [];

        $workers = $this->query("
            SELECT cw.caseworkerid, cw.full_name, cw.email, cw.professional_role, cw.status, cw.department,
                   cw.created_at, o.org_name, o.county,
                   COALESCE(case_load.case_count, 0) AS case_count
            FROM caseworkers cw
            LEFT JOIN organizations o ON o.orgid = cw.orgid
            LEFT JOIN (
                SELECT caseworker_id, COUNT(*) AS case_count
                FROM cases
                WHERE caseworker_id IS NOT NULL
                GROUP BY caseworker_id
            ) case_load ON case_load.caseworker_id = cw.caseworkerid
            ORDER BY cw.created_at DESC
            LIMIT 10
        ") ?: [];

        return [
            'summary' => $summary,
            'workers' => $workers,
        ];
    }

    public function getCaseManagementData(): array
    {
        $summary = $this->getRow("
            SELECT
                COUNT(*) AS total_cases,
                SUM(CASE WHEN priority = 'Critical' THEN 1 ELSE 0 END) AS critical_cases,
                SUM(CASE WHEN priority = 'Urgent' THEN 1 ELSE 0 END) AS urgent_cases,
                COUNT(DISTINCT county) AS counties_covered
            FROM cases
        ") ?: (object) [];

        $cases = $this->query("
            SELECT c.caseid, c.case_number, c.priority, c.county, c.incident_type, c.created_at,
                   cw.full_name AS caseworker_name,
                   latest.status AS latest_status
            FROM cases c
            LEFT JOIN caseworkers cw ON cw.caseworkerid = c.caseworker_id
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (
                    SELECT caseid, MAX(created_at) AS max_created_at
                    FROM caseupdates
                    GROUP BY caseid
                ) cu2 ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            ORDER BY c.created_at DESC
            LIMIT 10
        ") ?: [];

        return [
            'summary' => $summary,
            'cases' => $cases,
        ];
    }

    public function getAuditTrailData(): array
    {
        $summary = $this->getRow("
            SELECT
                COUNT(*) AS total_events,
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_events,
                SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved_events,
                COUNT(DISTINCT DATE(created_at)) AS active_days
            FROM caseupdates
        ") ?: (object) [];

        $events = $this->query("
            SELECT cu.updateid, cu.created_at, cu.update_description, cu.status, cu.caseid, c.case_number,
                   u.name AS user_name
            FROM caseupdates cu
            LEFT JOIN cases c ON c.caseid = cu.caseid
            LEFT JOIN users u ON u.userid = cu.userid
            ORDER BY cu.created_at DESC
            LIMIT 20
        ") ?: [];

        return [
            'summary' => $summary,
            'events' => $events,
        ];
    }

    public function getNotificationData(): array
    {
        $summary = $this->getRow("
            SELECT
                SUM(CASE WHEN priority = 'Critical' THEN 1 ELSE 0 END) AS critical_alerts,
                SUM(CASE WHEN priority = 'Urgent' THEN 1 ELSE 0 END) AS urgent_alerts,
                COUNT(*) AS total_cases,
                COUNT(DISTINCT county) AS counties_affected
            FROM cases
        ") ?: (object) [];

        $notifications = $this->query("
            SELECT c.case_number, c.priority, c.incident_type, c.county, c.created_at,
                   latest.update_description, latest.status
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.update_description, cu1.status, cu1.created_at
                FROM caseupdates cu1
                INNER JOIN (
                    SELECT caseid, MAX(created_at) AS max_created_at
                    FROM caseupdates
                    GROUP BY caseid
                ) cu2 ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            ORDER BY FIELD(c.priority, 'Critical', 'Urgent', 'Standard'), c.created_at DESC
            LIMIT 10
        ") ?: [];

        return [
            'summary' => $summary,
            'notifications' => $notifications,
        ];
    }

    public function getAnalyticsData(): array
    {
        $summary = $this->getRow("
            SELECT
                COUNT(*) AS total_cases,
                AVG(CASE
                    WHEN updated_at IS NOT NULL AND created_at IS NOT NULL
                    THEN TIMESTAMPDIFF(HOUR, created_at, updated_at)
                    ELSE NULL
                END) AS avg_resolution_hours,
                COUNT(DISTINCT caseworker_id) AS active_caseworkers,
                COUNT(DISTINCT county) AS counties_covered
            FROM cases
        ") ?: (object) [];

        $county_distribution = $this->query("
            SELECT county, COUNT(*) AS total_cases
            FROM cases
            GROUP BY county
            ORDER BY total_cases DESC, county ASC
            LIMIT 6
        ") ?: [];

        $recent_activity = $this->query("
            SELECT cu.created_at, cu.status, cu.update_description, c.case_number
            FROM caseupdates cu
            LEFT JOIN cases c ON c.caseid = cu.caseid
            ORDER BY cu.created_at DESC
            LIMIT 6
        ") ?: [];

        $monthly_case_counts = $this->query("
            SELECT DATE_FORMAT(created_at, '%b') AS month_name, COUNT(*) AS total_cases
            FROM cases
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY YEAR(created_at), MONTH(created_at), DATE_FORMAT(created_at, '%b')
            ORDER BY YEAR(created_at), MONTH(created_at)
        ") ?: [];

        return [
            'summary' => $summary,
            'county_distribution' => $county_distribution,
            'recent_activity' => $recent_activity,
            'monthly_case_counts' => $monthly_case_counts,
        ];
    }
}
