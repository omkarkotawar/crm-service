<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table      = 'services';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'ticket_id',
        'engineer_id',
        'service_date',
        'status',
        'remarks',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Fetch all services
    public function getServices()
    {
        return $this->findAll();
    }

    public function addService($data)
    {
        return $this->insert($data);
    }

    public function updateService($id, $data)
    {
        return $this->update($id, $data);
    }

    // Soft close service
    public function closeService($id)
    {
        return $this->update($id, ['service_status' => 'Completed']);
    }
}
