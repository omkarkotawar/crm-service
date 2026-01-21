<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TicketModel;
use App\Models\UserModel;

class AdminTicketsController extends BaseController
{
    public function index()
    {
        $ticketModel = new TicketModel();
        $userModel   = new UserModel();

        $tickets = $ticketModel
            ->select('
                tickets.id,
                tickets.description,
                tickets.status,
                customers.name AS customer_name,
                engineers.name AS engineer_name
            ')
            ->join('users customers', 'customers.id = tickets.customer_id')
            ->join('users engineers', 'engineers.id = tickets.engineer_id', 'left')
            ->findAll();

        $engineers = $userModel
            ->select('id, name')
            ->where('role', 'engineer')
            ->findAll();

        return view('admin/tickets/index', [
            'tickets'   => $tickets,
            'engineers' => $engineers
        ]);
    }

    // 🔹 SHOW ASSIGN PAGE
    public function assign($ticketId)
    {
        $ticketModel = new TicketModel();
        $userModel   = new UserModel();

        $ticket = $ticketModel->find($ticketId);

        if (!$ticket) {
            return redirect()->to('admin/tickets');
        }

        $engineers = $userModel
            ->select('id, name')
            ->where('role', 'engineer')
            ->findAll();

        return view('admin/tickets/assign', [
            'ticket'    => $ticket,
            'engineers' => $engineers
        ]);
    }

    // 🔹 SAVE ASSIGNMENT
    public function saveAssign($ticketId)
    {
        $engineerId = $this->request->getPost('engineer_id');

        $ticketModel = new TicketModel();
        $ticketModel->update($ticketId, [
            'engineer_id' => $engineerId,
            'status'      => 'Assigned'
        ]);

        return redirect()->to('admin/tickets')
            ->with('success', 'Engineer assigned successfully');
    }
}
