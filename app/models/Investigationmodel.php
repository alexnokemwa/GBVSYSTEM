<?php

namespace app\models;

defined('ROOTPATH') or exit('Access Denied!');

use app\core\Model;

/**
 * Investigationmodel class
 */
class Investigationmodel
{
    use Model;

    protected $table = 'investigations';
    protected $primaryKey = 'investigation_id';

    protected $allowedColumns = [
        'case_id',
        'lead_officer_id',
        'priority_level',
        'investigation_notes',
        'status'
    ];

    protected $validationRules = [
        'case_id' => ['required', 'numeric'],
        'lead_officer_id' => ['required', 'numeric'],
        'priority_level' => ['required'],
    ];

    /**
     * Records a new investigation
     */
    public function startInvestigation($data)
    {
        if ($this->validate($data)) {
            $this->insert($data);
            return true;
        }
        return false;
    }
}
