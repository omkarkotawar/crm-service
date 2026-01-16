<?php

namespace App\Controllers;

use App\Models\TicketModel;

class TicketController extends BaseController
{
    // Fetch all tickets
    public function index()
    {
        $model = new TicketModel();
        return $this->response->setJSON($model->getTickets());
    }

    // Insert sample ticket (SAFE)
    public function add()
    {
        $model = new TicketModel();

        $data = [
            'customer_id' => 1,   // must exist
            'device_id'   => 1,   // must exist
            'engineer_id' => 1,   // optional but recommended
            'issue'       => 'Internet not working',
            'status'      => 'Open'
        ];

        $model->addTicket($data);

        return "Ticket added successfully";
    }

    // Update ticket
    public function update($id)
    {
        $model = new TicketModel();

        $model->updateTicket($id, [
            'issue'  => 'Router replaced',
            'status' => 'In Progress'
        ]);

        return "Ticket updated successfully";
    }

    // Soft delete (close ticket)
    public function delete($id)
    {
        $model = new TicketModel();
        $model->closeTicket($id);

        return "Ticket closed successfully";
    }
}
