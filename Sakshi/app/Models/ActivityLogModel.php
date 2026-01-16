<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table      = 'activity_logs';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'activity',
        'created_at'
    ];

    protected $useTimestamps = false; // created_at handled by DB

    // Fetch all logs
    public function getLogs()
    {
        return $this->orderBy('id', 'DESC')->findAll();
    }

    // Insert log
    public function addLog($data)
    {
        return $this->insert($data);
    }
}
