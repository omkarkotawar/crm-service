<?php

namespace App\Models;

use CodeIgniter\Model;

class DeviceModel extends Model
{
    protected $table      = 'devices';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'customer_id',
        'device_name',
        'model_no',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Get active devices only
    public function getDevices()
    {
        return $this->where('status', 1)->findAll();
    }

    public function addDevice($data)
    {
        return $this->insert($data);
    }

    public function updateDevice($id, $data)
    {
        return $this->update($id, $data);
    }

    // Soft delete
    public function disableDevice($id)
    {
        return $this->update($id, ['status' => 0]);
    }
}
