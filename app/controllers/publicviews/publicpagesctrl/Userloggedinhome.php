<?php

namespace app\controllers;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

use app\core\Controller;
use app\models\Session;
use app\models\Reportcasemodel;

/**
 * userloggedinhome class
 */
class userloggedinhome extends Controller
{
  public function index()
  {
    $ses = new Session();
    if (!$ses->isLoggedIn()) {
        redirect('login');
    }

    $data = [];

    if ($ses->isLoggedIn()) {
      $userid = $ses->user("userid");
      $reportcase = new Reportcasemodel();

      $query = "SELECT cases.*, 
                  (SELECT status 
                   FROM caseupdates 
                   WHERE caseupdates.caseid = cases.caseid 
                   ORDER BY created_at DESC LIMIT 1) as latest_status 
                  FROM cases 
                  WHERE userid = :userid 
                  ORDER BY created_at DESC";

      $user_cases = $reportcase->query($query, ['userid' => $userid]);
      $data['my_cases'] = $user_cases ? $user_cases : [];
    }

    $this->view('publicviews/publicpagesviews/userloggedinhome', $data);
  }
}
