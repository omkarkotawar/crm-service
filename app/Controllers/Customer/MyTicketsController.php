<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\TicketModel;

class MyTicketsController extends BaseController
{
    protected $ticketModel;

    public function __construct()
    {
        $this->ticketModel = new TicketModel();
    }

    public function index()
    {
        $customerId = session()->get('user_id');

        $tickets = $this->ticketModel
            ->where('customer_id', $customerId)
            ->findAll();

        return view('customer/my-tickets', [
            'tickets' => $tickets
        ]);
    }

    public function details($id)
    {
        $customerId = session()->get('user_id');

        $ticket = $this->ticketModel
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->first();

        if (!$ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('customer/ticket-details', [
            'ticket' => $ticket
        ]);
    }
}
