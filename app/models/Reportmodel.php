<?php

namespace app\models;

// deny acess to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;

use app\models\Session;

/**
 * User class
 */
class Reportmodel
{
  use Model;

  protected $table = 'cases';
  protected $primaryKey = 'caseid';

  protected $allowedColumns = [


    'casenumber',
    'case_type',
    'report_date',
    'report_time',
    'caseworkerid',
    'county',
    'ward',
    'village',
    'reporter_id',
    'is_anonymous',
    'status'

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

    'casenumber' => [
      'required',
    ],
    'case_type' => [
      'required',
    ],
    'report_date' => [
      'required',
    ],
    'report_time' => [
      'required',
    ],
    'caseworkerid' => [
      'required',
    ],
    'county' => [
      'required',
    ],
    'ward' => [
      'required',
    ],
    'village' => [
      'required',
    ],
    'reporter_id' => [
      'required',
    ],


  ];

  public function savereport($data)
  {

  }


}
