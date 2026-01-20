<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EngineerModel;

class EngineersController extends BaseController
{
    protected $engineerModel;

    public function __construct()
    {
        $this->engineerModel = new EngineerModel();
    }

    // LIST
    public function index()
    {
        $data['engineers'] = $this->engineerModel
            ->where('status', 1)
            ->findAll();

        return view('admin/engineers/index', $data);
    }

    // ADD FORM
    public function add()
    {
        return view('admin/engineers/add');
    }

    // STORE
    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'phone' => 'required|min_length[10]',
            'skill' => 'required|min_length[2]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->engineerModel->insert([
            'name'   => $this->request->getPost('name'),
            'email'  => $this->request->getPost('email'),
            'phone'  => $this->request->getPost('phone'),
            'skill'  => $this->request->getPost('skill'),
            'status' => 1
        ]);

        return redirect()->to('/admin/engineers')
            ->with('success', 'Engineer added successfully');
    }

    // EDIT
    public function edit($id)
    {
        $engineer = $this->engineerModel->find($id);

        if (! $engineer) {
            return redirect()->to('/admin/engineers')
                ->with('error', 'Engineer not found');
        }

        return view('admin/engineers/add', [
            'engineer' => $engineer
        ]);
    }

    // UPDATE
    public function update($id)
    {
        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'phone' => 'required|min_length[10]',
            'skill' => 'required|min_length[2]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->engineerModel->update($id, [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'skill' => $this->request->getPost('skill')
        ]);

        return redirect()->to('/admin/engineers')
            ->with('success', 'Engineer updated successfully');
    }

    // SOFT DELETE
    public function delete($id)
    {
        $this->engineerModel->update($id, ['status' => 0]);

        return redirect()->to('/admin/engineers')
            ->with('success', 'Engineer deleted successfully');
    }
}
