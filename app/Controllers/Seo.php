<?php

namespace App\Controllers;

class Seo extends BaseController
{
    public function sitemap()
    {
        $lspService = new \App\Services\LspService();
        $schemes    = $lspService->getSchemes();
        $news       = $lspService->getNews();

        $today = date('Y-m-d');

        $pages = [
            ['loc' => base_url(),            'priority' => '1.0', 'changefreq' => 'weekly',  'lastmod' => $today],
            ['loc' => base_url('profil'),    'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $today],
            ['loc' => base_url('asesor'),    'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $today],
            ['loc' => base_url('informasi'), 'priority' => '0.8', 'changefreq' => 'weekly',  'lastmod' => $today],
            ['loc' => base_url('asesi'),     'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $today],
            ['loc' => base_url('skema'),     'priority' => '0.9', 'changefreq' => 'weekly',  'lastmod' => $today],
            ['loc' => base_url('galeri'),    'priority' => '0.6', 'changefreq' => 'monthly', 'lastmod' => $today],
            ['loc' => base_url('berita'),    'priority' => '0.8', 'changefreq' => 'weekly',  'lastmod' => $today],
        ];

        foreach ($schemes as $scheme) {
            $pages[] = [
                'loc'        => base_url('skema/' . $scheme['slug']),
                'priority'   => '0.9',
                'changefreq' => 'monthly',
                'lastmod'    => $today,
            ];
        }

        foreach ($news as $article) {
            $pages[] = [
                'loc'        => base_url('berita/' . $article['slug']),
                'priority'   => '0.7',
                'changefreq' => 'monthly',
                'lastmod'    => $article['date_iso'] ?? $today,
            ];
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($pages as $page) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($page['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8') . "</loc>\n";
            $xml .= "    <lastmod>{$page['lastmod']}</lastmod>\n";
            $xml .= "    <changefreq>{$page['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$page['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }
}