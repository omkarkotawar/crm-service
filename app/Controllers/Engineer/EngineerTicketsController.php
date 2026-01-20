<?php

namespace App\Controllers\Engineer;

use App\Controllers\BaseController;

class EngineerTicketsController extends BaseController
{
    public function index()
{
    $ticketModel = new \App\Models\TicketModel();

    $engineerId = session()->get('user_id');

    $tickets = $ticketModel
        ->where('engineer_id', $engineerId)
        ->findAll();

    return view('engineer/tickets/index', [
        'tickets' => $tickets
    ]);
}
public function edit($id)
{
    $ticketModel = new \App\Models\TicketModel();

    $ticket = $ticketModel->asObject()->find($id);

    if (!$ticket) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Ticket not found');
    }

    return view('engineer/tickets/edit', [
        'ticket' => $ticket
    ]);
    
}
public function update($id)
{
    $ticketModel = new \App\Models\TicketModel();

    $data = [
        'status'  => $this->request->getPost('status'),
        'remarks' => $this->request->getPost('remarks'),
    ];

    $ticketModel->update($id, $data);

    return redirect()->to('/engineer/tickets');
}



}
