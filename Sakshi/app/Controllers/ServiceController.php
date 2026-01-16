<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class ServiceController extends BaseController
{
    // Fetch all services
    public function index()
    {
        $model = new ServiceModel();
        return $this->response->setJSON($model->getServices());
    }

    // Insert service (SAFE)
    public function add()
    {
        $model = new ServiceModel();

        $data = [
            'ticket_id'      => 1,   // MUST exist
            'engineer_id'    => 1,   // MUST exist
            'service_date'   => date('Y-m-d'),
            'status' => 'Pending',
            'remarks'        => 'General repair completed'
        ];

        $model->addService($data);

        return "Service added successfully";
    }

    // Update service
    public function update($id)
    {
        $model = new ServiceModel();

        $model->updateService($id, [
            'service_status' => 'In Progress',
            'remarks'        => 'Service ongoing'
        ]);

        return "Service updated successfully";
    }

    public function delete($id)
{
    $model = new ServiceModel();

    if ($model->find($id) === null) {
        return "Service not found";
    }

    if ($model->delete($id)) {
        return "Service deleted successfully";
    }

    return "Delete failed";
}

}
