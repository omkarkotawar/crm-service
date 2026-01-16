<?php

namespace App\Controllers;

use App\Models\DeviceModel;

class DeviceController extends BaseController
{
    // List all devices
    public function index()
    {
        $model = new DeviceModel();
        return $this->response->setJSON($model->getDevices());
    }

    // Insert test device
    public function add()
    {
        $model = new DeviceModel();

        $data = [
            'customer_id' => 1, // must exist
            'device_name' => 'Laptop',
            'model_no'    => 'Dell Inspiron',
            'status'      => 1
        ];

        try {
            $model->addDevice($data);
        } catch (\Exception $e) {
            return $e->getMessage();
        }

        return "Device added successfully";
    }

    // Update device
    public function update($id)
    {
        $model = new DeviceModel();

        $model->updateDevice($id, [
            'device_name' => 'Updated Laptop',
            'model_no'    => 'HP Pavilion'
        ]);

        return "Device updated successfully";
    }

    // Soft delete device
    public function delete($id)
    {
        $model = new DeviceModel();
        $model->disableDevice($id);

        return "Device disabled successfully";
    }
}
