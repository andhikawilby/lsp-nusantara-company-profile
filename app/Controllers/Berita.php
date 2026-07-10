<?php

namespace App\Controllers;

use App\Services\LspService;

class Berita extends BaseController
{
    protected $lspService;

    public function __construct()
    {
        $this->lspService = new LspService();
    }

    public function index(): string
    {
        $lsp  = $this->lspService->getCompanyData();
        $news = $this->lspService->getNews();

        $data = [
            'lsp'      => $lsp,
            'news'     => $news,
            'navTheme' => 'dark',
            'seo'      => [
                'title'       => 'Berita & Wawasan Sertifikasi Energi — ' . $lsp['name'],
                'description' => 'Kumpulan berita, tips, dan wawasan terbaru seputar sertifikasi kompetensi BNSP, audit energi, dan industri energi nasional dari ' . $lsp['name'] . '.',
                'keywords'    => 'berita LSP Energi Nusantara, wawasan sertifikasi BNSP, tips asesmen kompetensi, artikel audit energi',
                'canonical'   => base_url('berita'),
            ],
        ];

        return view('berita_index', $data);
    }

    public function detail($slug)
    {
        $article = $this->lspService->getNewsBySlug($slug);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $lsp = $this->lspService->getCompanyData();

        $related = array_values(array_filter(
            $this->lspService->getNews(),
            fn ($a) => $a['slug'] !== $slug
        ));

        $data = [
            'lsp'      => $lsp,
            'article'  => $article,
            'related'  => $related,
            'navTheme' => 'dark',
            'seo'      => [
                'title'       => "{$article['title']} — {$lsp['name']}",
                'description' => $article['excerpt'],
                'keywords'    => "berita energi, {$article['category']}, sertifikasi BNSP, {$lsp['name']}, " . $article['slug'],
                'canonical'   => base_url('berita/' . $article['slug']),
                'og_type'     => 'article',
                'og_image'    => base_url($article['image']),
            ],
        ];

        return view('berita_detail', $data);
    }
}
