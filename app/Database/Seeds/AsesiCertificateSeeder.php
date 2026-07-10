<?php

namespace App\Database\Seeds;

use App\Database\SeedData;
use CodeIgniter\Database\Seeder;

class AsesiCertificateSeeder extends Seeder
{
    public function run()
    {
        $list = SeedData::asesi();
        $now  = date('Y-m-d H:i:s');

        // Build name -> id map for schemes (so we can FK properly)
        $schemeMap = [];
        $schemes   = $this->db->table('schemes')->select('id, name')->get()->getResultArray();
        foreach ($schemes as $s) {
            $schemeMap[$s['name']] = (int) $s['id'];
        }

        $rows = [];
        foreach ($list as $a) {
            $rows[] = [
                'nama'               => $a['nama'],
                'no_blanko'          => $a['no_blanko'],
                'no_sertifikat'      => $a['no_sertifikat'],
                'scheme_id'          => $schemeMap[$a['skema_sertifikat']] ?? null,
                'skema_sertifikat'   => $a['skema_sertifikat'],
                'tanggal_sertifikat' => $a['tanggal_sertifikat'],
                'tanggal_berakhir'   => $a['tanggal_berakhir'],
                'created_at'         => $now,
                'updated_at'         => $now,
            ];
        }
        if (!empty($rows)) {
            $this->db->table('asesi_certificates')->insertBatch($rows);
        }
    }
}
