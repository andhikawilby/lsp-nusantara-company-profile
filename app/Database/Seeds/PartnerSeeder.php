<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run()
    {
        $items = SeedData::partners();
        $now   = date('Y-m-d H:i:s');

        // Index ranges -> category mapping (sesuai grouping di SeedData::partners())
        // 0-3   : Instansi Pemerintah & Lembaga
        // 4-13  : BUMN Sektor Energi
        // 14-20 : Kementerian / Regulator
        // 21-35 : Perusahaan Swasta / Industri
        // 36-40 : Asosiasi & Profesi
        // 41-46 : Universitas & Lembaga Pendidikan
        // 47-51 : Mitra TUK Internal
        $categoryFor = function (int $i): string {
            return match (true) {
                $i <= 3   => 'pemerintah',
                $i <= 13  => 'bumn',
                $i <= 20  => 'kementerian',
                $i <= 35  => 'swasta',
                $i <= 40  => 'asosiasi',
                $i <= 46  => 'pendidikan',
                default   => 'tuk_internal',
            };
        };

        $rows = [];
        foreach ($items as $i => $p) {
            $rows[] = [
                'name'       => $p['name'],
                'subtitle'   => $p['subtitle'] ?? null,
                'logo'       => $p['logo'] ?? null,
                'category'   => $categoryFor($i),
                'website'    => null,
                'is_active'  => 1,
                'sort_order' => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        if (!empty($rows)) {
            // insertBatch in chunks of 50 to be safe with large arrays
            foreach (array_chunk($rows, 50) as $chunk) {
                $this->db->table('partners')->insertBatch($chunk);
            }
        }
    }
}
