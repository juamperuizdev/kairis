<?php

namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class Service extends Migration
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
            'id_project' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'id_provider' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => true,
                'default' => null
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['ACTIVE', 'INACTIVE', 'EXPIRED'],
                'null' => false,
                'default' => 'ACTIVE'
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['DOMAIN', 'SERVER', 'MAINTENANCE'],
                'null' => false,
                'default' => 'SERVICE'
            ],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
                'default' => 0
            ],
            'billing_cycle' => [
                'type' => 'ENUM',
                'constraint' => ['MONTHLY', 'BIMONTHLY', 'ANNUAL', 'ONE_TIME'],
                'null' => false,
                'default' => 'YEARLY',
                'comments' => 'Ciclo de facturación del servicio'
            ],
            'auto_renew_enabled' => [
                'type' => 'TINYINT',
                'unsigned' => true,
                'null' => false,
                'default' => 0,
                'comments' => 'El servicio está marcado para autorenovación en el proveedor'
            ],
            'renew_alert' => [
                'type' => 'TINYINT',
                'unsigned' => true,
                'null' => false,
                'default' => 0,
                'comments' => 'Establece alertas de recordatorio de rnovación'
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
            'notes_md' => [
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
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_client', 'kr_client', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('id_project', 'kr_project', 'id', 'SET NULL', 'SET NULL');
        $this->forge->addForeignKey('id_provider', 'kr_provider', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('kr_service');
        
    }

    public function down()
    {
        $this->forge->dropTable('kr_service');
    }
}
