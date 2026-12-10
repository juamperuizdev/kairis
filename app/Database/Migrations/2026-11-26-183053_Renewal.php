<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Renewal extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'id_service' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => false
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['PENDING', 'COMPLETED', 'CANCELLED'],
                'null' => false,
                'default' => 'PENDING'
            ],
            'renewal_date' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null
            ],
            'renewal_amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
                'default' => 0
            ],
            'renewal_notes' => [
                'type' => 'TEXT',
                'null' => true,
                'default' => null
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('renewal_date');
        $this->forge->addForeignKey('id_service', 'kr_service', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kr_renewal');
    }

    public function down()
    {
        $this->forge->dropTable('kr_renewal');
    }
}
