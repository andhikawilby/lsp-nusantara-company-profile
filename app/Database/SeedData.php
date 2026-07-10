<?php

namespace App\Database;

/**
 * Static seed data — single source of truth untuk DatabaseSeeder.
 *
 * Sengaja hardcoded di class ini (bukan di-pull dari LspService) supaya:
 *   1. Tidak circular: LspService sudah baca dari DB; kalau seeder pakai LspService,
 *      seeding ke DB kosong = baca DB kosong = seed kosong (broken).
 *   2. Self-contained: setiap seeder cuma butuh class ini, gampang di-trace.
 *   3. Mudah edit: data awal LSP ada di satu file.
 *
 * Pakai: SeedData::companies(), SeedData::schemes(), dll.
 */
class SeedData
{
    public static function company(): array
    {
        return [
            'name'           => 'LSP Energi Nusantara',
            'license_number' => 'BNSP-LSP-2720-ID',
            'sk_number'      => 'KEP.2954/BNSP/XII/2025',
            'type'           => 'LSP Pihak Ketiga (LSP-P3)',
            'address'        => 'Jl. Raya Parpostel Perum Sapta Pesona, Jl. Delima RW No.08 RT 06, Jatiluhur, Kec. Jatiasih, Kota Bekasi, Jawa Barat 17425',
            'email'          => 'energinusantaralsp@gmail.com',
            'phone'          => [
                'primary'   => '0813-1841-773',
                'secondary' => '0819-0828-2837',
            ],
            'sectors'        => ['Energi', 'Audit Energi', 'Ketenagalistrikan'],
            'tagline'        => 'Membangun Kompetensi, Menjamin Kualitas Sektor Energi',
            'hero_title'     => 'Sertifikasi Kompetensi Profesional Sektor Energi',
            'hero_subtitle'  => 'Lembaga Sertifikasi Profesi Pihak Ketiga (LSP-P3) terlisensi BNSP yang berdedikasi untuk menciptakan tenaga kerja kompeten dan berdaya saing di industri energi nasional.',
            'established'    => '2025',
            'visi'           => 'Menjadi lembaga sertifikasi profesi terdepan yang menghasilkan tenaga kerja kompeten, berdaya saing, dan terpercaya di sektor energi nasional.',
            'misi'           => [
                'Menyelenggarakan sertifikasi kompetensi yang valid, reliabel, dan objektif sesuai standar BNSP',
                'Mengembangkan skema sertifikasi yang relevan dengan kebutuhan nyata industri energi nasional',
                'Meningkatkan kualitas dan kapasitas asesor kompetensi melalui pengembangan profesional berkelanjutan',
                'Mendukung terwujudnya ekosistem tenaga kerja sektor energi yang kompeten dan berdaya saing global',
            ],
            'images'         => [
                'hero_bg'    => 'assets/images/hero/hero-bg.jpg',
                'hero_pic'   => 'assets/images/hero/hero-pic.jpg',
                'og'         => 'assets/images/hero/hero-bg.jpg',
                'detail_bg'  => 'assets/images/details/detail-bg.jpg',
                'detail_pic1'=> 'assets/images/details/detail-pic1.jpg',
                'detail_pic2'=> 'assets/images/details/detail-pic2.jpg',
                'detail_pic3'=> 'assets/images/details/detail-pic3.jpg',
            ],
        ];
    }

    public static function legalitas(): array
    {
        return [
            ['title' => 'Sertifikat Lisensi Sertifikasi Profesi', 'label' => 'Nomor', 'value' => 'BNSP-LSP-2720-ID',     'issuer' => 'BNSP'],
            ['title' => 'SK Penetapan Lisensi BNSP',              'label' => 'Nomor', 'value' => 'KEP.2954/BNSP/XII/2025', 'issuer' => 'BNSP'],
            ['title' => 'Nomor Pokok Wajib Pajak',                'label' => 'NPWP',  'value' => '—',                     'issuer' => 'DJP'],
            ['title' => 'Administrasi Hukum Umum',                'label' => 'Nomor AHU', 'value' => '—',                 'issuer' => 'Kemenkumham'],
        ];
    }

