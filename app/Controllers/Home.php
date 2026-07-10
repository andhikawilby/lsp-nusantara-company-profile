<?php

namespace App\Controllers;

use App\Services\LspService;

class Home extends BaseController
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
            'schemes'      => $this->lspService->getSchemes(),
            'tuks'         => $this->lspService->getTuks(),
            'testimonials' => $this->lspService->getTestimonials(),
            'partners'     => $this->lspService->getTrustedPartners(),
            'seo'          => [
                'title'       => 'LSP Energi Nusantara — Sertifikasi Kompetensi Energi Berlisensi BNSP',
                'description' => 'Lembaga Sertifikasi Profesi Pihak Ketiga (LSP-P3) terlisensi BNSP. Melayani sertifikasi auditor energi, manajer energi, dan ketenagalistrikan untuk industri energi nasional.',
                'keywords'    => 'LSP Energi Nusantara, sertifikasi kompetensi energi, BNSP, LSP-P3, auditor energi, manajer energi, ketenagalistrikan, BNSP-LSP-2720-ID, Bekasi',
                'canonical'   => base_url(),
            ],
        ];

        return view('home', $data);
    }
}
