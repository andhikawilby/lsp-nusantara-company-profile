<?php

namespace App\Controllers;

use App\Services\LspService;

class Asesi extends BaseController
{
    protected $lspService;

    public function __construct()
    {
        $this->lspService = new LspService();
    }

    /**
     * Halaman utama Asesi / Form pencarian sertifikat.
     */
    public function index()
    {
        $data = [
            'lsp' => $this->lspService->getCompanyData(),
            'seo' => [
                'title'       => 'Cek Sertifikat Asesi — LSP Energi Nusantara',
                'description' => 'Verifikasi keaslian sertifikat kompetensi LSP Energi Nusantara melalui Nomor Blanko atau Nomor Sertifikat.',
                'keywords'    => 'cek sertifikat, verifikasi sertifikat, sertifikat BNSP, asesi LSP Energi Nusantara, validasi sertifikat kompetensi',
                'canonical'   => base_url('asesi'),
            ],
        ];

        return view('asesi/index', $data);
    }

    /**
     * Cari asesi berdasarkan no_blanko / no_sertifikat.
     */
    public function cari()
    {
        // Terima dari POST (form) atau GET (deep link / QR scan)
        $keyword = trim((string) ($this->request->getPost('q') ?? $this->request->getGet('q') ?? ''));
        $asesi   = null;
        $error   = null;

        if ($keyword !== '') {
            $asesi = $this->lspService->searchSertifikat($keyword);

            if (!$asesi) {
                $error = 'Data sertifikat tidak ditemukan. Pastikan Nomor Blanko atau Nomor Sertifikat sudah benar.';
            } else {
                $today    = strtotime(date('Y-m-d'));
                $berakhir = strtotime($asesi['tanggal_berakhir']);

                if ($berakhir >= $today) {
                    $asesi['status_sertifikat'] = 'Aktif';
                    $asesi['status_color']      = 'success';
                } else {
                    $asesi['status_sertifikat'] = 'Kedaluwarsa';
                    $asesi['status_color']      = 'danger';
                }
            }
        } else {
            return redirect()->to(base_url('asesi'));
        }

        $data = [
            'lsp'     => $this->lspService->getCompanyData(),
            'keyword' => $keyword,
            'asesi'   => $asesi,
            'error'   => $error,
            'seo'     => [
                'title'       => 'Hasil Pencarian Sertifikat — LSP Energi Nusantara',
                'description' => 'Hasil verifikasi sertifikat kompetensi untuk pencarian "' . esc($keyword) . '" pada basis data LSP Energi Nusantara.',
                'keywords'    => 'hasil verifikasi sertifikat, validitas sertifikat BNSP, ' . esc($keyword),
                'canonical'   => base_url('asesi/cari'),
            ],
        ];

        return view('asesi/cari', $data);
    }
}
