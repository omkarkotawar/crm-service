<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    // Fetch all users
    public function index()
    {
        $model = new UserModel();
        return $this->response->setJSON($model->findAll());
    }

    // Insert a sample user
    public function add()
    {
        $model = new UserModel();

        $data = [
            'role_id'  => 1,
            'name'     => 'Test User',
            'email'    => 'testuser@example.com',
            'password' => password_hash('Str0ng@Pass#2026', PASSWORD_DEFAULT),
            'status'   => 1
        ];

        $model->createUser($data);

        return "User added successfully with hashed password";
    }

    // Get a single user
    public function show($id)
    {
        $model = new UserModel();
        return $this->response->setJSON($model->getUser($id));
    }

    // Update user
    public function update($id)
    {
        $model = new UserModel();

        $model->updateUser($id, [
            'name' => 'Updated Name'
        ]);

        return "User updated successfully";
    }

    // Soft delete (disable user)
    public function delete($id)
    {
        $model = new UserModel();
        $model->disableUser($id);

        return "User disabled successfully";
    }
}
