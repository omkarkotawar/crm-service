<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TicketModel;

class ServicesController extends BaseController
{
    protected $ticketModel;

    public function __construct()
    {
        $this->ticketModel = new TicketModel();
    }

    // /admin/services
    public function index()
    {
        $services = $this->ticketModel
            ->select('
                tickets.id,
                tickets.service,
                tickets.description,
                tickets.status,
                users.name AS customer_name
            ')
            ->join('users', 'users.id = tickets.customer_id')
            ->orderBy('tickets.id', 'DESC')
            ->findAll();

        return view('admin/services/index', [
            'services' => $services
        ]);
    }
}
