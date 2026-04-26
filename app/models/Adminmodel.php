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
            SELECT orgid, org_name, org_email, org_type, admin_name, county, ward, date_created, status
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

    public function suspendCaseworkerById(int $caseworkerId): void
    {
        $this->query("
            UPDATE caseworkers
            SET status = 'suspended'
            WHERE caseworkerid = :caseworkerid
        ", ['caseworkerid' => $caseworkerId]);
    }

    public function activateCaseworkerById(int $caseworkerId): void
    {
        $this->query("
            UPDATE caseworkers
            SET status = 'active'
            WHERE caseworkerid = :caseworkerid
        ", ['caseworkerid' => $caseworkerId]);
    }

    public function deleteCaseworkerById(int $caseworkerId): void
    {
        $this->query("
            DELETE FROM caseworkers
            WHERE caseworkerid = :caseworkerid
        ", ['caseworkerid' => $caseworkerId]);
    }

    public function getCaseworkersOnly(): array
    {
        return $this->query("
            SELECT
                caseworkerid,
                full_name,
                email,
                phone_number,
                professional_role,
                department,
                status,
                created_at
            FROM caseworkers
            ORDER BY created_at DESC
        ") ?: [];
    }

    public function deleteOrganizationById(int $orgId): void
    {
        $this->query("
            DELETE FROM organizations
            WHERE orgid = :orgid
        ", ['orgid' => $orgId]);
    }

    public function getOrganizationsOnly(): array
    {
        return $this->query("
            SELECT
                orgid,
                org_name,
                org_email,
                org_type,
                admin_name,
                county,
                ward,
                date_created
            FROM organizations
            ORDER BY date_created DESC
        ") ?: [];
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

        $incident_types = $this->query("
            SELECT incident_type, COUNT(*) AS count
            FROM cases
            WHERE incident_type IS NOT NULL
            GROUP BY incident_type
            ORDER BY count DESC
        ") ?: [];

        $priority_distribution = $this->query("
            SELECT priority, COUNT(*) AS count
            FROM cases
            WHERE priority IS NOT NULL
            GROUP BY priority
            ORDER BY FIELD(priority, 'Critical', 'Urgent', 'Standard')
        ") ?: [];

        $status_distribution = $this->query("
            SELECT cu.status AS latest_status, COUNT(*) AS count
            FROM caseupdates cu
            INNER JOIN (
                SELECT caseid, MAX(created_at) AS max_created_at
                FROM caseupdates
                GROUP BY caseid
            ) latest ON cu.caseid = latest.caseid AND cu.created_at = latest.max_created_at
            GROUP BY cu.status
            ORDER BY count DESC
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
            'incident_types' => $incident_types,
            'priority_distribution' => $priority_distribution,
            'status_distribution' => $status_distribution,
            'recent_activity' => $recent_activity,
            'monthly_case_counts' => $monthly_case_counts,
        ];
    }

    public function getCasesOnly(): array
    {
        return $this->query("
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
        ") ?: [];
    }

    public function getSignupCodesData(): array
    {
        $signupCodes = $this->query("
            SELECT 
                sc.id,
                sc.signupid,
                sc.role,
                sc.status,
                sc.created_at,
                sc.expires_at,
                sc.used_at,
                sc.used_by,
                a.full_name AS used_by_name,
                a.email AS used_by_email
            FROM admin_signup_codes sc
            LEFT JOIN admins a ON a.adminid = sc.used_by
            ORDER BY 
                CASE sc.status 
                    WHEN 'active' THEN 1 
                    WHEN 'used' THEN 2 
                    WHEN 'expired' THEN 3 
                    ELSE 4 
                END,
                sc.created_at DESC
        ") ?: [];

        $summary = $this->getRow("
            SELECT 
                COUNT(*) AS total_codes,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_codes,
                SUM(CASE WHEN status = 'used' THEN 1 ELSE 0 END) AS used_codes,
                SUM(CASE WHEN status = 'revoked' THEN 1 ELSE 0 END) AS revoked_codes,
                SUM(CASE WHEN role = 'super_admin' THEN 1 ELSE 0 END) AS super_admin_codes,
                SUM(CASE WHEN role = 'regional_coordinator' THEN 1 ELSE 0 END) AS coordinator_codes
            FROM admin_signup_codes
        ") ?: (object) [];

        return [
            'signup_codes' => $signupCodes,
            'summary' => $summary,
        ];
    }

    public function getAuditEventsOnly(): array
    {
        return $this->query("
            SELECT cu.updateid, cu.created_at, cu.update_description, cu.status, cu.caseid, c.case_number,
                   u.name AS user_name
            FROM caseupdates cu
            LEFT JOIN cases c ON c.caseid = cu.caseid
            LEFT JOIN users u ON u.userid = cu.userid
            ORDER BY cu.created_at DESC
        ") ?: [];
    }

    /**
     * Get consolidated reports data with optional filters
     * @param array $filters Filter criteria (date_from, date_to, county, incident_type, priority, status)
     * @return array Consolidated report data
     */
    public function getConsolidatedReports(array $filters = []): array
    {
        $whereClause = "WHERE 1=1";
        $params = [];

        if (!empty($filters['date_from'])) {
            $whereClause .= " AND c.created_at >= :date_from";
            $params['date_from'] = $filters['date_from'] . ' 00:00:00';
        }

        if (!empty($filters['date_to'])) {
            $whereClause .= " AND c.created_at <= :date_to";
            $params['date_to'] = $filters['date_to'] . ' 23:59:59';
        }

        if (!empty($filters['county'])) {
            $whereClause .= " AND c.county = :county";
            $params['county'] = $filters['county'];
        }

        if (!empty($filters['incident_type'])) {
            $whereClause .= " AND c.incident_type = :incident_type";
            $params['incident_type'] = $filters['incident_type'];
        }

        if (!empty($filters['priority'])) {
            $whereClause .= " AND c.priority = :priority";
            $params['priority'] = $filters['priority'];
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $whereClause .= " AND latest.status = :status";
            $params['status'] = $filters['status'];
        }

        // Get filtered cases with summaries
        $casesQuery = "
            SELECT 
                c.caseid,
                c.case_number,
                c.priority,
                c.county,
                c.incident_type,
                c.created_at,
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
            $whereClause
            ORDER BY c.created_at DESC
        ";

        $cases = $this->query($casesQuery, $params) ?: [];

        // Get summary statistics for filtered data
        $summary = $this->getRow("
            SELECT 
                COUNT(*) AS total_cases,
                SUM(CASE WHEN priority = 'Critical' THEN 1 ELSE 0 END) AS critical_cases,
                SUM(CASE WHEN priority = 'Urgent' THEN 1 ELSE 0 END) AS urgent_cases,
                COUNT(DISTINCT county) AS counties_covered,
                SUM(CASE WHEN latest.status = 'Open' THEN 1 ELSE 0 END) AS open_cases,
                SUM(CASE WHEN latest.status = 'In Progress' THEN 1 ELSE 0 END) AS in_progress_cases,
                SUM(CASE WHEN latest.status = 'Resolved' THEN 1 ELSE 0 END) AS resolved_cases
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (
                    SELECT caseid, MAX(created_at) AS max_created_at
                    FROM caseupdates
                    GROUP BY caseid
                ) cu2 ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $whereClause
        ", $params) ?: (object) [];

        // Get county distribution
        $countyDist = $this->query("
            SELECT county, COUNT(*) AS case_count
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (
                    SELECT caseid, MAX(created_at) AS max_created_at
                    FROM caseupdates
                    GROUP BY caseid
                ) cu2 ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $whereClause
            GROUP BY county
            ORDER BY case_count DESC
            LIMIT 10
        ", $params) ?: [];

        // Get incident type breakdown
        $incidentTypes = $this->query("
            SELECT incident_type, COUNT(*) AS count
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (
                    SELECT caseid, MAX(created_at) AS max_created_at
                    FROM caseupdates
                    GROUP BY caseid
                ) cu2 ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $whereClause
            GROUP BY incident_type
            ORDER BY count DESC
        ", $params) ?: [];

        // Get monthly trend (last 6 months)
        $monthlyTrend = $this->query("
            SELECT 
                DATE_FORMAT(created_at, '%b %Y') AS month,
                COUNT(*) AS total_cases
            FROM cases c
            LEFT JOIN (
                SELECT cu1.caseid, cu1.status
                FROM caseupdates cu1
                INNER JOIN (
                    SELECT caseid, MAX(created_at) AS max_created_at
                    FROM caseupdates
                    GROUP BY caseid
                ) cu2 ON cu1.caseid = cu2.caseid AND cu1.created_at = cu2.max_created_at
            ) latest ON latest.caseid = c.caseid
            $whereClause
            AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY YEAR(created_at), MONTH(created_at), DATE_FORMAT(created_at, '%b %Y')
            ORDER BY created_at ASC
        ", $params) ?: [];

        return [
            'summary' => $summary,
            'cases' => $cases,
            'county_distribution' => $countyDist,
            'incident_types' => $incidentTypes,
            'monthly_trend' => $monthlyTrend,
            'filters' => $filters,
        ];
    }

    /**
     * Get all unique counties for filter dropdown
     * @return array
     */
    public function getDistinctCounties(): array
    {
        return $this->query("SELECT DISTINCT county FROM cases WHERE county IS NOT NULL ORDER BY county") ?: [];
    }

    /**
     * Get all unique incident types for filter dropdown
     * @return array
     */
    public function getDistinctIncidentTypes(): array
    {
        return $this->query("SELECT DISTINCT incident_type FROM cases WHERE incident_type IS NOT NULL ORDER BY incident_type") ?: [];
    }

    // ============================================================
    // ADMIN AUDIT LOG METHODS
    // ============================================================

    /**
     * Log an admin activity to the audit trail
     */
    public function logAdminAction(string $actionType, string $description): void
    {
        $session = new Session();
        $adminId = $session->user('adminid') ?: null;
        $adminName = $session->user('full_name') ?: 'System';
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

        $this->query("
            INSERT INTO admin_audit_log (adminid, admin_name, action_type, description, ip_address, user_agent)
            VALUES (:adminid, :admin_name, :action_type, :description, :ip_address, :user_agent)
        ", [
            'adminid' => $adminId,
            'admin_name' => $adminName,
            'action_type' => $actionType,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }

    /**
     * Get admin audit log data for the system audit trail page
     */
    public function getAdminAuditLogData(): array
    {
        $summary = $this->getRow("
            SELECT
                COUNT(*) AS total_events,
                SUM(CASE WHEN action_type IN ('login', 'logout') THEN 1 ELSE 0 END) AS auth_events,
                SUM(CASE WHEN action_type IN ('case_referral', 'case_reassign') THEN 1 ELSE 0 END) AS case_actions,
                COUNT(DISTINCT DATE(created_at)) AS active_days
            FROM admin_audit_log
        ") ?: (object) [];

        $events = $this->query("
            SELECT logid, admin_name, action_type, description, ip_address, created_at
            FROM admin_audit_log
            ORDER BY created_at DESC
            LIMIT 50
        ") ?: [];

        return [
            'summary' => $summary,
            'events' => $events,
        ];
    }

    /**
     * Get all admin audit events for export
     */
    public function getAdminAuditEventsOnly(): array
    {
        return $this->query("
            SELECT logid, admin_name, action_type, description, ip_address, created_at
            FROM admin_audit_log
            ORDER BY created_at DESC
        ") ?: [];
    }

    // ============================================================
    // CASE REFERRAL & REASSIGNMENT METHODS
    // ============================================================

    /**
     * Get all available caseworkers for referral/reassignment dropdown
     */
    public function getAvailableCaseworkers(): array
    {
        return $this->query("
            SELECT caseworkerid, full_name, email, professional_role, department, orgid
            FROM caseworkers
            WHERE status = 'active'
            ORDER BY full_name ASC
        ") ?: [];
    }

    /**
     * Refer a case from one caseworker to another (creates a referral record)
     */
    public function referCase(int $caseId, int $fromCaseworkerId, int $toCaseworkerId, string $notes = ''): bool
    {
        // Get the case's orgid
        $case = $this->getRow("SELECT orgid, case_number FROM cases WHERE caseid = :caseid", ['caseid' => $caseId]);
        if (!$case) {
            return false;
        }

        $orgId = $case->orgid ?? 0;
        $caseNumber = $case->case_number ?? ('Case #' . $caseId);

        // Insert into referrals table
        $this->query("
            INSERT INTO referrals (case_id, referring_caseworker_id, receiving_org_id, receiving_caseworker_id,
                                   referral_type, priority_level, notes, status)
            VALUES (:case_id, :referring_cw, :org_id, :receiving_cw, 'case_transfer', 'Routine', :notes, 'pending')
        ", [
            'case_id' => $caseId,
            'referring_cw' => $fromCaseworkerId,
            'org_id' => $orgId,
            'receiving_cw' => $toCaseworkerId,
            'notes' => $notes,
        ]);

        // Add a case update entry
        $this->query("
            INSERT INTO caseupdates (caseid, update_description, status, created_at)
            VALUES (:caseid, :description, 'Referred', NOW())
        ", [
            'caseid' => $caseId,
            'description' => 'Case referred from caseworker #' . $fromCaseworkerId . ' to caseworker #' . $toCaseworkerId . '. ' . $notes,
        ]);

        // Log the admin action
        $this->logAdminAction('case_referral', "Referred case {$caseNumber} (ID: {$caseId}) from caseworker #{$fromCaseworkerId} to caseworker #{$toCaseworkerId}");

        return true;
    }

    /**
     * Reassign a case directly to a different caseworker (updates the case record)
     */
    public function reassignCase(int $caseId, int $newCaseworkerId, string $reason = ''): bool
    {
        // Get current caseworker info
        $case = $this->getRow("
            SELECT c.caseworker_id, c.case_number, cw.full_name AS old_worker_name
            FROM cases c
            LEFT JOIN caseworkers cw ON cw.caseworkerid = c.caseworker_id
            WHERE c.caseid = :caseid
        ", ['caseid' => $caseId]);

        if (!$case) {
            return false;
        }

        $oldWorkerId = $case->caseworker_id;
        $caseNumber = $case->case_number ?? ('Case #' . $caseId);
        $oldWorkerName = $case->old_worker_name ?? 'Unassigned';

        // Get new caseworker name
        $newWorker = $this->getRow("SELECT full_name FROM caseworkers WHERE caseworkerid = :cwid", ['cwid' => $newCaseworkerId]);
        $newWorkerName = $newWorker->full_name ?? 'Unknown';

        // Update the case's caseworker_id
        $this->query("
            UPDATE cases SET caseworker_id = :caseworker_id WHERE caseid = :caseid
        ", [
            'caseworker_id' => $newCaseworkerId,
            'caseid' => $caseId,
        ]);

        // Add a case update entry
        $description = "Case reassigned from {$oldWorkerName} to {$newWorkerName}. Reason: {$reason}";
        $this->query("
            INSERT INTO caseupdates (caseid, update_description, status, created_at)
            VALUES (:caseid, :description, 'Reassigned', NOW())
        ", [
            'caseid' => $caseId,
            'description' => $description,
        ]);

        // Log the admin action
        $this->logAdminAction('case_reassign', "Reassigned case {$caseNumber} (ID: {$caseId}) from {$oldWorkerName} to {$newWorkerName}. Reason: {$reason}");

        return true;
    }
}
