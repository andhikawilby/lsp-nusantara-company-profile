<?php

namespace App\Controllers;

use App\Services\LspService;

class Skema extends BaseController
{
    protected $lspService;

    public function __construct()
    {
        $this->lspService = new LspService();
    }

    public function index(): string
    {
        $lsp     = $this->lspService->getCompanyData();
        $schemes = $this->lspService->getSchemes();

        $data = [
            'lsp'     => $lsp,
            'schemes' => $schemes,
            'seo'     => [
                'title'       => 'Daftar Skema Sertifikasi Kompetensi Energi — ' . $lsp['name'],
                'description' => 'Jelajahi seluruh skema sertifikasi BNSP yang tersedia di ' . $lsp['name'] . ': auditor energi, manajer energi, dan kompetensi sektor energi nasional.',
                'keywords'    => 'daftar skema sertifikasi energi, BNSP LSP-P3, sertifikasi auditor energi, manajer energi, ' . $lsp['license_number'],
                'canonical'   => base_url('skema'),
            ],
        ];

        return view('skema_index', $data);
    }

    public function detail($slug)
    {
        $scheme = $this->lspService->getSchemeBySlug($slug);

        if (!$scheme) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $lsp = $this->lspService->getCompanyData();
        
        $data = [
            'lsp'    => $lsp,
            'scheme' => $scheme,
            'seo'    => [
                'title'       => "Sertifikasi {$scheme['name']} (BNSP) — {$lsp['name']}",
                'description' => $scheme['description'],
                'keywords'    => "sertifikasi {$scheme['name']}, kompetensi energi, BNSP, {$lsp['name']}, " . implode(', ', array_column($scheme['units'], 'name')),
                'og_type'     => 'article',
            ]
        ];

        return view('skema_detail', $data);
    }
}
