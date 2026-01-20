<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TicketModel;
use App\Models\CustomerModel;
use App\Models\ServiceModel;
use App\Models\EngineerModel;

class TicketsController extends BaseController
{
    protected $ticketModel;
    protected $customerModel;
    protected $serviceModel;
    protected $engineerModel;

    public function __construct()
    {
        $this->ticketModel   = new TicketModel();
        $this->customerModel = new CustomerModel();
        $this->engineerModel = new EngineerModel();
        $this->serviceModel  = new ServiceModel();
    }

    private function isValidStatusChange(string $current, string $new): bool
{
    $flow = [
        'Open'        => ['Assigned'],
        'Assigned'    => ['In Progress'],
        'In Progress' => ['Closed'],
        'Closed'      => []
    ];

    return in_array($new, $flow[$current] ?? []);
}

// Helper to get the next allowed status
private function getNextAllowedStatus(string $current): ?string
{
    return match ($current) {
        'Open'        => 'Assigned',
        'Assigned'    => 'In Progress',
        'In Progress' => 'Closed',
        default       => null,
    };
}


    // ✅ TASK 5: ADMIN TICKET OVERVIEW
    public function index()
{
    $status      = $this->request->getGet('status');
    $engineer_id = $this->request->getGet('engineer_id');

    $builder = $this->ticketModel
        ->select('
            tickets.*,
            customers.name AS customer_name,
            services.service_name AS service_name,
            engineers.name AS engineer_name
        ')
        ->join('customers', 'customers.id = tickets.customer_id', 'left')
        ->join('services', 'services.id = tickets.service_id', 'left')
        ->join('engineers', 'engineers.id = tickets.engineer_id', 'left');

    if (!empty($status)) {
        $builder->where('tickets.status', $status);
    }

    if (!empty($engineer_id)) {
        $builder->where('tickets.engineer_id', $engineer_id);
    }

    $data['tickets']   = $builder->findAll();
    $data['engineers'] = $this->engineerModel->findAll();

    return view('admin/tickets/index', $data);
}



    // ✅ READ ONLY VIEW
    public function view($id)
{
    $ticket = $this->ticketModel->find($id);

    if (!$ticket) {
        return redirect()->to('/admin/tickets')
            ->with('error', 'Ticket not found');
    }

    $customer = null;
    $service  = null;
    $engineer = null;

    if (!empty($ticket['customer_id'])) {
        $customer = $this->customerModel->find($ticket['customer_id']);
    }

    if (!empty($ticket['service_id'])) {
        $service = $this->serviceModel->find($ticket['service_id']);
    }

    if (!empty($ticket['engineer_id'])) {
        $engineer = $this->engineerModel->find($ticket['engineer_id']);
    }

    return view('admin/tickets/view', [
        'ticket'    => $ticket,
        'customer'  => $customer,
        'service'   => $service,
        'engineer'  => $engineer,
        'engineers' => $this->engineerModel->where('status', 1)->findAll()
    ]);
}



//Assign Ticket to Engineer with Status Change
    public function assign($id)
{
    $ticket = $this->ticketModel->find($id);

    if (!$ticket) {
        return redirect()->back()->with('error', 'Ticket not found');
    }

    $engineerId = $this->request->getPost('engineer_id');

    if (!$engineerId) {
        return redirect()->back()->with('error', 'Engineer is required');
    }

    // Determine next allowed status
    $nextStatus = $this->getNextAllowedStatus($ticket['status']);

    if ($nextStatus === null) {
        return redirect()->back()->with('error', 'Ticket is already closed');
    }
    
    // Validate input
    $rules = [
        'engineer_id' => 'required|numeric',
        'status'      => 'required'
    ];

    if (! $this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Invalid input');
    }

    $this->ticketModel->update($id, [
        'engineer_id' => $engineerId,
        'status'      => $nextStatus
    ]);

    return redirect()->to('/admin/tickets')
        ->with('success', 'Ticket updated successfully');
}
}
