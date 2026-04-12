<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;

use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Request;

/**
 * Trackcase class
 */
class Trackcase extends Controller
{
    public function index()
    {
        $data = [];
        $req = new Request();
        $case_number = $req->POST('case_number');

        if (!empty($case_number)) {
            $reportcase_model = new Reportcasemodel();
            $caseupdate_model = new Caseupdatemodel();

            // Search for case
            $case = $reportcase_model->first(['case_number' => $case_number]);

            if ($case) {
                $data['case'] = $case;
                // Fetch all updates descending by date
                $query = "SELECT * FROM caseupdates WHERE caseid = :caseid ORDER BY created_at DESC";
                $data['updates'] = $caseupdate_model->query($query, ['caseid' => $case->caseid]);

                // Calculate progress based on latest status
                $latest_status = !empty($data['updates']) ? $data['updates'][0]->status : 'Pending';
                $progress_percentage = 25;
                $progress_text = "Reviewing Incident";

                $status_lower = strtolower($latest_status);
                if (strpos($status_lower, 'assigned') !== false || strpos($status_lower, 'processing') !== false || strpos($status_lower, 'active') !== false) {
                    $progress_percentage = 50;
                    $progress_text = "Active Investigation";
                } elseif (strpos($status_lower, 'service') !== false || strpos($status_lower, 'contacted') !== false || strpos($status_lower, 'referral') !== false) {
                    $progress_percentage = 75;
                    $progress_text = "Support Services Engaged";
                } elseif (strpos($status_lower, 'closed') !== false || strpos($status_lower, 'resolved') !== false || strpos($status_lower, 'completed') !== false) {
                    $progress_percentage = 100;
                    $progress_text = "Case Concluded";
                }

                $data['progress_percentage'] = $progress_percentage;
                $data['progress_text'] = $progress_text;

            } else {
                $data['error'] = "No case found with tracking number: " . htmlspecialchars($case_number);
            }
        }

        $this->view('publicviews/publicpagesviews/Trackcase', $data);
    }
}
