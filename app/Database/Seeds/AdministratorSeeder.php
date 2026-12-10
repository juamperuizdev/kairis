<?php

namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class AdministratorSeeder extends Seeder {
    
    public function run()
    {
        $this->db->table('kr_administrator')->insertBatch([
            [
                'name' => 'Administrador',
                'surname' => 'Demo',
                'email' => 'demo@kairis.io',
                'phone' => '123456789',
                'role' => 'ADMIN',
                'password' => password_hash('demo', PASSWORD_DEFAULT)
            ]
        ]);
    }
}
