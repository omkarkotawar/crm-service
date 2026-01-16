<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    // Fetch all customers
    public function index()
    {
        $model = new CustomerModel();
        return $this->response->setJSON($model->getCustomers());
    }

    // Insert sample customer
    public function add()
    {
        $model = new CustomerModel();

        $model->addCustomer([
            'name'    => 'Example Customer',
            'phone'   => '9876543210',
            'email'   => 'customer@example.com',
            'address' => 'Pune, Maharashtra',
            'status'  => 1
        ]);

        return "Customer added successfully";
    }

    // Soft delete customer
    public function delete($id)
    {
        $model = new CustomerModel();
        $model->disableCustomer($id);

        return "Customer disabled successfully";
    }
}
