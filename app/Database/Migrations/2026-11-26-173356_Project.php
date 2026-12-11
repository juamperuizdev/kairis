<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Project extends Migration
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
            'id_client' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['PENDING', 'PROCESS', 'FINISHED', 'PAID'],
                'null' => false,
                'default' => 'PENDING'
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'default' => null
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
                'default' => null
            ],
            'start_date' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null
            ],
            'end_date' => [
                'type' => 'DATE',
                'null' => true,
                'default' => null
            ],
            'percentage' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
                'default' => 0
            ],
            'budget' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
                'default' => 0
            ],
            'hourly_rate' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
                'default' => 0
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
        $this->forge->addForeignKey('id_client', 'kr_client', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kr_project');
    }

    public function down()
    {
        $this->forge->dropTable('kr_project');
    }
}
