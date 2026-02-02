<?php

namespace App\Controllers\Engineer;

use App\Controllers\BaseController;
use Config\Database;

class EngineerTicketsController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // ======================
    // ENGINEER DASHBOARD
    // ======================
    public function index()
    {
        $engineerId = session()->get('user_id');

        $tickets = $this->db->table('tickets')
            ->select('
                tickets.id,
                tickets.service,
                tickets.status,
                users.name AS customer_name,
                engineers.name AS engineer_name
            ')
            ->join('users', 'users.id = tickets.customer_id', 'left')
            ->join('users AS engineers', 'engineers.id = tickets.engineer_id', 'left')
            ->where('tickets.engineer_id', $engineerId)
            ->orderBy('tickets.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/engineers/index', [
            'tickets' => $tickets
        ]);
    }

    // ======================
    // VIEW SINGLE TICKET
    // ======================
    public function view($id)
    {
        $engineerId = session()->get('user_id');

        $ticket = $this->db->table('tickets')
            ->select('
                tickets.*,
                users.name AS customer_name,
                users.phone AS customer_phone,
                users.address AS customer_address,
                engineers.name AS engineer_name
            ')
            ->join('users', 'users.id = tickets.customer_id', 'left')
            ->join('users AS engineers', 'engineers.id = tickets.engineer_id', 'left')
            ->where('tickets.id', $id)
            ->where('tickets.engineer_id', $engineerId)
            ->get()
            ->getRowArray();

        if (!$ticket) {
            return redirect()->to('/engineer/dashboard');
        }

        return view('admin/engineers/view', [
            'ticket' => $ticket
        ]);
    }

    // ======================
    // UPDATE STATUS
    // ======================
    public function updateStatus($id)
    {
        $engineerId = session()->get('user_id');
        $status     = $this->request->getPost('status');

        if (!$status) {
            return redirect()->back();
        }

        $this->db->table('tickets')
            ->where('id', $id)
            ->where('engineer_id', $engineerId)
            ->update([
                'status' => $status
            ]);

        return redirect()->to('/engineer/dashboard');
    }
}
