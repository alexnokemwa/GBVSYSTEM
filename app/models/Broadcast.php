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
     * Get unseen broadcasts for a user in an organization
     */
    public function getUnseenBroadcasts($orgid, $userId)
    {
        $query = "SELECT b.* FROM $this->table b 
                  WHERE b.orgid = :orgid 
                  AND b.broadcastid NOT IN (
                      SELECT broadcastid FROM broadcast_seen 
                      WHERE user_id = :user_id
                  ) 
                  ORDER BY b.created_at DESC";
        return $this->query($query, ['orgid' => $orgid, 'user_id' => $userId]);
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

    /**
     * Delete a broadcast by ID (only the sender can delete)
     */
    public function deleteBroadcast($broadcastid, $sender_id)
    {
        // First check if the broadcast belongs to this sender
        $broadcast = $this->first(['broadcastid' => $broadcastid, 'sender_id' => $sender_id]);
        if (!$broadcast) {
            return false;
        }
        // Delete from broadcast_seen table
        $this->query("DELETE FROM broadcast_seen WHERE broadcastid = :broadcastid", ['broadcastid' => $broadcastid]);
        // Delete the broadcast itself
        $this->delete($broadcastid, 'broadcastid');
        return true;
    }

    /**
     * Mark a broadcast as seen by a user
     */
    public function markAsSeen($broadcastid, $userId)
    {
        // Check if already marked
        $check = $this->query(
            "SELECT id FROM broadcast_seen WHERE broadcastid = :broadcastid AND user_id = :user_id",
            ['broadcastid' => $broadcastid, 'user_id' => $userId]
        );

        if (empty($check)) {
            return $this->query(
                "INSERT INTO broadcast_seen (broadcastid, user_id) VALUES (:broadcastid, :user_id)",
                ['broadcastid' => $broadcastid, 'user_id' => $userId]
            );
        }

        return true;
    }

    /**
     * Mark all broadcasts as seen by a user
     */
    public function markAllAsSeen($orgid, $userId)
    {
        $broadcasts = $this->getRecentBroadcasts($orgid);
        if ($broadcasts) {
            foreach ($broadcasts as $b) {
                $this->markAsSeen($b->broadcastid, $userId);
            }
        }
        return true;
    }
}
