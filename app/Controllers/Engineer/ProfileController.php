<?php

namespace App\Controllers\Engineer;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        $data['user'] = $userModel->find(session()->get('user_id'));

        return view('engineer/profile', $data);
    }

    public function update()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'name'  => 'required|min_length[3]',
            'phone' => 'required|numeric'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()
                ->withInput()
                ->with('error', $validation->getErrors());
        }

        $userModel = new UserModel();

        $userModel->update(session()->get('user_id'), [
            'name'  => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully');
    }
}
