<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use App\Models\TicketModel;

class PaymentController extends BaseController
{
    /**
     * SHOW PAYMENT FORM
     */
    public function pay($ticketId)
    {
        $ticketModel = new TicketModel();

        $ticket = $ticketModel->find($ticketId);

        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found');
        }

        // Allow payment ONLY when ticket is closed
        if ($ticket['status'] !== 'closed') {
            return redirect()->back()->with('error', 'Payment not allowed');
        }

        return view('customer/pay', [
            'ticket_id' => $ticketId
        ]);
    }

    /**
     * SUBMIT PAYMENT
     */
    public function submit()
    {
        $paymentModel = new PaymentModel();
        $ticketModel  = new TicketModel();

        $ticketId = $this->request->getPost('ticket_id');

        $proof = $this->request->getFile('proof');
        $fileName = $proof->getRandomName();
        $proof->move('uploads/payments', $fileName);

        $paymentModel->insert([
            'ticket_id'        => $ticketId,
            'amount'           => $this->request->getPost('amount'),
            'payment_method'   => $this->request->getPost('payment_method'),
            'transaction_ref'  => $this->request->getPost('transaction_ref'),
            'proof'            => $fileName,
            'status'           => 'pending',
        ]);

        // Update ticket status
        $ticketModel->update($ticketId, [
            'status' => 'payment_submitted'
        ]);

        return redirect()
            ->to('/customer/my-tickets')
            ->with('success', 'Payment submitted successfully');
    }
}
