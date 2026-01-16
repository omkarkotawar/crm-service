<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'role_id',
        'name',
        'email',
        'password',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Insert user
    public function createUser($data)
    {
        return $this->insert($data);
    }

    // Get user by email (login)
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)
                    ->where('status', 1)
                    ->first();
    }

    // Get user by ID
    public function getUser($id)
    {
        return $this->find($id);
    }

    // Update user
    public function updateUser($id, $data)
    {
        return $this->update($id, $data);
    }

    // Soft disable user (recommended instead of delete)
    public function disableUser($id)
    {
        return $this->update($id, ['status' => 0]);
    }
}
