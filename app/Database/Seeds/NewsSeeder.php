<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $news = SeedData::news();
        $now  = date('Y-m-d H:i:s');

        $rows = [];
        foreach ($news as $n) {
            $rows[] = [
                'slug'             => $n['slug'],
                'title'            => $n['title'],
                'category'         => $n['category'],
                'date_iso'         => $n['date_iso'],
                'date_label'       => $n['date'] ?? null,
                'author'           => $n['author'] ?? null,
                'reading'          => $n['reading'] ?? null,
                'excerpt'          => $n['excerpt'],
                'image'            => $n['image'] ?? null,
                'body'             => $n['body'] ?? '',
                'meta_title'       => null,
                'meta_description' => null,
                'is_published'     => 1,
                'view_count'       => 0,
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }
        if (!empty($rows)) {
            $this->db->table('news')->insertBatch($rows);
        }
    }
}
