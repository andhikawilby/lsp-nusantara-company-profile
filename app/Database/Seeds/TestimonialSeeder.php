<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        $testimonials = SeedData::testimonials();
        $now          = date('Y-m-d H:i:s');

        $rows = [];
        foreach ($testimonials as $i => $t) {
            $rows[] = [
                'name'        => $t['name'],
                'role'        => $t['role'],
                'content'     => $t['content'],
                'image'       => $t['image'] ?? null,
                'rating'      => 5,
                'is_featured' => $i === 0 ? 1 : 0,
                'is_active'   => 1,
                'sort_order'  => $i,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }
        if (!empty($rows)) {
            $this->db->table('testimonials')->insertBatch($rows);
        }
    }
}
