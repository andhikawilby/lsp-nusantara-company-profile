<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Master seeder. Run with:
 *   php spark db:seed DatabaseSeeder
 *
 * Order matters: schemes must run before AsesiCertificate (FK dependency).
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $seeders = [
            AdminSeeder::class,              // users (default superadmin)
            CompanySeeder::class,            // companies + legalitas
            SchemeSeeder::class,             // schemes + units + requirements (must come before AsesiCertificate)
            AsesorSeeder::class,
            AsesiCertificateSeeder::class,   // depends on schemes
            TukSeeder::class,
            PartnerSeeder::class,
            TestimonialSeeder::class,
            InformationSeeder::class,        // flows + requirements + rights/obligations
            NewsSeeder::class,
            GallerySeeder::class,
        ];

        foreach ($seeders as $seeder) {
            $this->call($seeder);
        }
    }
}
