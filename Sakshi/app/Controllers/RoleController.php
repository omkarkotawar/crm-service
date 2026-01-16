<?php

namespace App\Controllers;

use App\Models\RoleModel;

class RoleController extends BaseController
{
    // Fetch all roles
    public function index()
    {
        $model = new RoleModel();
        return $this->response->setJSON($model->getRoles());
    }

    // Insert a sample role
    public function add()
    {
        $model = new RoleModel();

        $model->addRole([
            'role_name' => 'Admin',
            'status'    => 1
        ]);

        return "Role added successfully";
    }

    // Soft delete role
    public function delete($id)
    {
        $model = new RoleModel();
        $model->disableRole($id);

        return "Role disabled successfully";
    }
}
