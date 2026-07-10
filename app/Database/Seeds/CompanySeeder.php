<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run()
    {
        $data            = SeedData::company();
        $data['legalitas'] = SeedData::legalitas();
        $now             = date('Y-m-d H:i:s');

        // Insert company (single row)
        $this->db->table('companies')->insert([
            'name'            => $data['name'],
            'license_number'  => $data['license_number'],
            'sk_number'       => $data['sk_number'],
            'type'            => $data['type'],
            'address'         => $data['address'],
            'email'           => $data['email'],
            'phone_primary'   => $data['phone']['primary']   ?? null,
            'phone_secondary' => $data['phone']['secondary'] ?? null,
            'sectors'         => json_encode($data['sectors'], JSON_UNESCAPED_UNICODE),
            'tagline'         => $data['tagline'],
            'hero_title'      => $data['hero_title'],
            'hero_subtitle'   => $data['hero_subtitle'],
            'established'     => $data['established'],
            'visi'            => $data['visi'],
            'misi'            => json_encode($data['misi'], JSON_UNESCAPED_UNICODE),
            'images'          => json_encode($data['images'], JSON_UNESCAPED_UNICODE),
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);

        $companyId = $this->db->insertID();

        // Insert legalitas
        $rows = [];
        foreach ($data['legalitas'] as $i => $item) {
            $rows[] = [
                'company_id' => $companyId,
                'title'      => $item['title'],
                'label'      => $item['label'],
                'value'      => $item['value'],
                'issuer'     => $item['issuer'] ?? null,
                'sort_order' => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        if (!empty($rows)) {
            $this->db->table('company_legalitas')->insertBatch($rows);
        }
    }
}
