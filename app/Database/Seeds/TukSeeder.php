<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class TukSeeder extends Seeder
{
    public function run()
    {
        $tuks = SeedData::tuks();
        $now  = date('Y-m-d H:i:s');

        $rows = [];
        foreach ($tuks as $i => $t) {
            $rows[] = [
                'code'       => $t['code'],
                'type'       => $t['type'],
                'name'       => $t['name'],
                'address'    => $t['address'],
                'city'       => $t['city'] ?? null,
                'is_active'  => 1,
                'sort_order' => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        if (!empty($rows)) {
            $this->db->table('tuks')->insertBatch($rows);
        }
    }
}
