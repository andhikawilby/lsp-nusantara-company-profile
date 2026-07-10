<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class AsesorSeeder extends Seeder
{
    public function run()
    {
        $asesors = SeedData::asesors();
        $now     = date('Y-m-d H:i:s');

        $rows = [];
        foreach ($asesors as $a) {
            $rows[] = [
                'name'         => $a['name'],
                'registration' => $a['registration'],
                'address'      => $a['address'] ?? null,
                'is_active'    => 1,
                'sort_order'   => $a['no'] ?? 0,
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }
        if (!empty($rows)) {
            $this->db->table('asesors')->insertBatch($rows);
        }
    }
}