    public static function partners(): array
    {
        return [
            // ── Instansi Pemerintah & Lembaga ──
            ['name' => 'BNSP',           'subtitle' => 'Badan Nasional Sertifikasi Profesi', 'logo' => 'bnsp.png'],
            ['name' => 'KEMNAKER',       'subtitle' => 'Kementerian Ketenagakerjaan',        'logo' => 'kemnaker.png'],
            ['name' => 'KOMDIGI',        'subtitle' => 'Kementerian Komunikasi & Digital',   'logo' => 'komdigi.png'],
            ['name' => 'BANK INDONESIA', 'subtitle' => 'Bank Sentral Republik Indonesia',    'logo' => 'bank-indonesia.png'],

            // ── BUMN Sektor Energi ──
            ['name' => 'PT Pertamina (Persero)',         'subtitle' => null, 'logo' => null],
            ['name' => 'PT PLN (Persero)',               'subtitle' => null, 'logo' => null],
            ['name' => 'PT Indonesia Power',             'subtitle' => null, 'logo' => null],
            ['name' => 'PT Pembangkitan Jawa-Bali',      'subtitle' => null, 'logo' => null],
            ['name' => 'PT PGN Tbk',                     'subtitle' => null, 'logo' => null],
            ['name' => 'PT Bukit Asam Tbk',              'subtitle' => null, 'logo' => null],
            ['name' => 'PT Antam Tbk',                   'subtitle' => null, 'logo' => null],
            ['name' => 'PT Geo Dipa Energi',             'subtitle' => null, 'logo' => null],
            ['name' => 'PT Pertamina Geothermal Energy', 'subtitle' => null, 'logo' => null],
            ['name' => 'PT Energi Management Indonesia', 'subtitle' => null, 'logo' => null],

            // ── Kementerian / Regulator ──
            ['name' => 'Kementerian ESDM',                     'subtitle' => null, 'logo' => null],
            ['name' => 'Kementerian Perindustrian',            'subtitle' => null, 'logo' => null],
            ['name' => 'Kementerian PUPR',                     'subtitle' => null, 'logo' => null],
            ['name' => 'Direktorat Jenderal EBTKE',            'subtitle' => null, 'logo' => null],
            ['name' => 'Direktorat Jenderal Ketenagalistrikan','subtitle' => null, 'logo' => null],
            ['name' => 'BPPT',                                 'subtitle' => null, 'logo' => null],
            ['name' => 'BRIN',                                 'subtitle' => null, 'logo' => null],

            // ── Perusahaan Swasta / Industri ──
            ['name' => 'PT Adaro Energy',                'subtitle' => null, 'logo' => null],
            ['name' => 'PT Medco Energi Internasional',  'subtitle' => null, 'logo' => null],
            ['name' => 'PT Chevron Pacific Indonesia',   'subtitle' => null, 'logo' => null],
            ['name' => 'PT Total Energies E&P Indonesie','subtitle' => null, 'logo' => null],
            ['name' => 'PT Schneider Electric Indonesia','subtitle' => null, 'logo' => null],
            ['name' => 'PT Siemens Indonesia',           'subtitle' => null, 'logo' => null],
            ['name' => 'PT ABB Sakti Industri',          'subtitle' => null, 'logo' => null],
            ['name' => 'PT Honeywell Indonesia',         'subtitle' => null, 'logo' => null],
            ['name' => 'PT Trakindo Utama',              'subtitle' => null, 'logo' => null],
            ['name' => 'PT Astra International',         'subtitle' => null, 'logo' => null],
            ['name' => 'PT Krakatau Steel',              'subtitle' => null, 'logo' => null],
            ['name' => 'PT Semen Indonesia',             'subtitle' => null, 'logo' => null],
            ['name' => 'PT Indocement Tunggal Prakarsa', 'subtitle' => null, 'logo' => null],
            ['name' => 'PT Kaltim Prima Coal',           'subtitle' => null, 'logo' => null],
            ['name' => 'PT Berau Coal',                  'subtitle' => null, 'logo' => null],

            // ── Asosiasi & Profesi ──
            ['name' => 'HAEI',    'subtitle' => 'Himpunan Ahli Elektro Indonesia',     'logo' => null],
            ['name' => 'IATKI',   'subtitle' => 'Ikatan Ahli Teknik Ketenagalistrikan','logo' => null],
            ['name' => 'PII',     'subtitle' => 'Persatuan Insinyur Indonesia',        'logo' => null],
            ['name' => 'MASKEEI', 'subtitle' => 'Masyarakat Konservasi Energi',        'logo' => null],
            ['name' => 'APAEI',   'subtitle' => 'Asosiasi Profesi Auditor Energi',     'logo' => null],

            // ── Universitas & Lembaga Pendidikan ──
            ['name' => 'Universitas Indonesia',               'subtitle' => null, 'logo' => null],
            ['name' => 'Institut Teknologi Bandung',          'subtitle' => null, 'logo' => null],
            ['name' => 'Universitas Gadjah Mada',             'subtitle' => null, 'logo' => null],
            ['name' => 'Institut Teknologi Sepuluh Nopember', 'subtitle' => null, 'logo' => null],
            ['name' => 'Politeknik Negeri Jakarta',           'subtitle' => null, 'logo' => null],
            ['name' => 'Universitas Trisakti',                'subtitle' => null, 'logo' => null],

            // ── Mitra TUK Internal ──
            ['name' => 'PT Renewal Link Energy',             'subtitle' => 'TUK Mandiri Bogor',           'logo' => null],
            ['name' => 'PT Global Energi Nusantara Inovasi', 'subtitle' => 'TUK Mandiri Tangerang',       'logo' => null],
            ['name' => 'PT Energi Maju Bersama',             'subtitle' => 'TUK Sewaktu Jakarta Selatan', 'logo' => null],
            ['name' => 'PT Surya Energi Terbarukan',         'subtitle' => 'TUK Mandiri Cikarang',        'logo' => null],
            ['name' => 'Pusat Pelatihan Energi Depok',       'subtitle' => 'TUK Sewaktu Depok',           'logo' => null],
        ];
    }

