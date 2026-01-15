<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id' => [
            'type'           => 'INT',
            'constraint'     => 11,
            'unsigned'       => true,
            'auto_increment' => true,
        ],
        'name' => [
            'type'       => 'VARCHAR',
            'constraint' => 120,
        ],
        'email' => [
            'type'       => 'VARCHAR',
            'constraint' => 190,
            'unique'     => true,
        ],
        'password_hash' => [
            'type'       => 'VARCHAR',
            'constraint' => 255,
        ],
        'role' => [
            'type'       => 'VARCHAR',
            'constraint' => 50, // admin/engineer/customer etc.
            'default'    => 'customer',
        ],
        'is_active' => [
            'type'    => 'TINYINT',
            'constraint' => 1,
            'default' => 1,
        ],
        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
        'updated_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);

    $this->forge->addKey('id', true);
    $this->forge->createTable('users');
}

    public function down()
    {
        //
    }
}
