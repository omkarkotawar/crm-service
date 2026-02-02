<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table      = 'tickets';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'ticket_number',
        'customer_id',
        'engineer_id',
        'service_category',
        'description',
        'status'
    ];

    protected $useTimestamps = true;

    // =========================
    // CREATE TICKET (Customer)
    // =========================
    public function createTicket(array $data)
    {
        $data['status'] = 'New';
        return $this->insert($data);
    }

    // =========================
    // ASSIGN ENGINEER (Admin)
    // =========================
    public function assignEngineer(int $ticketId, int $engineerId)
    {
        return $this->update($ticketId, [
            'engineer_id' => $engineerId,
            'status'      => 'Assigned'
        ]);
    }

    // =========================
    // UPDATE STATUS (Engineer)
    // =========================
    public function updateStatus(int $ticketId, string $newStatus)
    {
        $allowed = ['In Progress', 'Completed'];

        if (!in_array($newStatus, $allowed)) {
            return false;
        }

        return $this->update($ticketId, [
            'status' => $newStatus
        ]);
    }

    // =========================
    // CLOSE TICKET (Admin)
    // =========================
    public function closeTicket(int $ticketId)
    {
        return $this->update($ticketId, [
            'status' => 'Closed'
        ]);
    }

    // =========================
    // FETCH METHODS
    // =========================
    public function getAllTickets()
    {
        return $this->findAll();
    }

    public function getTicketsByCustomer(int $customerId)
    {
        return $this->where('customer_id', $customerId)->findAll();
    }

    public function getTicketsByEngineer(int $engineerId)
    {
        return $this->where('engineer_id', $engineerId)->findAll();
    }

    public function getTicketById(int $id)
    {
        return $this->find($id);
    }
}
