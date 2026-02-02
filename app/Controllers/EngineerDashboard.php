<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Database;

class EngineerDashboard extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // ENGINEER DASHBOARD
    public function index()
    {
        return view('dashboards/engineer');
    }

    // ENGINEER: MY ASSIGNED TICKETS
    public function tickets()
    {
        $engineerId = session()->get('user_id');

        $tickets = $this->db->table('tickets')
            ->select("
                tickets.id,
                tickets.service,
                tickets.status,
                IFNULL(customers.name, customers.email) AS customer_name
            ")
            ->join('customers', 'customers.id = tickets.customer_id', 'left')
            ->where('tickets.engineer_id', $engineerId)
            ->orderBy('tickets.id', 'DESC')
            ->get()
            ->getResultArray();

        // 🔁 REUSING ADMIN VIEW
        return view('admin/tickets/index', [
            'tickets'   => $tickets,
            'engineers' => [], // required by view, keep empty
            'engineerMode' => true // FLAG
        ]);
    }

    // ENGINEER: VIEW SINGLE TICKET
    public function view($id)
    {
        $engineerId = session()->get('user_id');

        $ticket = $this->db->table('tickets')
            ->select("
                tickets.*,
                IFNULL(customers.name, customers.email) AS customer_name
            ")
            ->join('customers', 'customers.id = tickets.customer_id', 'left')
            ->where('tickets.id', $id)
            ->where('tickets.engineer_id', $engineerId) // 🔒 SECURITY
            ->get()
            ->getRowArray();

        if (!$ticket) {
            return redirect()->to('/engineer/tickets');
        }

        return view('admin/tickets/view', [
            'ticket' => $ticket,
            'engineerMode' => true // FLAG
        ]);
    }

    // ENGINEER: UPDATE STATUS
    public function updateStatus($id)
    {
        $engineerId = session()->get('user_id');
        $status = $this->request->getPost('status');

        if (!in_array($status, ['open', 'in_progress', 'completed'])) {
            return redirect()->back();
        }

        $this->db->table('tickets')
            ->where('id', $id)
            ->where('engineer_id', $engineerId) // 🔒 SECURITY
            ->update([
                'status' => $status
            ]);

        return redirect()->back();
    }
}
