<?php

namespace App\Models;

use CodeIgniter\Model;

class EngineerModel extends Model
{
    protected $table      = 'engineers';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'phone',
        'specialization',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Fetch only active engineers
    public function getEngineers()
    {
        return $this->where('status', 1)->findAll();
    }

    // Insert engineer
    public function addEngineer($data)
    {
        return $this->insert($data);
    }

    // Update engineer
    public function updateEngineer($id, $data)
    {
        return $this->update($id, $data);
    }

    // Soft delete engineer
    public function disableEngineer($id)
    {
        return $this->update($id, ['status' => 0]);
    }
}
