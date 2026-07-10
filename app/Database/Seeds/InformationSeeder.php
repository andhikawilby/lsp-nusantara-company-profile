<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class InformationSeeder extends Seeder
{
    public function run()
    {
        $info = [
            'flow'               => SeedData::informationFlow(),
            'requirements'       => SeedData::informationRequirements(),
            'rights_obligations' => SeedData::informationRightsObligations(),
        ];
        $now = date('Y-m-d H:i:s');

        // 1) Flow steps
        $flowRows = [];
        foreach ($info['flow'] ?? [] as $f) {
            $flowRows[] = [
                'step'        => $f['step'],
                'title'       => $f['title'],
                'description' => $f['description'],
                'icon'        => $f['icon'] ?? null,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }
        if (!empty($flowRows)) {
            $this->db->table('information_flows')->insertBatch($flowRows);
        }

        // 2) Requirements (grouped by category: Dokumen Utama / Dokumen Pendukung)
        $reqRows = [];
        foreach ($info['requirements'] ?? [] as $category => $items) {
            foreach ($items as $idx => $item) {
                $reqRows[] = [
                    'category'   => $category,
                    'item'       => $item,
                    'is_active'  => 1,
                    'sort_order' => $idx,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        if (!empty($reqRows)) {
            $this->db->table('information_requirements')->insertBatch($reqRows);
        }

        // 3) Rights & Obligations
        $roRows = [];
        foreach (['rights', 'obligations'] as $type) {
            foreach ($info['rights_obligations'][$type] ?? [] as $idx => $item) {
                $roRows[] = [
                    'type'       => $type,
                    'item'       => $item,
                    'is_active'  => 1,
                    'sort_order' => $idx,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        if (!empty($roRows)) {
            $this->db->table('information_rights_obligations')->insertBatch($roRows);
        }
    }
}
