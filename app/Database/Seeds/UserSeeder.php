<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [

            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
            ],

            [
                'username' => 'farmer',
                'password' => password_hash('farmer123', PASSWORD_DEFAULT),
                'role' => 'farmer',
            ],

            [
                'username' => 'roaster',
                'password' => password_hash('roaster123', PASSWORD_DEFAULT),
                'role' => 'roaster',
            ],

            [
                'username' => 'distributor',
                'password' => password_hash('distributor123', PASSWORD_DEFAULT),
                'role' => 'distributor',
            ],

        ];

        $this->db->table('users')->insertBatch($data);
    }
}