    public static function schemes(): array
    {
        return [
            [
                'slug' => 'auditor-energi-bangunan-gedung', 'label' => 'A',
                'name' => 'Auditor Energi Bangunan Gedung', 'code' => 'SKEMA.01/LSPEN/XII/2025',
                'type' => 'Okupasi', 'price' => 5000000,
                'schedule' => 'Setiap Bulan', 'method' => 'Offline / Hybrid',
                'description' => 'Skema sertifikasi ini ditujukan bagi para profesional yang bertanggung jawab melakukan audit energi pada sistem bangunan gedung untuk memastikan efisiensi energi yang optimal.',
                'requirements' => [
                    'Ijazah Pendidikan minimal D3 Teknik (Mesin/Elektro/Sipil/Arsitektur) atau sederajat.',
                    'Copy Surat Pengalaman Kerja di Bidang Audit Energi Bangunan Gedung selama minimal 2 tahun, atau;',
                    'Fotocopy Sertifikat Pelatihan Audit Energi Bangunan Gedung dari lembaga pelatihan yang terakreditasi.',
                    'Surat Rekomendasi dari atasan langsung atau perusahaan tempat bekerja.',
                ],
                'units' => [
                    ['code' => 'M.74AEN00.001.2', 'name' => 'Merencanakan audit energi'],
                    ['code' => 'M.74AEN00.002.2', 'name' => 'Melaksanakan rapat pembukaan'],
                    ['code' => 'M.74AEN00.003.2', 'name' => 'Mengumpulkan data pada bangunan gedung'],
                    ['code' => 'M.74AEN00.006.2', 'name' => 'Merencanakan pengukuran parameter energi pada bangunan gedung'],
                    ['code' => 'M.74AEN00.009.2', 'name' => 'Melakukan survei lapangan pada bangunan gedung'],
                    ['code' => 'M.74AEN00.012.2', 'name' => 'Melakukan analisis data survei lapangan pada bangunan gedung'],
                    ['code' => 'M.74AEN00.015.2', 'name' => 'Melaporkan hasil audit energi'],
                ],
            ],
            [
                'slug' => 'auditor-energi-termal-mekanikal', 'label' => 'B',
                'name' => 'Auditor Energi Termal dan Mekanikal', 'code' => 'SKEMA.02/LSPEN/XII/2025',
                'type' => 'Okupasi', 'price' => 5500000,
                'schedule' => 'Setiap Bulan', 'method' => 'Offline / Hybrid',
                'description' => 'Sertifikasi kompetensi untuk tenaga ahli dalam melakukan audit pada sistem energi termal (panas) dan mekanikal di industri maupun bangunan komersial.',
                'requirements' => [
                    'Ijazah Pendidikan minimal D3 Teknik Mesin / Teknik Energi atau sederajat.',
                    'Copy Surat Pengalaman Kerja di Bidang Sistem Termal/Mekanikal Industri selama minimal 2 tahun, atau;',
                    'Fotocopy Sertifikat Pelatihan Audit Energi Termal & Mekanikal dari lembaga pelatihan yang terakreditasi.',
                    'Surat Rekomendasi dari atasan langsung atau perusahaan tempat bekerja.',
                ],
                'units' => [
                    ['code' => 'M.74AEN00.001.2', 'name' => 'Merencanakan audit energi'],
                    ['code' => 'M.74AEN00.002.2', 'name' => 'Melaksanakan rapat pembukaan'],
                    ['code' => 'M.74AEN00.004.2', 'name' => 'Mengumpulkan data termal dan mekanikal'],
                    ['code' => 'M.74AEN00.007.2', 'name' => 'Merencanakan pengukuran energi termal dan mekanikal'],
                    ['code' => 'M.74AEN00.010.2', 'name' => 'Melakukan survei lapangan pada sistem termal dan mekanikal'],
                    ['code' => 'M.74AEN00.013.2', 'name' => 'Melakukan analisis termal dan mekanikal'],
                    ['code' => 'M.74AEN00.015.2', 'name' => 'Melaporkan hasil audit energi'],
                ],
            ],
            [
                'slug' => 'auditor-energi-sistem-kelistrikan', 'label' => 'C',
                'name' => 'Auditor Energi Sistem Kelistrikan', 'code' => 'SKEMA.03/LSPEN/XII/2025',
                'type' => 'Okupasi', 'price' => 5500000,
                'schedule' => 'Setiap Bulan', 'method' => 'Offline / Hybrid',
                'description' => 'Fokus pada kompetensi audit energi khusus sistem kelistrikan, termasuk analisis beban, kualitas daya, dan identifikasi peluang penghematan energi listrik.',
                'requirements' => [
                    'Ijazah Pendidikan minimal D3 Teknik Elektro / Teknik Energi atau sederajat.',
                    'Copy Surat Pengalaman Kerja di Bidang Kelistrikan Industri selama minimal 2 tahun, atau;',
                    'Fotocopy Sertifikat Pelatihan Audit Energi Sistem Kelistrikan dari lembaga pelatihan yang terakreditasi.',
                    'Surat Rekomendasi dari atasan langsung atau perusahaan tempat bekerja.',
                ],
                'units' => [
                    ['code' => 'M.74AEN00.001.2', 'name' => 'Merencanakan audit energi'],
                    ['code' => 'M.74AEN00.002.2', 'name' => 'Melaksanakan rapat pembukaan'],
                    ['code' => 'M.74AEN00.005.2', 'name' => 'Mengumpulkan data sistem kelistrikan'],
                    ['code' => 'M.74AEN00.008.2', 'name' => 'Merencanakan pengukuran sistem kelistrikan'],
                    ['code' => 'M.74AEN00.011.2', 'name' => 'Melakukan survei lapangan pada sistem kelistrikan'],
                    ['code' => 'M.74AEN00.014.2', 'name' => 'Melakukan analisis sistem kelistrikan'],
                    ['code' => 'M.74AEN00.015.2', 'name' => 'Melaporkan hasil audit energi'],
                ],
            ],
            [
                'slug' => 'manajer-energi', 'label' => 'D',
                'name' => 'Manajer Energi', 'code' => 'SKEMA.04/LSPEN/XII/2025',
                'type' => 'Okupasi', 'price' => 7500000,
                'schedule' => 'Setiap Bulan', 'method' => 'Offline / Hybrid',
                'description' => 'Sertifikasi tingkat manajerial untuk mengelola sistem manajemen energi di organisasi sesuai standar ISO 50001 dan regulasi nasional.',
                'requirements' => [
                    'Ijazah Pendidikan minimal S1 Teknik atau bidang relevan dengan manajemen energi.',
                    'Copy Surat Pengalaman Kerja di Bidang Manajemen Energi selama minimal 3 tahun, atau;',
                    'Fotocopy Sertifikat Pelatihan ISO 50001 Sistem Manajemen Energi dari lembaga yang terakreditasi.',
                    'Surat Penunjukan / SK sebagai Manajer Energi atau penanggung jawab energi di perusahaan.',
                    'Surat Rekomendasi dari atasan langsung atau perusahaan tempat bekerja.',
                ],
                'units' => [
                    ['code' => 'M.74KME00.001.03', 'name' => 'Menyusun Konteks Organisasi'],
                    ['code' => 'M.74KME00.002.03', 'name' => 'Mendemonstrasikan Fungsi Kepemimpinan dan Komitmen'],
                    ['code' => 'M.74KME00.003.03', 'name' => 'Menyusun Rencana Energi'],
                    ['code' => 'M.74KME00.004.03', 'name' => 'Mendukung Sistem Manajemen Energi'],
                    ['code' => 'M.74KME00.005.03', 'name' => 'Mendukung Pelaksanaan Operasi Sistem Manajemen Energi'],
                    ['code' => 'M.74KME00.006.03', 'name' => 'Melakukan Evaluasi Kinerja Energi'],
                    ['code' => 'M.74KME00.007.03', 'name' => 'Melakukan Evaluasi Kinerja Sistem Manajemen Energi'],
                    ['code' => 'M.74KME00.008.03', 'name' => 'Melakukan Tindakan Perbaikan Sistem Manajemen Energi'],
                    ['code' => 'M.74KME00.009.03', 'name' => 'Melaksanakan Peningkatan Sistem Manajemen Energi'],
                ],
            ],
            [
                'slug' => 'verifikator-pengukuran-verifikasi-kinerja-energi', 'label' => 'E',
                'name' => 'Verifikator/ Analisis Pengukuran & Verifikasi Kinerja Energi', 'code' => 'SKEMA.05/LSPEN/XII/2025',
                'type' => 'Okupasi', 'price' => 6500000,
                'schedule' => 'Setiap Bulan', 'method' => 'Offline / Hybrid',
                'description' => 'Kompetensi untuk melakukan verifikasi hasil penghematan energi dan pengukuran kinerja energi secara akurat dan transparan.',
                'requirements' => [
                    'Ijazah Pendidikan minimal D3 / S1 Teknik atau bidang relevan.',
                    'Copy Surat Pengalaman Kerja di Bidang Pengukuran & Verifikasi Kinerja Energi selama minimal 2 tahun, atau;',
                    'Fotocopy Sertifikat Pelatihan Pengukuran & Verifikasi (M&V) Kinerja Energi dari lembaga yang terakreditasi.',
                    'Portofolio proyek pengukuran/verifikasi energi yang pernah ditangani.',
                    'Surat Rekomendasi dari atasan langsung atau perusahaan tempat bekerja.',
                ],
                'units' => [
                    ['code' => 'M.74PVN00.001.1', 'name' => 'Membuat Rencana Pendahuluan Pengukuran dan Verifikasi'],
                    ['code' => 'M.74PVN00.002.1', 'name' => 'Menentukan Kinerja Energi dan Variabel relevan'],
                    ['code' => 'M.74PVN00.003.1', 'name' => 'Mengembangkan Baseline Energi'],
                    ['code' => 'M.74PVN00.004.1', 'name' => 'Membuat Dokumentasi Rencana Pengukuran dan Verifikasi'],
                    ['code' => 'M.74PVN00.005.1', 'name' => 'Melakukan Pengumpulan Data Implementasi Pengukuran dan Verifikasi'],
                    ['code' => 'M.74PVN00.006.1', 'name' => 'Melakukan Verifikasi Tindakan Peningkatan Kinerja Energi (EPIA)'],
                    ['code' => 'M.74PVN00.007.1', 'name' => 'Melakukan Kaji Ulang Kinerja Energi yang Ditetapkan Berdasarkan Rencana Pengukuran dan Verifikasi'],
                    ['code' => 'M.74PVN00.015.2', 'name' => 'Membuat Laporan dan Dokumentasi Hasil Pengukuran dan Verifikasi'],
                ],
            ],
        ];
    }

