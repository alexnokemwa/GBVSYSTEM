<?php

/**
 * Session class
 * Save or read data to the current session
 */

namespace app\models;

defined('ROOTPATH') or exit('Access Denied!');

class Session
{
    public $mainkey = 'APP';
    public $userkey = 'USER';


    /** activate session if not yet started **/
    private function startSession(): int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return 1;
    }

    /** put data into the session **/
    public function set(mixed $keyOrArray, mixed $value = ''): int
    {
        $this->startSession();

        if (is_array($keyOrArray)) {
            foreach ($keyOrArray as $key => $value) {

                $_SESSION[$this->mainkey][$key] = $value;
            }

            return 1;
        }

        $_SESSION[$this->mainkey][$keyOrArray] = $value;

        return 1;
    }

    /** get data from the session. default is return if data not found **/
    public function get(string $key, mixed $default = ''): mixed
    {

        $this->startSession();

        if (isset($_SESSION[$this->mainkey][$key])) {
            return $_SESSION[$this->mainkey][$key];
        }

        return $default;
    }

    /** saves the user row data into the session after a login **/
    public function auth(mixed $user_row): int
    {
        $this->startSession();

        $_SESSION[$this->userkey] = $user_row;

        return 0;
    }

    /** removes user data from the session **/
    public function logout(): int
    {
        $this->startSession();

        if (!empty($_SESSION[$this->userkey])) {

            unset($_SESSION[$this->userkey]);
        }

        return 0;
    }

    /** checks if user is logged in and their status is still active **/
    public function isLoggedIn(): bool
    {
        $this->startSession();

        if (!empty($_SESSION[$this->userkey])) {

            $user = $_SESSION[$this->userkey];

            // Determine user type and verify status accordingly:
            // 1. Admin accounts (have adminid) -> check admins table status
            // 2. Organization accounts (have orgid, no caseworkerid) -> check organizations table status
            // 3. Caseworkers belonging to an org (have both caseworkerid and orgid) -> check organization's status
            // 4. Individual caseworkers (have caseworkerid, no orgid) -> check caseworkers table status
            $isAdmin = !empty($user->adminid);
            $isOrgAccount = !empty($user->orgid) && empty($user->caseworkerid);
            $isOrgMember = !empty($user->caseworkerid) && !empty($user->orgid);
            $isIndividual = !empty($user->caseworkerid) && empty($user->orgid);

            if ($isAdmin) {
                // Admin account - check admins table status
                $model = new \app\models\Admin();
                $dbUser = $model->first(['adminid' => $user->adminid]);
                if ($dbUser) {
                    $status = strtolower(trim($dbUser->status ?? ''));
                    if ($status !== 'active') {
                        $this->logout();
                        return false;
                    }
                }
            } elseif ($isOrgAccount) {
                // Organization account - check organization status
                // Organizations use ENUM('pending','approved','rejected','suspended')
                $model = new \app\models\Caseworkersorganizationsignup();
                $dbUser = $model->first(['orgid' => $user->orgid]);
                if ($dbUser) {
                    $status = strtolower(trim($dbUser->status ?? ''));
                    if ($status !== 'approved') {
                        $this->logout();
                        return false;
                    }
                }
            } elseif ($isOrgMember) {
                // Caseworker belonging to an organization - check organization's status
                // Organizations use ENUM('pending','approved','rejected','suspended')
                $orgModel = new \app\models\Caseworkersorganizationsignup();
                $org = $orgModel->first(['orgid' => $user->orgid]);
                if ($org) {
                    $orgStatus = strtolower(trim($org->status ?? ''));
                    if ($orgStatus !== 'approved') {
                        $this->logout();
                        return false;
                    }
                }
            } elseif ($isIndividual) {
                // Individual caseworker - check their own status
                $model = new \app\models\Caseworkersindividualsignup();
                $dbUser = $model->first(['caseworkerid' => $user->caseworkerid]);
                if ($dbUser) {
                    $status = strtolower(trim($dbUser->status ?? ''));
                    if ($status !== 'active') {
                        $this->logout();
                        return false;
                    }
                }
            }

            return true;
        }

        return false;
    }

    /** checks if an admin is logged in **/
    public function isAdminLoggedIn(): bool
    {
        $this->startSession();

        if (!empty($_SESSION[$this->userkey])) {
            $user = $_SESSION[$this->userkey];

            // Check if this is an admin user (has adminid)
            if (!empty($user->adminid)) {
                // Verify admin status is still active
                $model = new \app\models\Admin();
                $dbUser = $model->first(['adminid' => $user->adminid]);
                if ($dbUser) {
                    $status = strtolower(trim($dbUser->status ?? ''));
                    if ($status === 'active') {
                        return true;
                    }
                }
                // If admin not found or not active, logout
                $this->logout();
            }
        }

        return false;
    }

    /** gets data from a column in the session user data **/
    public function user(string $key = '', mixed $default = ''): mixed
    {
        $this->startSession();

        if (empty($key) && !empty($_SESSION[$this->userkey])) {

            return $_SESSION[$this->userkey];
        } elseif (!empty($_SESSION[$this->userkey]->$key)) {

            return $_SESSION[$this->userkey]->$key;
        }

        return $default;
    }

    /** returns data from a key and deletes it **/
    public function pop(string $key, mixed $default = ''): mixed
    {
        $this->startSession();

        if (!empty($_SESSION[$this->mainkey][$key])) {

            $value = $_SESSION[$this->mainkey][$key];
            unset($_SESSION[$this->mainkey][$key]);
            return $value;
        }

        return $default;
    }

    /** returns all data from the APP array **/
    public function all(): mixed
    {
        $this->startSession();

        if (isset($_SESSION[$this->mainkey])) {
            return $_SESSION[$this->mainkey];
        }

        return [];
    }


}
