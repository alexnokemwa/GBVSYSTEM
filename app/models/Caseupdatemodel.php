<?php

namespace app\models;

// deny access to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');
use app\core\Model;

/**
 * Caseupdatemodel class
 */
class Caseupdatemodel
{
    use Model;

    protected $table = 'caseupdates';
    protected $primaryKey = 'updateid';

    protected $allowedColumns = [
        'caseid',
        'update_description',
        'status',
        'userid',
        'created_at'
    ];

    protected $validationRules = [
        'caseid' => ['required'],
        'update_description' => ['required'],
        'status' => ['required']
    ];
}