    public static function asesors(): array
    {
        return [
            ['no' => 1, 'name' => 'Agus Ismail',   'registration' => 'MET.000.000948 2025', 'address' => 'Bogor, Jawa Barat'],
            ['no' => 2, 'name' => 'Andy Setyanto', 'registration' => 'MET.000.007544 2021', 'address' => 'Kota Administrasi Jakarta Timur, DKI Jakarta'],
        ];
    }

    public static function asesi(): array
    {
        return [
            ['nama' => 'Budi Santoso',    'no_blanko' => '14491986', 'no_sertifikat' => 'BNSP-LSPEN-000001/2026', 'skema_sertifikat' => 'Auditor Energi Bangunan Gedung',                                       'tanggal_sertifikat' => '2026-01-15', 'tanggal_berakhir' => '2029-01-15'],
            ['nama' => 'Siti Aminah',     'no_blanko' => '14491987', 'no_sertifikat' => 'BNSP-LSPEN-000002/2026', 'skema_sertifikat' => 'Auditor Energi Termal dan Mekanikal',                                  'tanggal_sertifikat' => '2026-01-20', 'tanggal_berakhir' => '2029-01-20'],
            ['nama' => 'Andi Wijaya',     'no_blanko' => '14491988', 'no_sertifikat' => 'BNSP-LSPEN-000003/2026', 'skema_sertifikat' => 'Auditor Energi Sistem Kelistrikan',                                    'tanggal_sertifikat' => '2026-02-05', 'tanggal_berakhir' => '2029-02-05'],
            ['nama' => 'Dewi Lestari',    'no_blanko' => '14491989', 'no_sertifikat' => 'BNSP-LSPEN-000004/2026', 'skema_sertifikat' => 'Manajer Energi',                                                       'tanggal_sertifikat' => '2026-02-12', 'tanggal_berakhir' => '2029-02-12'],
            ['nama' => 'Rahmat Hidayat',  'no_blanko' => '14491990', 'no_sertifikat' => 'BNSP-LSPEN-000005/2026', 'skema_sertifikat' => 'Verifikator/ Analisis Pengukuran & Verifikasi Kinerja Energi',         'tanggal_sertifikat' => '2026-02-25', 'tanggal_berakhir' => '2029-02-25'],
            ['nama' => 'Indah Permata',   'no_blanko' => '14491991', 'no_sertifikat' => 'BNSP-LSPEN-000006/2026', 'skema_sertifikat' => 'Auditor Energi Bangunan Gedung',                                       'tanggal_sertifikat' => '2026-03-10', 'tanggal_berakhir' => '2029-03-10'],
            ['nama' => 'Hendra Setiawan', 'no_blanko' => '14491992', 'no_sertifikat' => 'BNSP-LSPEN-000007/2026', 'skema_sertifikat' => 'Manajer Energi',                                                       'tanggal_sertifikat' => '2026-03-18', 'tanggal_berakhir' => '2029-03-18'],
            ['nama' => 'Maya Sari',       'no_blanko' => '14491993', 'no_sertifikat' => 'BNSP-LSPEN-000008/2026', 'skema_sertifikat' => 'Auditor Energi Sistem Kelistrikan',                                    'tanggal_sertifikat' => '2023-04-02', 'tanggal_berakhir' => '2026-04-02'],
            ['nama' => 'Bayu Pratama',    'no_blanko' => '14491994', 'no_sertifikat' => 'BNSP-LSPEN-000009/2026', 'skema_sertifikat' => 'Auditor Energi Termal dan Mekanikal',                                  'tanggal_sertifikat' => '2026-04-08', 'tanggal_berakhir' => '2029-04-08'],
            ['nama' => 'Lina Marlina',    'no_blanko' => '14491995', 'no_sertifikat' => 'BNSP-LSPEN-000010/2026', 'skema_sertifikat' => 'Verifikator/ Analisis Pengukuran & Verifikasi Kinerja Energi',         'tanggal_sertifikat' => '2026-04-15', 'tanggal_berakhir' => '2029-04-15'],
        ];
    }

