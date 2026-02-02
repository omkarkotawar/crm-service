<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'ticket_id',
        'amount',
        'payment_method',
        'transaction_ref',
        'proof',
        'status'
    ];
}
