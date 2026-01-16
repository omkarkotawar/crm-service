<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;

class ActivityLog extends BaseController
{
    // Fetch all activity logs
    public function index()
    {
        $model = new ActivityLogModel();
        return $this->response->setJSON($model->getLogs());
    }

    // Insert test log
    public function add()
    {
        $model = new ActivityLogModel();

        $data = [
            'user_id'  => 1, // MUST exist in users table
            'activity' => 'Created new service ticket'
        ];

        $model->addLog($data);

        return "Activity log added successfully";
    }
}
