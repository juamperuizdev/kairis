<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Audit extends Migration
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
            'id_administrator' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'id_client' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'id_project' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'action' => [
                'type' => 'LONGTEXT',
                'null' => true,
                'default' => null
            ],
            'ip' => [
                'type' => 'VARCHAR',
                'constraint' => 15,
                'null' => true,
                'default' => null
            ],
            'user_agent' => [
                'type' => 'VARCHAR',
                'constraint' => 300,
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
        $this->forge->addForeignKey('id_administrator', 'kr_administrator', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('id_client', 'kr_client', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('id_project', 'kr_project', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('kr_audit');
    }

    public function down()
    {
        $this->forge->dropTable('kr_audit');
    }
}
