<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table      = 'customers';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'phone',
        'email',
        'address',
        'status',
        'created_at',
        'updated_at'
    ];
    
    protected $useSoftDeletes = false; // IMPORTANT

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Fetch only active customers
    public function getCustomers()
    {
        return $this->where('status', 1)->findAll();
    }

    // Insert customer
    public function addCustomer($data)
    {
        return $this->insert($data);
    }

    // Update customer
    public function updateCustomer($id, $data)
    {
        return $this->update($id, $data);
    }

    // Soft delete customer
    public function disableCustomer($id)
    {
        return $this->update($id, ['status' => 0]);
    }
}
