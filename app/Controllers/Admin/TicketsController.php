<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TicketModel;
use Config\Database;

class TicketsController extends BaseController
{
    protected $ticketModel;
    protected $db;

    public function __construct()
    {
        $this->ticketModel = new TicketModel();
        $this->db = Database::connect();
    }

    // ===============================
    // TICKETS OVERVIEW (ADMIN)
    // ===============================
public function index()
{
    $status = $this->request->getGet('status');
    $engineer_id = $this->request->getGet('engineer_id');

    $builder = $this->db->table('tickets');
    $builder->select('
        tickets.id,
        tickets.service,
        tickets.status,
        customers.name AS customer_name,
        users.name AS engineer_name
    '); // These aliases 'customer_name' and 'engineer_name' are what the View now uses
    $builder->join('customers', 'customers.id = tickets.customer_id', 'left');
    $builder->join('users', 'users.id = tickets.engineer_id', 'left');

    // STATUS FILTER
    if ($status && $status !== 'all') {
        $builder->where('tickets.status', $status);
    }

    // ENGINEER FILTER
    if ($engineer_id && $engineer_id !== 'all') {
        $builder->where('tickets.engineer_id', $engineer_id);
    }

    $tickets = $builder->orderBy('tickets.id', 'DESC')->get()->getResultArray();

    // Engineers for filter dropdown
    $engineers = $this->db->table('users')
        ->select('id, name')
        ->where('role', 'engineer')
        ->get()
        ->getResultArray();

    return view('admin/tickets/index', [
        'tickets' => $tickets,
        'engineers' => $engineers
    ]);
}


    // ===============================
    // VIEW SINGLE TICKET
    // ===============================
    public function view($id)
    {
        $ticket = $this->db->table('tickets')
            ->select("
                tickets.*,
                IFNULL(customers.name, customers.email) AS customer_name,
                users.name AS engineer_name
            ")
            ->join('customers', 'customers.id = tickets.customer_id', 'left')
            ->join('users', 'users.id = tickets.engineer_id', 'left')
            ->where('tickets.id', $id)
            ->get()
            ->getRowArray();

        if (!$ticket) {
            return redirect()->to('/admin/tickets');
        }

        $engineers = $this->db->table('users')
            ->select('id, name')
            ->where('role', 'engineer')
            ->get()
            ->getResultArray();

        return view('admin/tickets/view', [
            'ticket'    => $ticket,
            'engineers' => $engineers
        ]);
    }

    // ===============================
    // ASSIGN ENGINEER
    // ===============================
    public function assign($ticketId)
    {
        $engineerId = $this->request->getPost('engineer_id');

        if (!$engineerId) {
            return redirect()->to('/admin/tickets');
        }

        $this->ticketModel
            ->where('id', $ticketId)
            ->set([
                'engineer_id' => $engineerId,
                'status'      => 'in_progress'
            ])
            ->update();

        return redirect()->to('/admin/tickets');
    }
}
