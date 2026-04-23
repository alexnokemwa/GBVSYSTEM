<?php

namespace app\models;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;

use app\models\Session;
use app\models\Email;

/**
 * User class
 */
class User
{
    use Model;

    protected $table = 'users';
    protected $primaryKey = 'userid';
    protected $loginUniqueColumn = 'phone_number';

    protected $allowedColumns = [

        'name',
        'email',
        'phone_number',
        'idno',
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


        'name' => [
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
        'idno' => [
            'numeric',
            'unique',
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
            'required',
            'not_less_than_8_chars',
        ],
        'confirm_password' => [
            'required',
            'passwordmatch',
            'not_less_than_8_chars',
        ],
        'terms' => [
            'requiredterms',
        ],
    ];

    public function signup($data)
    {
        if ($this->validate($data)) {
            //add extra user columns here
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $data['date'] = date("Y-m-d H:i:s");
            $data['date_created'] = date("Y-m-d H:i:s");
            $data['status'] = 'active';
            $this->insert($data);

            // Send welcome email
            $email_model = new Email();
            $email_model->sendSignupWelcome($data);

            redirect('login');
        }
    }

    public function login($data)
    {
        $row = $this->first([$this->loginUniqueColumn => $data[$this->loginUniqueColumn]]);

        if ($row) {

            //confirm password
            if (password_verify($data['password'], $row->password)) {
                $ses = new Session();
                $ses->auth($row);
                redirect('userloggedinhome');
            } else {
                $this->errors[$this->loginUniqueColumn] = "Wrong $this->loginUniqueColumn or password";
            }
        } else {
            $this->errors[$this->loginUniqueColumn] = "Wrong $this->loginUniqueColumn or password";
        }
    }

}