    public static function tuks(): array
    {
        return [
            ['code' => 'LSPEN-TUK-01', 'type' => 'Mandiri', 'name' => 'PT Renewal Link Energy',             'address' => 'Jln Raya Ciangsana No 18, Ciangsana, Gunungputri, Bogor',                                              'city' => 'Bogor'],
            ['code' => 'LSPEN-TUK-02', 'type' => 'Mandiri', 'name' => 'PT Global Energi Nusantara Inovasi', 'address' => 'Jl. Vila Dago Raya, Benda Baru, Kec. Pamulang, Kota Tangerang Selatan, Banten 15415',                  'city' => 'Tangerang Selatan'],
            ['code' => 'LSPEN-TUK-03', 'type' => 'Sewaktu','name' => 'TUK Sewaktu LSP Energi Nusantara',   'address' => 'Jl. Raya Parpostel Perum Sapta Pesona, Jl. Delima RW No.08 RT 06, Jatiluhur, Kec. Jatiasih, Kota Bekasi, Jawa Barat 17425', 'city' => 'Bekasi'],
            ['code' => 'LSPEN-TUK-04', 'type' => 'Sewaktu','name' => 'PT Energi Maju Bersama',             'address' => 'Jl. TB Simatupang No. 5, Cilandak, Jakarta Selatan, DKI Jakarta 12430',                                'city' => 'Jakarta Selatan'],
            ['code' => 'LSPEN-TUK-05', 'type' => 'Mandiri', 'name' => 'PT Surya Energi Terbarukan',         'address' => 'Kawasan Industri MM2100, Jl. Selayar Blok A9, Cikarang Barat, Bekasi, Jawa Barat 17520',               'city' => 'Cikarang'],
            ['code' => 'LSPEN-TUK-06', 'type' => 'Sewaktu','name' => 'Pusat Pelatihan Energi Depok',       'address' => 'Jl. Margonda Raya No. 100, Pondok Cina, Beji, Kota Depok, Jawa Barat 16424',                          'city' => 'Depok'],
        ];
    }

