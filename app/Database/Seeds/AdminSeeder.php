<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $rows = [
            [
                'name'          => 'Super Admin',
                'email'         => 'admin@lspenergi.id',
                'username'      => 'superadmin',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'          => 'superadmin',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $this->db->table('users')->insertBatch($rows);
    }
}
