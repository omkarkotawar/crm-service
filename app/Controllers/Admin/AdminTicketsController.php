<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TicketModel;
use App\Models\PaymentModel;
use App\Models\UserModel;

class AdminTicketsController extends BaseController
{
    /* ============================
       LIST TICKETS (FILTER WORKING)
    ============================ */
public function index()
{
    $ticketModel  = new \App\Models\TicketModel();
    $userModel    = new \App\Models\UserModel();

    $status       = $this->request->getGet('status') ?? 'all';
    $engineer_id  = $this->request->getGet('engineer_id') ?? 'all';

    $builder = $ticketModel
        ->select('
            tickets.*,
            customer.name AS customer_name,
            engineer.name AS engineer_name,
            payments.status AS payment_status
        ')
        ->join('users AS customer', 'customer.id = tickets.customer_id', 'left')
        ->join('users AS engineer', 'engineer.id = tickets.engineer_id', 'left')
        ->join('payments', 'payments.ticket_id = tickets.id', 'left');

    // STATUS FILTER
    if ($status !== 'all') {
        $builder->where('tickets.status', $status);
    }

    // ENGINEER FILTER
    if ($engineer_id !== 'all') {
        $builder->where('tickets.engineer_id', $engineer_id);
    }

    // REAL ENGINEERS LIST
    $engineers = $userModel
        ->where('role', 'engineer')
        ->orderBy('name', 'ASC')
        ->findAll();

    return view('admin/tickets/index', [
        'tickets'     => $builder->get()->getResultArray(),
        'engineers'   => $engineers,
        'status'      => $status,
        'engineer_id' => $engineer_id,
    ]);
}


    /* ============================
       VIEW SINGLE TICKET
    ============================ */
    public function view($id)
    {
        $ticketModel  = new TicketModel();
        $paymentModel = new PaymentModel();
        $userModel    = new UserModel();

        $ticket = $ticketModel
            ->select(
                'tickets.*,
                 customer.name as customer_name,
                 engineer.name as engineer_name'
            )
            ->join('users as customer', 'customer.id = tickets.customer_id', 'left')
            ->join('users as engineer', 'engineer.id = tickets.engineer_id', 'left')
            ->where('tickets.id', $id)
            ->first();

        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found');
        }

        $engineers = $userModel
            ->where('role', 'engineer')
            ->orderBy('name', 'ASC')
            ->findAll();

        $payment = $paymentModel
            ->where('ticket_id', $id)
            ->orderBy('id', 'DESC')
            ->first();

        return view('admin/tickets/view', [
            'ticket'    => $ticket,
            'engineers' => $engineers,
            'payment'   => $payment,
        ]);
    }

    /* ============================
       ASSIGN ENGINEER
    ============================ */
public function assign($id)
{
    if (session()->get('role') !== 'admin') {
        return redirect()->back()->with('error', 'Unauthorized');
    }

    $engineerId = $this->request->getPost('engineer_id');

    if (!$engineerId) {
        return redirect()->back()->with('error', 'Engineer not selected');
    }

    $ticketModel = new \App\Models\TicketModel();

    $ticketModel->update($id, [
        'engineer_id' => $engineerId,
        'status'      => 'in_progress'
    ]);

     return redirect()
        ->to('/admin/tickets')
        ->with('success', 'Engineer assigned successfully.');
}


    /* ============================
       MARK PAYMENT PENDING
    ============================ */
    public function markPaymentPending($id)
    {
        $ticketModel = new TicketModel();

        $ticketModel->update($id, [
            'status' => 'payment_pending',
        ]);

        return redirect()->back()->with('success', 'Payment marked as pending');
    }

    /* ============================
       VERIFY PAYMENT
    ============================ */
    public function verifyPayment($paymentId)
    {
        $paymentModel = new PaymentModel();
        $ticketModel  = new TicketModel();

        $payment = $paymentModel->find($paymentId);

        if (!$payment) {
            return redirect()->back()->with('error', 'Payment not found');
        }

        $paymentModel->update($paymentId, [
            'status' => 'verified',
        ]);

        $ticketModel->update($payment['ticket_id'], [
            'status' => 'closed',
        ]);

        return redirect()->back()->with('success', 'Payment verified & ticket closed');
    }

    /* ============================
       REJECT PAYMENT
    ============================ */
    public function rejectPayment($paymentId)
    {
        $paymentModel = new PaymentModel();
        $ticketModel  = new TicketModel();

        $payment = $paymentModel->find($paymentId);

        if (!$payment) {
            return redirect()->back()->with('error', 'Payment not found');
        }

        $paymentModel->update($paymentId, [
            'status' => 'rejected',
        ]);

        $ticketModel->update($payment['ticket_id'], [
            'status' => 'payment_pending',
        ]);

        return redirect()->back()->with('success', 'Payment rejected');
    }
}
