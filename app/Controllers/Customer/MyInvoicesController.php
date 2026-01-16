<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\InvoiceModel;

class MyInvoicesController extends BaseController
{
    public function index()
    {
        $invoiceModel = new InvoiceModel();

        $data['invoices'] = $invoiceModel
            ->where('customer_id', session()->get('user_id'))
            ->findAll();

        return view('customer/my-invoices', $data);
    }

    public function details($id)
    {
        $invoiceModel = new InvoiceModel();

        $invoice = $invoiceModel
            ->where('id', $id)
            ->where('customer_id', session()->get('user_id'))
            ->first();

        if (!$invoice) {
            return redirect()->back()->with('error', 'Invoice not found');
        }

        return view('customer/invoice-details', ['invoice' => $invoice]);
    }
}