    public static function testimonials(): array
    {
        return [
            ['name' => 'Budi Santoso', 'role' => 'Manajer Energi - PT. Indonesia Power', 'content' => 'Proses sertifikasi di LSP Energi Nusantara sangat profesional dan objektif. Asesor sangat kompeten di bidangnya.',          'image' => 'https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg?auto=compress&cs=tinysrgb&w=200'],
            ['name' => 'Siti Aminah',  'role' => 'Auditor Energi - Konsultan Independen', 'content' => 'Sangat membantu dalam meningkatkan kredibilitas saya sebagai auditor energi profesional. Skema yang ditawarkan sangat relevan.', 'image' => 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=200'],
            ['name' => 'Andi Wijaya',  'role' => 'Supervisor Ketenagalistrikan',           'content' => 'Pelayanan ramah dan fasilitas TUK yang sangat memadai. Sangat merekomendasikan untuk rekan-rekan di sektor energi.',         'image' => 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=200'],
        ];
    }

    public static function informationFlow(): array
    {
        return [
            ['step' => 1, 'title' => 'Pendaftaran',           'description' => 'Asesi mengisi formulir pendaftaran (APL-01) dan formulir asesmen mandiri (APL-02) secara daring atau luring.',          'icon' => 'user-plus'],
            ['step' => 2, 'title' => 'Verifikasi Dokumen',    'description' => 'Admin LSP melakukan verifikasi kelengkapan dokumen persyaratan dasar yang telah diunggah oleh asesi.',                  'icon' => 'clipboard-check'],
            ['step' => 3, 'title' => 'Konsultasi Pra-Asesmen','description' => 'Asesor melakukan konsultasi untuk memastikan asesi siap untuk diases dan menentukan metode asesmen.',                   'icon' => 'messages-square'],
            ['step' => 4, 'title' => 'Pelaksanaan Asesmen',   'description' => 'Proses asesmen dilakukan menggunakan berbagai perangkat (ujian tulis, observasi, lisan, atau verifikasi portofolio).', 'icon' => 'graduation-cap'],
            ['step' => 5, 'title' => 'Rekomendasi Asesor',    'description' => 'Asesor memberikan rekomendasi "Kompeten" (K) atau "Belum Kompeten" (BK) berdasarkan bukti yang dikumpulkan.',           'icon' => 'award'],
            ['step' => 6, 'title' => 'Keputusan Sertifikasi', 'description' => 'Komite Teknis LSP melakukan rapat pleno untuk menetapkan keputusan sertifikasi berdasarkan rekomendasi asesor.',       'icon' => 'stamp'],
        ];
    }

    public static function informationRequirements(): array
    {
        return [
            'Dokumen Utama' => [
                'Pas Foto terbaru latar belakang merah',
                'Scan KTP (Identitas diri)',
                'Scan Ijazah pendidikan terakhir',
                'Curriculum Vitae (CV) terbaru',
            ],
            'Dokumen Pendukung' => [
                'Surat Keterangan Pengalaman Kerja',
                'Sertifikat Pelatihan relevan (jika ada)',
                'Laporan Kerja atau Logbook',
                'Job Description (Uraian Jabatan)',
            ],
        ];
    }

    public static function informationRightsObligations(): array
    {
        return [
            'rights' => [
                'Mendapatkan informasi yang jelas mengenai proses sertifikasi.',
                'Mendapatkan perlakuan yang adil dan objektif selama proses asesmen.',
                'Menerima sertifikat kompetensi jika dinyatakan kompeten.',
            ],
            'obligations' => [
                'Memberikan informasi yang jujur dan data yang valid.',
                'Mematuhi tata tertib pelaksanaan asesmen di TUK.',
                'Menggunakan sertifikat sesuai dengan ruang lingkup kompetensinya.',
                'Menjaga kerahasiaan materi uji kompetensi.',
            ],
        ];
    }

    public static function news(): array
    {
        return [
            [
                'slug'     => 'pentingnya-sertifikasi-kompetensi-energi-2026',
                'title'    => 'Pentingnya Sertifikasi Kompetensi di Sektor Energi Menjelang 2026',
                'category' => 'Wawasan',
                'date'     => '24 Apr 2026',
                'date_iso' => '2026-04-24',
                'author'   => 'Tim Redaksi LSPEN',
                'reading'  => '6 menit',
                'excerpt'  => 'Sektor energi terus berkembang pesat. Memiliki sertifikasi kompetensi BNSP menjadi syarat mutlak bagi profesional untuk tetap relevan.',
                'image'    => 'assets/images/news/news-1.jpg',
                'body'     => <<<'HTML'
<p>Industri energi nasional sedang menghadapi transformasi besar menjelang 2026. Transisi ke energi terbarukan, target Net Zero Emission 2060, serta penerapan ISO 50001 di sektor industri membuat permintaan terhadap tenaga ahli bersertifikat melonjak tajam. Di tengah dinamika ini, <strong>sertifikasi kompetensi BNSP</strong> bukan lagi sekadar pelengkap — ia menjadi syarat administratif sekaligus pembeda profesional di pasar tenaga kerja.</p>

<h2>Mengapa Sertifikasi Wajib di Sektor Energi?</h2>
<p>Regulasi pemerintah, terutama Peraturan Menteri ESDM tentang manajemen energi dan UU Ketenagalistrikan, mewajibkan perusahaan berkonsumsi energi tinggi memiliki <em>energy manager</em> dan <em>auditor energi</em> tersertifikasi. Tanpa sertifikat kompetensi yang diakui BNSP, posisi tersebut tidak dapat diisi secara legal.</p>

<p>Lebih dari itu, sertifikasi memberi jaminan objektif bahwa pemegang sertifikat memiliki tiga komponen kompetensi: <strong>pengetahuan, keterampilan, dan sikap kerja</strong> sesuai SKKNI yang berlaku. Dalam tender proyek BUMN dan multinasional, sertifikat BNSP sering menjadi syarat lulus administrasi yang tidak bisa dinegosiasikan.</p>

<h2>Tren Permintaan Asesi 2026</h2>
<p>Berdasarkan pengamatan kami, tiga skema sertifikasi paling diminati adalah:</p>
<ul>
    <li><strong>Auditor Energi Bangunan Gedung</strong> — didorong oleh peraturan efisiensi energi gedung pemerintah dan komersial.</li>
    <li><strong>Manajer Energi</strong> — wajib bagi industri pengguna energi &gt; 6.000 TOE per tahun.</li>
    <li><strong>Verifikator Pengukuran &amp; Verifikasi Kinerja Energi</strong> — kunci dalam ekosistem ESCO dan proyek penghematan energi berbasis kontrak kinerja.</li>
</ul>

<h2>Apa yang Harus Disiapkan Profesional?</h2>
<p>Persiapan terbaik dimulai jauh sebelum hari asesmen. Profesional yang lulus pertama kali umumnya melakukan tiga hal: (1) menyusun portofolio kerja terdokumentasi minimal 2 tahun, (2) mengikuti pelatihan berbasis kompetensi dari lembaga terakreditasi, dan (3) melakukan asesmen mandiri menggunakan APL-02 sebelum mendaftar resmi.</p>

<p>LSP Energi Nusantara membuka pendaftaran setiap bulan untuk seluruh skema. Konsultasikan kesiapan Anda dengan asesor kami sebelum mendaftar — kami siap membantu memetakan portofolio Anda terhadap unit kompetensi yang akan diuji.</p>
HTML,
            ],
            [
                'slug'     => 'lsp-energi-nusantara-buka-tuk-baru-bekasi',
                'title'    => 'LSP Energi Nusantara Resmikan TUK Mandiri Baru di Kawasan Bekasi',
                'category' => 'Berita',
                'date'     => '20 Apr 2026',
                'date_iso' => '2026-04-20',
                'author'   => 'Humas LSPEN',
                'reading'  => '4 menit',
                'excerpt'  => 'Untuk meningkatkan jangkauan layanan, kami secara resmi membuka Tempat Uji Kompetensi (TUK) baru dengan fasilitas lengkap di Bekasi.',
                'image'    => 'assets/images/news/news-2.jpg',
                'body'     => <<<'HTML'
<p>LSP Energi Nusantara secara resmi membuka <strong>Tempat Uji Kompetensi (TUK) Mandiri</strong> baru di kawasan Bekasi pada April 2026. Peresmian ini menjadi langkah strategis untuk memperluas akses asesi di Jabodetabek dan Jawa Barat tanpa perlu menempuh perjalanan jauh.</p>

<h2>Fasilitas TUK Baru</h2>
<p>TUK Bekasi dilengkapi dengan ruang asesmen kapasitas 30 asesi, laboratorium pengukuran energi (power quality analyzer, lux meter, anemometer, thermal camera), serta ruang konsultasi pra-asesmen. Seluruh peralatan dikalibrasi sesuai standar industri dan diverifikasi oleh komite teknis LSP.</p>

<h2>Skema yang Dapat Diuji di TUK Bekasi</h2>
<ul>
    <li>Auditor Energi Bangunan Gedung</li>
    <li>Auditor Energi Termal dan Mekanikal</li>
    <li>Auditor Energi Sistem Kelistrikan</li>
    <li>Manajer Energi</li>
    <li>Verifikator/Analisis Pengukuran &amp; Verifikasi Kinerja Energi</li>
</ul>

<h2>Mendaftar di TUK Bekasi</h2>
<p>Asesi dapat memilih TUK Bekasi sebagai lokasi asesmen saat mengisi formulir APL-01. Jadwal asesmen dilaksanakan setiap bulan, dengan opsi metode <em>offline</em> penuh atau <em>hybrid</em> (verifikasi portofolio daring + observasi lapangan luring).</p>

<p>Pembukaan TUK Bekasi melengkapi jaringan TUK kami yang sebelumnya tersebar di Bogor, Tangerang Selatan, Jakarta Selatan, Cikarang, dan Depok — total 6 lokasi aktif yang melayani sekitar 200+ asesi setiap kuartal.</p>
HTML,
            ],
            [
                'slug'     => 'tips-lulus-asesmen-auditor-energi',
                'title'    => 'Tips Ampuh Lulus Asesmen Sertifikasi Auditor Energi Bangunan Gedung',
                'category' => 'Tips',
                'date'     => '15 Apr 2026',
                'date_iso' => '2026-04-15',
                'author'   => 'Tim Redaksi LSPEN',
                'reading'  => '8 menit',
                'excerpt'  => 'Persiapan portofolio adalah kunci. Pelajari langkah-langkah menyiapkan bukti kerja yang valid untuk meyakinkan asesor.',
                'image'    => 'assets/images/news/news-3.jpg',
                'body'     => <<<'HTML'
<p>Asesmen Auditor Energi Bangunan Gedung menguji 7 unit kompetensi yang menuntut bukti nyata dari pengalaman kerja Anda. Banyak asesi yang gagal bukan karena kurang kompeten — tapi karena <strong>portofolio mereka tidak terdokumentasi dengan baik</strong>. Berikut panduan praktis agar Anda siap di hari H.</p>

<h2>1. Pahami Format Bukti Portofolio</h2>
<p>Asesor memverifikasi 3 jenis bukti: <strong>bukti langsung</strong> (laporan audit yang Anda buat), <strong>bukti tidak langsung</strong> (sertifikat pelatihan, ijazah), dan <strong>bukti tambahan</strong> (rekomendasi atasan, logbook). Pastikan ketiganya lengkap dan konsisten — tanggal di laporan harus sesuai dengan tanggal di SK penugasan.</p>

<h2>2. Susun Logbook Aktivitas Audit</h2>
<p>Logbook adalah peta perjalanan Anda. Untuk minimal 2 proyek audit, dokumentasikan: tanggal, lokasi gedung, scope, metode pengukuran, peralatan yang digunakan, hasil temuan, dan rekomendasi yang diberikan. Lampirkan foto kegiatan lapangan dan grafik analisis konsumsi energi.</p>

<h2>3. Latihan dengan APL-02 (Asesmen Mandiri)</h2>
<p>APL-02 adalah self-assessment yang harus Anda isi sebelum mendaftar. Jangan asal centang "kompeten" — jika Anda tidak punya bukti pendukung, akan ketahuan saat verifikasi. Lebih baik jujur "belum kompeten" untuk unit tertentu dan ikuti pembekalan tambahan.</p>

<h2>4. Siapkan Mental untuk Wawancara Lisan</h2>
<p>Asesor akan menggali bukti dengan pertanyaan terstruktur: "Apa metode yang Anda gunakan untuk mengukur efisiensi pencahayaan?", "Bagaimana Anda menentukan baseline energi gedung tersebut?". Latihan menjelaskan proses kerja Anda secara runut — mulai perencanaan, pengukuran, analisis, hingga rekomendasi.</p>

<h2>5. Hari H: Datang Lebih Awal, Bawa Berkas Asli</h2>
<p>Datang minimal 30 menit sebelum jadwal. Bawa <strong>berkas asli</strong> ijazah, sertifikat pelatihan, dan SK penugasan untuk verifikasi. Pakai pakaian rapi — kesan profesional ikut dinilai dalam komponen sikap kerja.</p>

<h2>Kesimpulan</h2>
<p>Lulus asesmen bukan soal hafalan teori, melainkan kemampuan membuktikan kompetensi melalui pengalaman nyata yang terdokumentasi. Mulailah menyiapkan portofolio sejak sekarang — semakin lama Anda menunda, semakin berat menyusun bukti kerja yang sudah berlalu beberapa tahun.</p>
HTML,
            ],
        ];
    }

    public static function gallery(): array
    {
        return [
            ['title' => 'Pelaksanaan Asesmen Kompetensi', 'desc' => 'Proses asesmen kompetensi untuk skema Auditor Energi Bangunan Gedung di TUK Mandiri.', 'image' => 'assets/images/gallery/gallery-1.jpg'],
            ['title' => 'Fasilitas TUK Mandiri',          'desc' => 'Ruang uji kompetensi yang dilengkapi dengan peralatan standar industri energi.',     'image' => 'assets/images/gallery/gallery-2.jpg'],
            ['title' => 'Rapat Pleno Komite Teknis',      'desc' => 'Proses penetapan keputusan sertifikasi oleh Komite Teknis LSP Energi Nusantara.',    'image' => 'assets/images/gallery/gallery-3.jpg'],
            ['title' => 'Verifikasi Lapangan',            'desc' => 'Kegiatan verifikasi lapangan oleh asesor untuk memastikan validitas bukti kerja asesi.', 'image' => 'assets/images/gallery/gallery-4.jpg'],
            ['title' => 'Penyerahan Sertifikat BNSP',     'desc' => 'Momen penyerahan sertifikat kompetensi BNSP kepada asesi yang telah dinyatakan kompeten.', 'image' => 'assets/images/gallery/gallery-5.jpg'],
            ['title' => 'Pelatihan Asesor Kompetensi',    'desc' => 'Program pengembangan profesional berkelanjutan bagi para asesor LSP Energi Nusantara.', 'image' => 'assets/images/gallery/gallery-6.jpg'],
        ];
    }
}
