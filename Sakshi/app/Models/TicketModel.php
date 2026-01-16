<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table      = 'tickets';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'customer_id',
        'device_id',
        'engineer_id',
        'issue',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Get all tickets
    public function getTickets()
    {
        return $this->findAll();
    }

    public function addTicket($data)
    {
        return $this->insert($data);
    }

    public function updateTicket($id, $data)
    {
        return $this->update($id, $data);
    }

    // Soft delete (close ticket)
    public function closeTicket($id)
    {
        return $this->update($id, ['status' => 'Closed']);
    }
}
