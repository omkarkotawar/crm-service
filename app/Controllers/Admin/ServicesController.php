<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class ServicesController extends BaseController
{
    protected $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
    }

    // LIST SERVICES
    public function index()
    {
        $data['services'] = $this->serviceModel
            ->where('status', 1)
            ->findAll();

        return view('admin/services/index', $data);
    }

    // ADD FORM
    public function add()
    {
        return view('admin/services/add');
    }

    // STORE SERVICE
    public function store()
    {
        $rules = [
            'service_name' => 'required|min_length[3]',
            'description'  => 'required|min_length[5]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->serviceModel->insert([
            'service_name' => $this->request->getPost('service_name'),
            'description'  => $this->request->getPost('description'),
            'status'       => 1
        ]);

        return redirect()->to('/admin/services')
            ->with('success', 'Service added successfully');
    }

    // EDIT FORM
    public function edit($id)
    {
        $service = $this->serviceModel->find($id);

        if (! $service) {
            return redirect()->to('/admin/services')
                ->with('error', 'Service not found');
        }

        return view('admin/services/add', [
            'service' => $service
        ]);
    }

    // UPDATE SERVICE
    public function update($id)
    {
        $rules = [
            'service_name' => 'required|min_length[3]',
            'description'  => 'required|min_length[5]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->serviceModel->update($id, [
            'service_name' => $this->request->getPost('service_name'),
            'description'  => $this->request->getPost('description')
        ]);

        return redirect()->to('/admin/services')
            ->with('success', 'Service updated successfully');
    }

    // SOFT DELETE
    public function delete($id)
    {
        $this->serviceModel->update($id, ['status' => 0]);

        return redirect()->to('/admin/services')
            ->with('success', 'Service deleted successfully');
    }
}
