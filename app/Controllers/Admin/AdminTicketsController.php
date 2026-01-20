<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AdminTicketsController extends BaseController
{
    public function index()
    {
    $db = \Config\Database::connect();

    $tickets = $db->table('tickets')
        ->select('tickets.*, users.name as customer_name')
        ->join('users', 'users.id = tickets.customer_id')
        ->orderBy('tickets.created_at', 'DESC')
        ->get()
        ->getResult();

    return view('admin/tickets/index', [
        'tickets' => $tickets
    ]);
    }
    public function assign($ticketId)
{
    $db = \Config\Database::connect();

    // Fetch ticket
    $ticket = $db->table('tickets')
        ->where('id', $ticketId)
        ->get()
        ->getRow();

    // Fetch engineers
    $engineers = $db->table('users')
        ->where('role', 'engineer')
        ->get()
        ->getResult();


    return view('admin/tickets/assign', [
        'ticket' => $ticket,
        'engineers' => $engineers
    ]);
}

public function saveAssign($ticketId)
{
    $engineerId = $this->request->getPost('engineer_id');

    $db = \Config\Database::connect();

    $db->table('tickets')
        ->where('id', $ticketId)
        ->update([
            'engineer_id' => $engineerId,
            'status' => 'Assigned'
        ]);

    return redirect()->to('/admin/tickets')
        ->with('success', 'Engineer assigned successfully');
}


}
