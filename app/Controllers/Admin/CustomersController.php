<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CustomerModel;

class CustomersController extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    // LIST
    public function index()
    {
        $data['customers'] = $this->customerModel
            ->where('status', 1)
            ->findAll();

        return view('admin/customers/index', $data);
    }

    // SHOW ADD FORM
    public function add()
    {
        return view('admin/customers/add');
    }

    // STORE DATA
    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'phone' => 'required|min_length[10]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->customerModel->insert([
            'name'   => $this->request->getPost('name'),
            'email'  => $this->request->getPost('email'),
            'phone'  => $this->request->getPost('phone'),
            'status' => 1
        ]);

        return redirect()->to('/admin/customers')
            ->with('success', 'Customer added successfully');
    }

    // SHOW EDIT FORM
public function edit($id)
{
    $customer = $this->customerModel->find($id);

    if (!$customer) {
        return redirect()->to('/admin/customers')
            ->with('error', 'Customer not found');
    }

    return view('admin/customers/add', [
        'customer' => $customer
    ]);
}

// UPDATE CUSTOMER
public function update($id)
{
    $rules = [
        'name'  => 'required|min_length[3]',
        'email' => 'required|valid_email',
        'phone' => 'required|min_length[10]'
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $this->customerModel->update($id, [
        'name'  => $this->request->getPost('name'),
        'email' => $this->request->getPost('email'),
        'phone' => $this->request->getPost('phone')
    ]);

    return redirect()->to('/admin/customers')
        ->with('success', 'Customer updated successfully');
}

// SOFT DELETE
public function delete($id)
{
    $this->customerModel->update($id, ['status' => 0]);

    return redirect()->to('/admin/customers')
        ->with('success', 'Customer deleted successfully');
}

}
