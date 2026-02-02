<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\TicketModel;

class PaymentController extends BaseController
{
    public function pay($ticketId)
    {
        return view('customer/pay', ['ticket_id' => $ticketId]);
    }

    public function submit()
    {
        $paymentModel = new PaymentModel();
        $ticketModel  = new TicketModel();

        $proof = $this->request->getFile('proof');
        $fileName = $proof->getRandomName();
        $proof->move('uploads/payments', $fileName);

        $paymentModel->insert([
            'ticket_id'        => $this->request->getPost('ticket_id'),
            'amount'           => $this->request->getPost('amount'),
            'payment_method'   => $this->request->getPost('payment_method'),
            'transaction_ref'  => $this->request->getPost('transaction_ref'),
            'proof'            => $fileName,
            'status'           => 'pending'
        ]);

        // update ticket status
        $ticketModel->update(
            $this->request->getPost('ticket_id'),
            ['status' => 'payment_submitted']
        );

        return redirect()->to('/customer/tickets');
    }
}
