<?php

namespace App\Controllers;

use App\Models\EngineerModel;

class EngineerController extends BaseController
{
    // List all engineers
    public function index()
    {
        $model = new EngineerModel();
        return $this->response->setJSON($model->getEngineers());
    }

    // Insert engineer (safe test)
    public function add()
    {
        $model = new EngineerModel();

        $data = [
            'user_id'        => 1, // must exist in users table
            'phone'          => '9876543210',
            'specialization' => 'Hardware Specialist',
            'status'         => 1
        ];

        try {
            $model->addEngineer($data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }

        return "Engineer added successfully";
    }

    // Update engineer
    public function update($id)
    {
        $model = new EngineerModel();

        $model->updateEngineer($id, [
            'phone'          => '9998887777',
            'specialization' => 'Software + Hardware'
        ]);

        return "Engineer updated successfully";
    }

    // Soft delete engineer
    public function delete($id)
    {
        $model = new EngineerModel();
        $model->disableEngineer($id);

        return "Engineer disabled successfully";
    }
}
