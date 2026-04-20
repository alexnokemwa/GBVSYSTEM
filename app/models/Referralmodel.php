<?php

namespace app\models;

defined('ROOTPATH') or exit('Access Denied!');

use app\core\Model;

/**
 * Referralmodel class
 */
class Referralmodel
{
    use Model;

    protected $table = 'referrals';
    protected $primaryKey = 'referral_id';

    protected $allowedColumns = [
        'case_id',
        'referring_caseworker_id',
        'receiving_org_id',
        'referral_type',
        'priority_level',
        'notes',
        'status'
    ];

    protected $validationRules = [
        'case_id' => ['required', 'numeric'],
        'referring_caseworker_id' => ['required', 'numeric'],
        'receiving_org_id' => ['required', 'numeric'],
        'referral_type' => ['required'],
        'priority_level' => ['required'],
    ];

    /**
     * Records a new referral and logs it in case updates
     */
    public function createReferral($data)
    {
        if ($this->validate($data)) {
            $this->insert($data);
            return true;
        }
        return false;
    }
}
