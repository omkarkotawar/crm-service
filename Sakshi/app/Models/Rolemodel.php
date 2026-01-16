<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table      = 'roles';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'role_name',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Fetch all active roles
    public function getRoles()
    {
        return $this->where('status', 1)->findAll();
    }

    // Insert role
    public function addRole($data)
    {
        return $this->insert($data);
    }

    // Soft delete role
    public function disableRole($id)
    {
        return $this->update($id, ['status' => 0]);
    }
}
