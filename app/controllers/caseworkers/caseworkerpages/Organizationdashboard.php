<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Reportcasemodel;
use app\models\Caseupdatemodel;
use app\models\Caseworkersorganizationsignup;
use app\models\Caseworkersindividualsignup;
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

        $data['caseworkers'] = $caseworkers ? array_slice($caseworkers, 0, 5) : [];
        $data['org_name'] = $org ? $org->org_name : 'GBV System';

        $this->view('caseworkersviews/caseworkerpages/organizationdashboard', $data);
    }
}
