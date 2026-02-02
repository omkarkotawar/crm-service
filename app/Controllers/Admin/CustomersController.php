<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class CustomersController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        // role = customer
        $customers = $userModel->where('role', 'customer')->findAll();

        return view('admin/customers/index', [
            'customers' => $customers,
            'count'     => count($customers)
        ]);
    }
    public function view($id)
{
    $db = \Config\Database::connect();

    // 1️⃣ Fetch customer correctly
    $customer = $db->table('customers')
        ->select('customers.id, customers.name, customers.email')
        ->where('customers.id', $id)
        ->get()
        ->getRowArray();

    // SAFETY CHECK
    if (!$customer) {
        return redirect()->to('/admin/customers');
    }

    // 2️⃣ Fetch tickets using SAME customer_id
    $tickets = $db->table('tickets')
        ->select('
            tickets.id,
            tickets.service,
            tickets.status,
            users.name AS engineer_name
        ')
        ->join('users', 'users.id = tickets.engineer_id', 'left')
        ->where('tickets.customer_id', $id)
        ->orderBy('tickets.id', 'DESC')
        ->get()
        ->getResultArray();

    return view('admin/customers/view', [
        'customer' => $customer,
        'tickets'  => $tickets
    ]);
}

}
