<?php

namespace app\models;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;

use app\models\Session;

/**
 * Caseworkerindividualsignup class
 */
class Caseworkersindividualsignup
{
    use Model;

    protected $table = 'caseworkers';
    protected $primaryKey = 'caseworkerid';
    protected $loginUniqueColumn = 'email';

    protected $allowedColumns = [

        'full_name',
        'staff_id',
        'department',
        'organization',
        'orgid',
        'professional_role',
        'email',
        'phone_number',
        'password',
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
            'alpha_numeric_symbol_space',
            'required',
        ],
        'organization' => [
            'alpha_space',
            'required',
        ],
        'orgid' => [
            'numeric',
        ],
        'professional_role' => [
            'alpha_space',
            'required',
        ],
        'email' => [
            'email',
            'unique',
            'required',
        ],
        'phone_number' => [
            'phone',
            'unique',
            'required',
        ],
        'password' => [
            'not_less_than_8_chars',
            'required',
        ],
        'confirm_password' => [
            'not_less_than_8_chars',
            'passwordmatch',
            'required',
        ],
        'terms' => [
            'requiredterms',
        ],
    ];

    public function individualcaseworkersignup($data)
    {
        if ($this->validate($data)) {
            // Check that email is not already used by an organization
            $orgModel = new \app\models\Caseworkersorganizationsignup();
            if ($orgModel->first(['org_email' => $data['email']])) {
                $this->errors['email'] = "This email is already registered as an organization account. Please use a different email.";
                return;
            }

            // Hash the password
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

            // Remove fields not in the database table
            unset($data['confirm_password']);
            unset($data['terms']);

            // Set default status to 'pending' - admin must approve before login
            if (!isset($data['status']) || empty($data['status'])) {
                $data['status'] = 'pending';
            }

            $this->insert($data);
            redirectcaseworker('caseworkersignin');
        }
    }

    public function caseworkerindividualsignin($data)
    {
        $row = $this->first([$this->loginUniqueColumn => $data[$this->loginUniqueColumn]]);

        if ($row) {

            //confirm password
            if (password_verify($data['password'], $row->password)) {
                // Check if account is pending approval
                $status = strtolower(trim($row->status ?? ''));
                if ($status === 'pending') {
                    $this->errors['status'] = "Your account is pending approval. Please wait for your organization administrator to activate your account.";
                    return;
                }

                $ses = new Session();
                $ses->auth($row);
                redirectcaseworker($this->getProfessionalRoleRoute($row->professional_role ?? ''));
            } else {
                $this->errors['password'] = "Wrong password";
            }
        } else {
            $this->errors[$this->loginUniqueColumn] = "Wrong $this->loginUniqueColumn or password";
        }
    }

    private function getProfessionalRoleRoute(string $professionalRole): string
    {
        return match (strtolower(trim($professionalRole))) {
            'doctor' => 'Hospital',
            'police officer' => 'Police',
            'community worker' => 'Counseling',
            'legal assistance' => 'Ngos',
            default => 'Caseworkerhome',
        };
    }

}
