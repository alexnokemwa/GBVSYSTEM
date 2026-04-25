<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Caseworkersindividualsignup;
use app\models\Caseworkersorganizationsignup;
use app\models\Email;
use app\models\Reportcasemodel;
use app\models\Session;

/**
 * Teammanagement class
 */
class Teammanagement extends Controller
{
    public function index()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        $cwModel = new Caseworkersindividualsignup();
        $orgModel = new Caseworkersorganizationsignup();
        $caseModel = new Reportcasemodel();

        $orgid = $ses->user('orgid');
        $org = $orgModel->first(['orgid' => $orgid]);

        $county = $org ? $org->county : $ses->user('county');
        $ward = $org ? $org->ward : $ses->user('ward');
        $village = $org ? $org->village : $ses->user('village');

        // Fetch all caseworkers in this organization
        $caseworkers = $cwModel->where(['orgid' => $orgid]);

        $data = [];
        $data['user'] = $ses->user();
        $data['org_name'] = $org ? $org->org_name : 'GBV System';
        $data['caseworkers'] = $caseworkers ?: [];
        $data['total_members'] = $caseworkers ? count($caseworkers) : 0;

        // Group by role
        $data['roles'] = [];
        if ($caseworkers) {
            foreach ($caseworkers as $cw) {
                $role = $cw->professional_role ?? 'Unassigned';
                if (!isset($data['roles'][$role])) {
                    $data['roles'][$role] = 0;
                }
                $data['roles'][$role]++;
            }
        }

        // Count active vs pending vs suspended
        $data['active_count'] = 0;
        $data['pending_count'] = 0;
        $data['suspended_count'] = 0;
        if ($caseworkers) {
            foreach ($caseworkers as $cw) {
                $status = strtolower(trim($cw->status ?? 'pending'));
                if ($status === 'active')
                    $data['active_count']++;
                elseif ($status === 'suspended')
                    $data['suspended_count']++;
                else
                    $data['pending_count']++;
            }
        }

        // Get location filter from GET (default to 'village' for closest partners)
        $location_filter = $_GET['location_filter'] ?? 'village';

        // Fetch partner organizations - default to same village
        $allOrgs = $orgModel->where(['county' => $county]);

        // Separate orgs by location proximity
        $same_village_orgs = [];
        $same_ward_orgs = [];
        $same_county_orgs = [];

        if ($allOrgs) {
            foreach ($allOrgs as $partnerOrg) {
                // Skip the current organization itself
                if ($partnerOrg->orgid === $orgid) {
                    continue;
                }

                $orgVillage = trim($partnerOrg->village ?? '');
                $orgWard = trim($partnerOrg->ward ?? '');

                if (!empty($village) && !empty($orgVillage) && strtolower($orgVillage) === strtolower($village)) {
                    $same_village_orgs[] = $partnerOrg;
                } elseif (!empty($ward) && !empty($orgWard) && strtolower($orgWard) === strtolower($ward)) {
                    $same_ward_orgs[] = $partnerOrg;
                } else {
                    $same_county_orgs[] = $partnerOrg;
                }
            }
        }

        // Determine which set to show based on filter
        switch ($location_filter) {
            case 'village':
                $data['partner_orgs'] = $same_village_orgs;
                $data['partner_location_label'] = __('same_village', 'Same Village');
                break;
            case 'ward':
                $data['partner_orgs'] = array_merge($same_village_orgs, $same_ward_orgs);
                $data['partner_location_label'] = __('same_ward', 'Same Ward');
                break;
            case 'county':
            default:
                $data['partner_orgs'] = array_merge($same_village_orgs, $same_ward_orgs, $same_county_orgs);
                $data['partner_location_label'] = __('same_county', 'Same County');
                break;
        }

        $data['location_filter'] = $location_filter;
        $data['same_village_count'] = count($same_village_orgs);
        $data['same_ward_count'] = count($same_ward_orgs);
        $data['same_county_count'] = count($same_county_orgs);

        // Pass current org location info for display
        $data['org_village'] = $village;
        $data['org_ward'] = $ward;
        $data['org_county'] = $county;
        // Also pass as direct variables for use in view logic
        $data['village'] = $village;
        $data['ward'] = $ward;
        $data['county'] = $county;

