<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Provider extends Migration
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
            'name' => [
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
            'website' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'default' => null
            ],
            'two_factor_enabled' => [
                'type' => 'TINYINT',
                'unsigned' => true,
                'null' => false,
                'default' => 0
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
        $this->forge->createTable('kr_provider');
    }

    public function down()
    {
        $this->forge->dropTable('kr_provider');
    }
}
