<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table = 'tickets';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'customer_id',
        'engineer_id',
        'subject',
        'description',
        'status',
        'priority',
        'remarks',
        'created_at',
        'updated_at'
    ];
}
