<?php

namespace App\Controllers;

use App\Services\LspService;

class Galeri extends BaseController
{
    protected $lspService;

    public function __construct()
    {
        $this->lspService = new LspService();
    }

    public function index(): string
    {
        $lsp     = $this->lspService->getCompanyData();
        $gallery = $this->lspService->getGallery();

        $data = [
            'lsp'      => $lsp,
            'gallery'  => $gallery,
            'navTheme' => 'dark',
            'seo'      => [
                'title'       => 'Galeri Kegiatan & Dokumentasi — ' . $lsp['name'],
                'description' => 'Dokumentasi visual kegiatan asesmen, fasilitas TUK, pelatihan asesor, dan momen penyerahan sertifikat kompetensi BNSP di ' . $lsp['name'] . '.',
                'keywords'    => 'galeri LSP Energi Nusantara, dokumentasi asesmen BNSP, foto TUK, kegiatan sertifikasi energi',
                'canonical'   => base_url('galeri'),
            ],
        ];

        return view('galeri_index', $data);
    }
}
