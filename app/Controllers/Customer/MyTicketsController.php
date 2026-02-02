<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use Config\Database;

class MyTicketsController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // GET dashboard + my tickets
    public function index()
    {
        $customerId = session()->get('user_id');

        $tickets = $this->db->table('tickets')
            ->select('tickets.*, users.name AS engineer_name')
            ->join('users', 'users.id = tickets.engineer_id', 'left')
            ->where('tickets.customer_id', $customerId)
            ->orderBy('tickets.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/my-tickets', [
            'tickets' => $tickets
        ]);
    }

    // POST create ticket
    public function create()
    {
        $this->db->table('tickets')->insert([
            'customer_id' => session()->get('user_id'),
            'service'     => $this->request->getPost('service'),
            'description' => $this->request->getPost('description'),
            'status'      => 'open'
        ]);

        return redirect()->to('customer/my-tickets');
    }

    // VIEW ticket progress
   public function view($id)
{
    $customerId = session()->get('user_id');

    $ticket = $this->db->table('tickets')
        ->select('tickets.*, users.name AS engineer_name')
        ->join('users', 'users.id = tickets.engineer_id', 'left')
        ->where('tickets.id', $id)
        ->where('tickets.customer_id', $customerId)
        ->get()
        ->getRowArray();

    if (!$ticket) {
        return redirect()->to('customer/my-tickets');
    }

    // reuse existing my-tickets.php
    return view('customer/my-tickets', [
        'tickets' => [$ticket],   // single ticket as array
        'singleView' => true
    ]);
}
}