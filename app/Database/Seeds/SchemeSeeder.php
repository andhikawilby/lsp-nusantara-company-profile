<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class SchemeSeeder extends Seeder
{
    public function run()
    {
        $schemes = SeedData::schemes();
        $now     = date('Y-m-d H:i:s');
        $featuredLimit = 6;

        foreach ($schemes as $i => $s) {
            $this->db->table('schemes')->insert([
                'slug'        => $s['slug'],
                'label'       => $s['label']  ?? null,
                'name'        => $s['name'],
                'code'        => $s['code'],
                'type'        => $s['type']   ?? null,
                'price'       => $s['price']  ?? 0,
                'schedule'    => $s['schedule'] ?? null,
                'method'      => $s['method'] ?? null,
                'description' => $s['description'] ?? null,
                'is_featured' => $i < $featuredLimit ? 1 : 0,
                'is_active'   => 1,
                'sort_order'  => $i,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            $schemeId = $this->db->insertID();

            // Insert units
            if (!empty($s['units'])) {
                $unitRows = [];
                foreach ($s['units'] as $idx => $unit) {
                    $unitRows[] = [
                        'scheme_id'  => $schemeId,
                        'code'       => $unit['code'],
                        'name'       => $unit['name'],
                        'sort_order' => $idx,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                $this->db->table('scheme_units')->insertBatch($unitRows);
            }

            // Insert requirements
            if (!empty($s['requirements'])) {
                $reqRows = [];
                foreach ($s['requirements'] as $idx => $req) {
                    $reqRows[] = [
                        'scheme_id'   => $schemeId,
                        'requirement' => $req,
                        'sort_order'  => $idx,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ];
                }
                $this->db->table('scheme_requirements')->insertBatch($reqRows);
            }
        }
    }
}
