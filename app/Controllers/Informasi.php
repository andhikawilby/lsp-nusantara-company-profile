<?php

namespace App\Controllers;

use App\Services\LspService;

class Informasi extends BaseController
{
    protected $lspService;

    public function __construct()
    {
        $this->lspService = new LspService();
    }

    public function index()
    {
        $lsp = $this->lspService->getCompanyData();
        $info = $this->lspService->getInformationData();
        $news = $this->lspService->getNews();
        $gallery = $this->lspService->getGallery();

        $data = [
            'lsp'      => $lsp,
            'info'     => $info,
            'news'     => $news,
            'gallery'  => $gallery,
            'navTheme' => 'dark',
            'seo'      => [
                'title'       => "Pusat Informasi & Alur Sertifikasi — {$lsp['name']}",
                'description' => "Informasi lengkap mengenai prosedur pendaftaran, alur sertifikasi kompetensi, persyaratan dokumen, hingga hak dan kewajiban asesi di {$lsp['name']}.",
                'keywords'    => "alur sertifikasi BNSP, persyaratan sertifikasi energi, prosedur pendaftaran LSP, hak kewajiban asesi, banding asesmen",
            ]
        ];

        return view('informasi', $data);
    }
}
