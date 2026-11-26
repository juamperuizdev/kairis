<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Client extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_administrator' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'status' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'unsigned' => true,
                'default' => 1
            ],
            'vat_number' => [
                'type' => 'VARCHAR',
                'constraint' => 9,
                'null' => true,
                'default' => null
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'default' => null
            ],
            'legal_name' => [
                'type' => 'VARCHAR',
                'constraint' => 300,
                'null' => true,
                'default' => null
            ],
            'address' => [
                'type' => 'VARCHAR',
                'constraint' => 300,
                'null' => true,
                'default' => null
            ],
            'location' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'default' => null
            ],
            'state' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'default' => null
            ],
            'zip' => [
                'type' => 'VARCHAR',
                'constraint' => 5,
                'null' => true,
                'default' => null
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 9,
                'null' => true,
                'default' => null
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'default' => null
            ],
            'website' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'default' => null
            ],
            'notes_md' => [
                'type' => 'LONGTEXT',
                'null' => true,
                'default' => null
            ],
            'image' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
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
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null
            ]

        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_administrator', 'kr_administrator', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('kr_client');
    }

    public function down()
    {
        $this->forge->dropTable('kr_client');
    }
}
