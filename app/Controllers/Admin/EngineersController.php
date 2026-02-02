<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use Config\Database;

class EngineersController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function index()
    {
        $userModel = new UserModel();

        $engineers = $userModel->where('role', 'engineer')->findAll();

        // Fetch all tickets with customer and engineer names
        $tickets = $this->db->table('tickets')
            ->select('
                tickets.id,
                tickets.service,
                tickets.status,
                customers.name AS customer_name,
                users.name AS engineer_name
            ')
            ->join('users customers', 'customers.id = tickets.customer_id', 'left')
            ->join('users', 'users.id = tickets.engineer_id', 'left')
            ->orderBy('tickets.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/engineers/index', [
            'engineers' => $engineers,
            'tickets' => $tickets
        ]);
    }
}
