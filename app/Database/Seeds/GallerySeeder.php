<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run()
    {
        $gallery = SeedData::gallery();
        $now     = date('Y-m-d H:i:s');

        $rows = [];
        foreach ($gallery as $i => $g) {
            $rows[] = [
                'title'       => $g['title'],
                'description' => $g['desc'] ?? null,
                'image'       => $g['image'],
                'category'    => null,
                'is_active'   => 1,
                'sort_order'  => $i,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }
        if (!empty($rows)) {
            $this->db->table('gallery')->insertBatch($rows);
        }
    }
}
