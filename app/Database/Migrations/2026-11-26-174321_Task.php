<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Task extends Migration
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
            'id_project' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'id_administrator' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['PENDING', 'PROCESS', 'FINISHED'],
                'null' => false,
                'default' => 'PENDING'
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['TASK', 'INCIDENT', 'MAINTENANCE', 'IMPROVEMENT', 'OTHER'],
                'null' => false,
                'default' => 'TASK'
            ],
            'github_issue_id' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'priority' => [
                'type' => 'ENUM',
                'constraint' => ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'],
                'null' => false,
                'default' => 'MEDIUM'
            ],
            'tag' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'default' => null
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
            'notes_md' => [
                'type' => 'TEXT',
                'null' => true,
                'default' => null
            ],
            'minutes' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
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
        $this->forge->addForeignKey('id_project', 'kr_project', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_administrator', 'kr_administrator', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('kr_task');
    }

    public function down()
    {
        $this->forge->dropTable('kr_task');
    }
}
