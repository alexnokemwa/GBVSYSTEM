<?php

namespace app\models;

// deny access to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

/**
 * Broadcast model for managing organization-wide announcements
 */
class Broadcast
{
    use \app\core\Model;

    protected $table = 'broadcasts';
    protected $primaryKey = 'broadcastid';
    protected $allowedColumns = [
        'orgid',
        'sender_id',
        'sender_name',
        'message',
        'priority'
    ];

    /**
     * Get recent broadcasts for an organization
     */
    public function getRecentBroadcasts($orgid, $limit = 10)
    {
        $query = "SELECT * FROM $this->table WHERE orgid = :orgid ORDER BY created_at DESC LIMIT $limit";
        return $this->query($query, ['orgid' => $orgid]);
    }

    /**
     * Send a broadcast message to all caseworkers in an organization
     */
    public function sendBroadcast($orgid, $sender_id, $sender_name, $message, $priority = 'normal')
    {
        $data = [
            'orgid' => $orgid,
            'sender_id' => $sender_id,
            'sender_name' => $sender_name,
            'message' => $message,
            'priority' => $priority
        ];

        return $this->insert($data);
    }
}