        // Check for success/error messages from actions
        $data['success_message'] = $ses->pop('team_success');
        $data['error_message'] = $ses->pop('team_error');

        $this->view('caseworkersviews/caseworkerpages/commonpages/organization/teammanagement', $data);
    }

    /**
     * View a specific caseworker's profile
     */
    public function viewprofile()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        $cwModel = new Caseworkersindividualsignup();
        $caseModel = new Reportcasemodel();
        $orgModel = new Caseworkersorganizationsignup();

        $orgid = $ses->user('orgid');
        $caseworkerid = $_GET['id'] ?? null;

        if (!$caseworkerid) {
            $ses->set('team_error', __('invalid_request', 'Invalid request. No member specified.'));
            redirectcaseworker('Teammanagement');
        }

        // Fetch the caseworker and verify they belong to this org
        $caseworker = $cwModel->first(['caseworkerid' => $caseworkerid, 'orgid' => $orgid]);

        if (!$caseworker) {
            $ses->set('team_error', __('member_not_found', 'Team member not found or does not belong to your organization.'));
            redirectcaseworker('Teammanagement');
        }

        // Fetch case counts for this caseworker
        $assignedCases = $caseModel->where(['caseworker_id' => $caseworkerid]);
        $activeCases = 0;
        $resolvedCases = 0;
        $pendingCases = 0;

        if ($assignedCases) {
            foreach ($assignedCases as $c) {
                $cStatus = strtolower(trim($c->case_status ?? 'open'));
                if ($cStatus === 'resolved' || $cStatus === 'closed') {
                    $resolvedCases++;
                } elseif ($cStatus === 'open' || $cStatus === 'in_progress') {
                    $activeCases++;
                } else {
                    $pendingCases++;
                }
            }
        }

        $data = [];
        $data['user'] = $ses->user();
        $data['caseworker'] = $caseworker;
        $data['total_cases'] = $assignedCases ? count($assignedCases) : 0;
        $data['active_cases'] = $activeCases;
        $data['resolved_cases'] = $resolvedCases;
        $data['pending_cases'] = $pendingCases;

        // Get org info
        $org = $orgModel->first(['orgid' => $orgid]);
        $data['org_name'] = $org ? $org->org_name : 'GBV System';

        $this->view('caseworkersviews/caseworkerpages/commonpages/organization/teammanagement_viewprofile', $data);
    }

    /**
     * Show edit form for a team member
     */
    public function edit()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        $cwModel = new Caseworkersindividualsignup();
        $orgModel = new Caseworkersorganizationsignup();

        $orgid = $ses->user('orgid');
        $caseworkerid = $_GET['id'] ?? null;

        if (!$caseworkerid) {
            $ses->set('team_error', __('invalid_request', 'Invalid request. No member specified.'));
            redirectcaseworker('Teammanagement');
        }

        // Fetch the caseworker and verify they belong to this org
        $caseworker = $cwModel->first(['caseworkerid' => $caseworkerid, 'orgid' => $orgid]);

        if (!$caseworker) {
            $ses->set('team_error', __('member_not_found', 'Team member not found or does not belong to your organization.'));
            redirectcaseworker('Teammanagement');
        }

        $data = [];
        $data['user'] = $ses->user();
        $data['caseworker'] = $caseworker;

        $org = $orgModel->first(['orgid' => $orgid]);
        $data['org_name'] = $org ? $org->org_name : 'GBV System';

        $this->view('caseworkersviews/caseworkerpages/commonpages/organization/teammanagement_edit', $data);
    }

    /**
     * Process update for a team member
     */
    public function update()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectcaseworker('Teammanagement');
        }

        $cwModel = new Caseworkersindividualsignup();
        $orgid = $ses->user('orgid');
        $caseworkerid = $_POST['caseworkerid'] ?? null;

        if (!$caseworkerid) {
            $ses->set('team_error', __('invalid_request', 'Invalid request. No member specified.'));
            redirectcaseworker('Teammanagement');
        }

        // Verify the caseworker belongs to this org
        $caseworker = $cwModel->first(['caseworkerid' => $caseworkerid, 'orgid' => $orgid]);
        if (!$caseworker) {
            $ses->set('team_error', __('member_not_found', 'Team member not found or does not belong to your organization.'));
            redirectcaseworker('Teammanagement');
        }

        // Prepare update data - only allow updating certain fields
        $updateData = [];

        if (!empty($_POST['full_name'])) {
            $updateData['full_name'] = trim($_POST['full_name']);
        }
        if (!empty($_POST['professional_role'])) {
            $updateData['professional_role'] = trim($_POST['professional_role']);
        }
        if (!empty($_POST['department'])) {
            $updateData['department'] = trim($_POST['department']);
        }
        if (!empty($_POST['phone_number'])) {
            $updateData['phone_number'] = trim($_POST['phone_number']);
        }
        if (!empty($_POST['staff_id'])) {
            $updateData['staff_id'] = trim($_POST['staff_id']);
        }

        if (!empty($updateData)) {
            $cwModel->update($caseworkerid, $updateData, 'caseworkerid');
            $ses->set('team_success', __('member_updated', 'Team member updated successfully.'));
        } else {
            $ses->set('team_error', __('no_changes', 'No changes were made.'));
        }

        redirectcaseworker('Teammanagement');
    }

    /**
     * Toggle member status (activate/suspend)
     */
    public function togglestatus()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        $cwModel = new Caseworkersindividualsignup();
        $orgid = $ses->user('orgid');
        $caseworkerid = $_GET['id'] ?? null;

        if (!$caseworkerid) {
            $ses->set('team_error', __('invalid_request', 'Invalid request. No member specified.'));
            redirectcaseworker('Teammanagement');
        }

        // Verify the caseworker belongs to this org
        $caseworker = $cwModel->first(['caseworkerid' => $caseworkerid, 'orgid' => $orgid]);
        if (!$caseworker) {
            $ses->set('team_error', __('member_not_found', 'Team member not found or does not belong to your organization.'));
            redirectcaseworker('Teammanagement');
        }

        // Toggle status: pending -> active, active -> suspended, suspended -> active
        $currentStatus = strtolower(trim($caseworker->status ?? 'pending'));
        if ($currentStatus === 'pending') {
            $newStatus = 'active';
        } elseif ($currentStatus === 'active') {
            $newStatus = 'suspended';
        } else {
            $newStatus = 'active';
        }

        $cwModel->update($caseworkerid, ['status' => $newStatus], 'caseworkerid');

        $statusLabel = ($newStatus === 'active') ? __('activated', 'activated') : __('suspended', 'suspended');
        $ses->set('team_success', sprintf(__('member_status_changed', 'Team member %s successfully.'), $statusLabel));

        redirectcaseworker('Teammanagement');
    }

    /**
     * Remove a team member from the organization
     */
    public function remove()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        $cwModel = new Caseworkersindividualsignup();
        $orgid = $ses->user('orgid');
        $caseworkerid = $_GET['id'] ?? null;

        if (!$caseworkerid) {
            $ses->set('team_error', __('invalid_request', 'Invalid request. No member specified.'));
            redirectcaseworker('Teammanagement');
        }

        // Verify the caseworker belongs to this org
        $caseworker = $cwModel->first(['caseworkerid' => $caseworkerid, 'orgid' => $orgid]);
        if (!$caseworker) {
            $ses->set('team_error', __('member_not_found', 'Team member not found or does not belong to your organization.'));
            redirectcaseworker('Teammanagement');
        }

        // Remove org association instead of deleting the record
        $cwModel->update($caseworkerid, ['orgid' => null, 'status' => 'pending'], 'caseworkerid');

        $ses->set('team_success', __('member_removed', 'Team member has been removed from your organization.'));

        redirectcaseworker('Teammanagement');
    }

    /**
     * Invite a caseworker to join the organization
     */
    public function invite()
    {
        $ses = new Session();
        if (!$ses->isLoggedIn()) {
            redirectcaseworker('caseworkersignin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirectcaseworker('Teammanagement');
        }

        $cwModel = new Caseworkersindividualsignup();
        $orgModel = new Caseworkersorganizationsignup();

        $orgid = $ses->user('orgid');
        $email = trim($_POST['email'] ?? '');
        $professional_role = trim($_POST['professional_role'] ?? '');

        // Validate inputs
        if (empty($email) || empty($professional_role)) {
            $ses->set('team_error', __('invite_required_fields', 'Please provide both email and professional role.'));
            redirectcaseworker('Teammanagement');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $ses->set('team_error', __('invalid_email', 'Please provide a valid email address.'));
            redirectcaseworker('Teammanagement');
        }

        // Get org info for the email
        $org = $orgModel->first(['orgid' => $orgid]);
        $orgName = $org ? $org->org_name : 'Your Organization';

        // Check if a caseworker with this email exists
        $existingCaseworker = $cwModel->first(['email' => $email]);

        if ($existingCaseworker) {
            // Caseworker exists - check if they already belong to an org
            $existingOrgId = $existingCaseworker->orgid ?? 0;

            if (!empty($existingOrgId) && $existingOrgId > 0) {
                // Already belongs to an organization
                if ((int) $existingOrgId === (int) $orgid) {
                    $ses->set('team_error', __('already_in_team', 'This caseworker is already a member of your organization.'));
                } else {
                    $ses->set('team_error', __('belongs_to_other_org', 'This caseworker already belongs to another organization.'));
                }
                redirectcaseworker('Teammanagement');
            }

            // Caseworker exists but has no org - assign them as pending (admin must approve)
            $cwModel->update($existingCaseworker->caseworkerid, [
                'orgid' => $orgid,
                'professional_role' => $professional_role,
                'status' => 'pending'
            ], 'caseworkerid');

            // Send notification email
            $emailModel = new Email();
            $name = $existingCaseworker->full_name ?? 'Caseworker';
            $subject = "You've been added to " . $orgName;
            $message = "
                <h2 style='color: #2c3e50;'>Hello $name,</h2>
                <p>You have been added to the organization <strong>" . $orgName . "</strong> as a <strong>$professional_role</strong>.</p>
                <p>You can now log in to your account to access team resources and manage cases.</p>
                <div style='margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;'>
                    <p style='margin: 0;'><strong>Organization:</strong> " . $orgName . "</p>
                    <p style='margin: 5px 0 0 0;'><strong>Role:</strong> $professional_role</p>
                </div>
                <p>If you have any questions, please contact your organization administrator.</p>
                <p>Regards,<br>Team " . APP_NAME . "</p>
            ";
            $emailModel->send($email, $subject, $message);

            $ses->set('team_success', __('member_invited', 'Caseworker has been added to your organization successfully. An email notification has been sent.'));
        } else {
            // Caseworker doesn't exist in the system - send invitation email with signup link
            $emailModel = new Email();
            $signupLink = ROOTCASEWORKERS . '/caseworkersignup?org=' . urlencode($orgName);
            $subject = "You're invited to join " . $orgName;
            $message = "
                <h2 style='color: #2c3e50;'>Hello,</h2>
                <p>You have been invited to join the organization <strong>" . $orgName . "</strong> as a <strong>$professional_role</strong>.</p>
                <p>To accept this invitation, please click the button below to create your account:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='" . $signupLink . "' style='display: inline-block; padding: 14px 28px; background: #3498db; color: #ffffff; text-decoration: none; border-radius: 6px; font-size: 16px; font-weight: bold;'>Accept Invitation & Sign Up</a>
                </div>
                <p>Once you sign up, you will automatically be linked to <strong>" . $orgName . "</strong> and can start managing cases.</p>
                <div style='margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;'>
                    <p style='margin: 0;'><strong>Organization:</strong> " . $orgName . "</p>
                    <p style='margin: 5px 0 0 0;'><strong>Role:</strong> $professional_role</p>
                </div>
                <p>If you did not expect this invitation, please ignore this email.</p>
                <p>Regards,<br>Team " . APP_NAME . "</p>
            ";
            $emailModel->send($email, $subject, $message);

            $ses->set('team_success', __('invitation_sent', 'Invitation email has been sent successfully. The caseworker will be added to your organization once they sign up.'));
        }

        redirectcaseworker('Teammanagement');
    }
}
