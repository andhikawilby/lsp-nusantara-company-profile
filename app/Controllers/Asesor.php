<?php

namespace App\Controllers;

use App\Services\LspService;

class Asesor extends BaseController
{
    protected $lspService;

    public function __construct()
    {
        $this->lspService = new LspService();
    }

    public function index(): string
    {
        $data = [
            'lsp'     => $this->lspService->getCompanyData(),
            'asesors' => $this->lspService->getAsesors(),
            'seo'     => [
                'title'       => 'Asesor Kompetensi — LSP Energi Nusantara',
                'description' => 'Daftar asesor kompetensi LSP Energi Nusantara yang tersertifikasi BNSP dan berpengalaman di bidang audit energi, manajemen energi, dan ketenagalistrikan.',
                'keywords'    => 'asesor kompetensi energi, asesor BNSP, asesor LSP Energi Nusantara, auditor energi bersertifikat, sertifikasi asesor energi',
                'canonical'   => base_url('asesor'),
            ],
        ];

        return view('asesor', $data);
    }
}