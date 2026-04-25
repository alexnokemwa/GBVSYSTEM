<?php

namespace app\models;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;

use app\models\Session;

/**
 * Caseworkersorganizationsignup class
 */
class Caseworkersorganizationsignup
{
    use Model;

    protected $table = 'organizations';
    protected $primaryKey = 'orgid';
    protected $loginUniqueColumn = 'org_email';

    protected $allowedColumns = [

        'org_name',
        'org_email',
        'org_phone_number',
        'org_idno',
        'org_type',
        'admin_name',
        'county',
        'ward',
        'village',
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


        'org_name' => [
            'alpha_space',
            'required',
            'unique',
        ],
        'org_email' => [
            'email',
            'unique',
            'required',
        ],
        'org_phone_number' => [
            'numeric',
            'unique',
            'required',
        ],
        'org_idno' => [
            'alpha_numeric_symbol_space',
            'unique',
            'required',
        ],
        'org_type' => [
            'required',
        ],
        'admin_name' => [
            'alpha_space',
            'required',
        ],
        'county' => [
            'alpha_space',
            'required',
        ],
        'ward' => [
            'alpha_space',
            'required',
        ],
        'village' => [
            'alpha_space',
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

    public function signuporganization($data)
    {
        if ($this->validate($data)) {
            // Check that email is not already used by an individual caseworker
            $cwModel = new \app\models\Caseworkersindividualsignup();
            if ($cwModel->first(['email' => $data['org_email']])) {
                $this->errors['org_email'] = "This email is already registered as an individual caseworker account. Please use a different email.";
                return;
            }

            //add extra user columns here
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

            $this->insert($data);
            redirectcaseworker('caseworkersignin');
        }
    }

    public function caseworkerorganizationsignin($data)
    {
        $row = $this->first([$this->loginUniqueColumn => $data[$this->loginUniqueColumn]]);

        if ($row) {

            //confirm password
            if (password_verify($data['password'], $row->password)) {
                // Check if organization account is active
                $status = strtolower(trim($row->status ?? ''));
                if ($status === 'pending') {
                    $this->errors['status'] = "Your organization account is pending approval. Please wait for the system administrator to activate your account.";
                    return;
                }
                if ($status === 'suspended') {
                    $this->errors['status'] = "Your organization account has been suspended. Please contact the system administrator.";
                    return;
                }

                $ses = new Session();
                $ses->auth($row);
                redirectcaseworker('Organizationdashboard');
            } else {
                $this->errors['password'] = "Wrong password";
            }
        } else {
            $this->errors[$this->loginUniqueColumn] = "Wrong $this->loginUniqueColumn or password";
        }
    }

}
