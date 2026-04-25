<?php

namespace app\models;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;

use app\models\Session;
use app\models\Email;

/**
 * Admin class
 */
class Admin
{
    use Model;

    protected $table = 'admins';
    protected $primaryKey = 'adminid';
    protected $loginUniqueColumn = 'email';

    protected $allowedColumns = [

        'full_name',
        'staff_id',
        'department',
        'email',
        'phone_number',
        'password',
        'role',
        'status',

    ];

    /*****************************
     * 	rules include:
        required
        alpha
        email
        numeric
        unique
        symbol
        longer_than_8_chars
        alpha_numeric_symbol
        alpha_numeric
        alpha_symbol
     *
     ****************************/
    protected $validationRules = [

        'full_name' => [
            'alpha_space',
            'required',
        ],
        'staff_id' => [
            'alpha_numeric_symbol_space',
            'unique',
            'required',
        ],
        'department' => [
            'alpha_space',
            'required',
        ],
        'email' => [
            'email',
            'unique',
            'required',
        ],
        'phone_number' => [
            'numeric',
            'unique',
            'required',
        ],
        'password' => [
            'required',
            'not_less_than_8_chars',
        ],
        'confirm_password' => [
            'required',
            'passwordmatch',
            'not_less_than_8_chars',
        ],
        'role' => [
            'required',
        ],
        'signupid' => [
            'required',
        ],
        'terms' => [
            'requiredterms',
        ],
    ];

    public function signup($data)
    {
        // First run standard validation (required, format, unique, etc.)
        if (!$this->validate($data)) {
            return false;
        }

        // Then validate signup ID exists and matches role
        $signupCode = $this->getValidSignupCode($data['role'] ?? 'super_admin', $data['signupid']);
        if (!$signupCode) {
            $this->errors['signupid'] = "Invalid or inactive Signup ID, or role mismatch";
            return false;
        }

        // Proceed with admin creation
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['date_created'] = date("Y-m-d H:i:s");
        $data['status'] = 'active';
        unset($data['signupid']); // Don't insert signupid into admins table

        // insert() returns the last insert ID
        $adminId = $this->insert($data);

        if (!$adminId) {
            $this->errors['database'] = "Failed to create admin account. Please try again.";
            return false;
        }

        // Mark signup code as used
        $this->markSignupCodeUsed($signupCode->id, $adminId);

        // Send welcome email
        $email_model = new Email();
        $email_model->sendAdminSignupWelcome($data);

        redirectadmin('adminsignin');
    }

    /**
     * Validate if a signup code exists and is available for use
     * @param string $role Expected role for this signup
     * @param string $signupid The signup code to validate
     * @return object|bool Signup code object if valid, false otherwise
     */
    public function getValidSignupCode(string $role, string $signupid)
    {
        $query = "SELECT * FROM admin_signup_codes 
                  WHERE signupid = :signupid 
                  AND status = 'active' 
                  AND used_by IS NULL";

        if ($role === 'regional_coordinator') {
            $query .= " AND role = 'regional_coordinator'";
        } else {
            $query .= " AND role = 'super_admin'";
        }

        // Check expiry if column exists
        $query .= " AND (expires_at IS NULL OR expires_at > NOW())";

        $result = $this->query($query, ['signupid' => $signupid]);

        return $result[0] ?? false;
    }

    /**
     * Mark a signup code as used
     * @param int $codeId The signup code ID
     * @param int $adminId The newly created admin ID
     */
    public function markSignupCodeUsed(int $codeId, int $adminId): void
    {
        $this->query(
            "UPDATE admin_signup_codes 
             SET used_by = :adminId, 
                 used_at = NOW(), 
                 status = 'used' 
             WHERE id = :codeId",
            ['adminId' => $adminId, 'codeId' => $codeId]
        );
    }

    public function login($data)
    {
        $row = $this->first([$this->loginUniqueColumn => $data[$this->loginUniqueColumn]]);

        if ($row) {

            //confirm password
            if (password_verify($data['password'], $row->password)) {
                $ses = new Session();
                $ses->auth($row);
                redirectadmin('adminhome');
            } else {
                $this->errors[$this->loginUniqueColumn] = "Wrong $this->loginUniqueColumn or password";
            }
        } else {
            $this->errors[$this->loginUniqueColumn] = "Wrong $this->loginUniqueColumn or password";
        }
    }
}
