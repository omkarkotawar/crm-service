<?php

namespace App\Models;

use CodeIgniter\Model;

class EngineerModel extends Model
{
    protected $table = 'engineers';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'skill',
        'status'
    ];

    protected $useTimestamps = true;
}
