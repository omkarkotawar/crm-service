<?php

namespace App\Controllers\Engineer;

use App\Controllers\BaseController;
use App\Models\TicketModel;

class AssignedJobsController extends BaseController
{
    protected $ticketModel;

    public function __construct()
    {
        $this->ticketModel = new TicketModel();
    }

    // Job Detail Page
    public function details($id)
    {
        $engineerId = session()->get('user_id');

        $ticket = $this->ticketModel
            ->where('id', $id)
            ->where('engineer_id', $engineerId)
            ->first();

        if (!$ticket) {
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        return view('engineer/job-details', compact('ticket'));
    }

    // Update Job Status + Remarks
    public function update()
    {
        $rules = [
            'ticket_id' => 'required|integer',
            'status'    => 'required|in_list[Open,In Progress,Completed]',
            'remarks'   => 'permit_empty|string'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Invalid input');
        }

        $engineerId = session()->get('user_id');
        $ticketId   = $this->request->getPost('ticket_id');

        $ticket = $this->ticketModel
            ->where('id', $ticketId)
            ->where('engineer_id', $engineerId)
            ->first();

        if (!$ticket) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        $this->ticketModel->update($ticketId, [
            'status' => $this->request->getPost('status'),
            'engineer_remarks' => $this->request->getPost('remarks')
        ]);

        return redirect()->back()->with('success', 'Job updated successfully');
    }
}
