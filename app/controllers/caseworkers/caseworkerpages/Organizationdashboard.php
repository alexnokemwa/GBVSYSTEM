<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Caseworkersorganizationsignup;
use app\models\Caseworkersindividualsignup;
use app\models\Broadcast;
use app\models\Session;


/**
 * Organizationdashboard class
 */
class Organizationdashboard extends Controller
{
    public function index()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        $caseModel = new Reportcasemodel();
        $orgModel = new Caseworkersorganizationsignup();
        $cwModel = new Caseworkersindividualsignup();
        $caseUpdateModel = new Caseupdatemodel();

        // Get current org details
        $orgid = $ses->user('orgid');
        $org = $orgModel->first(['orgid' => $orgid]);

        if (!$org) {
            // Fallback or handle error
            $county = $ses->user('county');
            $ward = $ses->user('ward');
            $village = $ses->user('village');
        } else {
            $county = $org->county;
            $ward = $org->ward;
            $village = $org->village;
        }

        // 1. Count Active Caseworkers in this Org
        $caseworkers = $cwModel->where(['orgid' => $orgid]);
        $data['user'] = $ses->user();
        $data['caseworker_count'] = $caseworkers ? count($caseworkers) : 0;

        // 2. Fetch Cases in this Organization
        $cases = $caseModel->where([
            'orgid' => $orgid,
            'county' => $county,
            'ward' => $ward,
            'village' => $village
        ]);

        $data['active_cases'] = 0;
        $data['pending_referrals'] = 0;
        $data['metrics'] = [
            'physical' => 0,
            'emotional' => 0,
            'financial' => 0,
            'sexual' => 0
        ];

        if ($cases) {
            foreach ($cases as $case) {
                $data['active_cases']++;

                // Count by category
                $type = strtolower($case->incident_type);
                if (str_contains($type, 'physical'))
                    $data['metrics']['physical']++;
                elseif (str_contains($type, 'emotional'))
                    $data['metrics']['emotional']++;
                elseif (str_contains($type, 'financial'))
                    $data['metrics']['financial']++;
                elseif (str_contains($type, 'sexual'))
                    $data['metrics']['sexual']++;
            }
        }

        // 3. Fetch Recent Activity from Cases & Updates in this organization
        $caseUpdateModel->order_column = 'created_at';
        $caseUpdateModel->order_type = 'desc';
        $caseUpdateModel->limit = 10;
        $recentUpdates = $caseUpdateModel->findAll();

        $data['recent_activity'] = [];
        if ($recentUpdates) {
            foreach ($recentUpdates as $update) {
                // Check if case belongs to this organization
                $c = $caseModel->first([
                    'caseid' => $update->caseid,
                    'orgid' => $orgid
                ]);
                if ($c) {
                    $update->case_number = $c->case_number;
                    $data['recent_activity'][] = $update;
                }
                if (count($data['recent_activity']) >= 5)
                    break;
            }
        }

        // 4. Fetch recent broadcasts for this organization
        $broadcastModel = new Broadcast();
        $data['broadcasts'] = $broadcastModel->getRecentBroadcasts($orgid, 5);

        $data['caseworkers'] = $caseworkers ? array_slice($caseworkers, 0, 5) : [];
        $data['org_name'] = $org ? $org->org_name : 'GBV System';

        $this->view('caseworkersviews/caseworkerpages/organizationdashboard', $data);
    }

    /**
     * Fetch recent broadcasts for a caseworker's organization (AJAX)
     * Used by caseworker dashboards (Police, Hospital, Counseling, Ngos) to display broadcasts
     */
    public function get_broadcasts()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $orgid = $ses->user('orgid');
        $userId = $ses->user('orgid') ?: $ses->user('caseworkerid');
        if (!$orgid) {
            echo json_encode(['success' => true, 'broadcasts' => []]);
            exit;
        }

        $broadcastModel = new Broadcast();
        $broadcasts = $broadcastModel->getRecentBroadcasts($orgid, 10);
        $unseenBroadcasts = $broadcastModel->getUnseenBroadcasts($orgid, $userId);

        $result = [];
        if ($broadcasts) {
            foreach ($broadcasts as $b) {
                $result[] = [
                    'broadcastid' => $b->broadcastid,
                    'sender_id' => $b->sender_id,
                    'sender_name' => $b->sender_name,
                    'message' => $b->message,
                    'priority' => $b->priority,
                    'created_at' => $b->created_at
                ];
            }
        }

        echo json_encode([
            'success' => true,
            'broadcasts' => $result,
            'unseen_count' => $unseenBroadcasts ? count($unseenBroadcasts) : 0
        ]);
        exit;
    }

    /**
     * Delete a broadcast message via AJAX (only the sender can delete)
     */
    public function delete_broadcast()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $broadcastid = (int) ($_POST['broadcastid'] ?? 0);
        if (!$broadcastid) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid broadcast ID']);
            exit;
        }

        $sender_id = $ses->user('orgid') ?: $ses->user('caseworkerid');
        $broadcastModel = new Broadcast();
        $result = $broadcastModel->deleteBroadcast($broadcastid, $sender_id);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Broadcast deleted successfully']);
        } else {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'You can only delete your own broadcasts']);
        }
        exit;
    }

    /**
     * Mark a broadcast as seen by the current user via AJAX
     */
    public function mark_broadcast_seen()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $broadcastid = (int) ($_POST['broadcastid'] ?? 0);
        if (!$broadcastid) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid broadcast ID']);
            exit;
        }

        $userId = $ses->user('orgid') ?: $ses->user('caseworkerid');
        $broadcastModel = new Broadcast();
        $broadcastModel->markAsSeen($broadcastid, $userId);

        echo json_encode(['success' => true]);
        exit;
    }

    /**
     * Send a broadcast message via AJAX
     */
    public function send_broadcast()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $message = trim($_POST['message'] ?? '');
        $priority = trim($_POST['priority'] ?? 'normal');

        if (empty($message)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
            exit;
        }

        if (!in_array($priority, ['normal', 'important', 'urgent'])) {
            $priority = 'normal';
        }

        $orgid = $ses->user('orgid');
        $sender_id = $ses->user('orgid') ?: $ses->user('caseworkerid');
        $sender_name = $ses->user('admin_name') ?: $ses->user('full_name') ?: $ses->user('name') ?: 'Organization Admin';

        $broadcastModel = new Broadcast();
        $lastId = $broadcastModel->sendBroadcast($orgid, $sender_id, $sender_name, $message, $priority);

        if ($lastId) {
            echo json_encode([
                'success' => true,
                'message' => 'Broadcast sent successfully',
                'broadcast' => [
                    'broadcastid' => $lastId,
                    'sender_id' => $sender_id,
                    'sender_name' => $sender_name,
                    'message' => $message,
                    'priority' => $priority,
                    'created_at' => date('Y-m-d H:i:s')
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to send broadcast']);
        }
        exit;
    }
}
