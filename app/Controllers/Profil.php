<?php

namespace App\Controllers;

use App\Services\LspService;

class Profil extends BaseController
{
    protected $lspService;

    public function __construct()
    {
        $this->lspService = new LspService();
    }

    public function index(): string
    {
        $data = [
            'lsp'          => $this->lspService->getCompanyData(),
            'asesor_count' => count($this->lspService->getAsesors()),
            'scheme_count' => count($this->lspService->getSchemes()),
            'tuk_count'    => count($this->lspService->getTuks()),
            'seo'          => [
                'title'       => 'Profil Lembaga — LSP Energi Nusantara',
                'description' => 'Profil resmi LSP Energi Nusantara: visi, misi, data kelembagaan, dan kontak lembaga sertifikasi profesi berlisensi BNSP di bidang energi nasional.',
                'keywords'    => 'profil LSP Energi Nusantara, visi misi LSP energi, lembaga sertifikasi BNSP, BNSP-LSP-2720-ID, sertifikasi profesional energi, Bekasi',
                'canonical'   => base_url('profil'),
            ],
        ];

        return view('profil', $data);
    }
}