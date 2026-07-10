<?php

namespace App\Controllers\Admin;

use App\Models\AsesiCertificateModel;
use App\Models\AsesorModel;
use App\Models\GalleryModel;
use App\Models\NewsModel;
use App\Models\PartnerModel;
use App\Models\SchemeModel;
use App\Models\TestimonialModel;
use App\Models\TukModel;

class Dashboard extends BaseAdmin
{
    public function index(): string
    {
        $news    = new NewsModel();
        $asesi   = new AsesiCertificateModel();
        $tuks    = new TukModel();
        $asesors = new AsesorModel();
        $schemes = new SchemeModel();
        $partners= new PartnerModel();
        $testi   = new TestimonialModel();
        $gallery = new GalleryModel();

        $today = date('Y-m-d');

        // Distribusi asesi per skema
        $allSchemes = $schemes->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        $distribution = [];
        $maxCount = 0;
        foreach ($allSchemes as $s) {
            $count = $asesi->where('scheme_id', $s['id'])->countAllResults();
            if ($count > $maxCount) {
                $maxCount = $count;
            }
            $distribution[] = [
                'name'  => $s['name'],
                'label' => $s['label'],
                'count' => $count,
            ];
        }
        // Compute percentages relative to max
        foreach ($distribution as &$d) {
            $d['percentage'] = $maxCount > 0 ? round(($d['count'] / $maxCount) * 100) : 0;
        }
        unset($d);

        // News terakhir 30 hari (untuk indikator aktivitas)
        $recentNewsCount = $news->where('created_at >=', date('Y-m-d', strtotime('-30 days')))->countAllResults();

        $data = [
            'pageTitle'    => 'Dashboard',
            'currentRoute' => '',
            'stats'        => [
                'news_total'        => $news->countAllResults(),
                'news_published'    => $news->where('is_published', 1)->countAllResults(),
                'news_recent'       => $recentNewsCount,
                'asesi_total'       => $asesi->countAllResults(),
                'asesi_active'      => $asesi->where('tanggal_berakhir >=', $today)->countAllResults(),
                'asesi_expired'     => $asesi->where('tanggal_berakhir <', $today)->countAllResults(),
                'tuks_total'        => $tuks->countAllResults(),
                'tuks_active'       => $tuks->where('is_active', 1)->countAllResults(),
                'asesors_total'     => $asesors->countAllResults(),
                'asesors_active'    => $asesors->where('is_active', 1)->countAllResults(),
                'schemes_total'     => $schemes->countAllResults(),
                'schemes_active'    => $schemes->where('is_active', 1)->countAllResults(),
                'partners_total'    => $partners->countAllResults(),
                'testi_total'       => $testi->countAllResults(),
                'gallery_total'     => $gallery->countAllResults(),
            ],
            'distribution' => $distribution,
            'latestNews'   => $news->orderBy('date_iso', 'DESC')->findAll(5),
            'latestAsesi'  => $asesi->orderBy('tanggal_sertifikat', 'DESC')->findAll(5),
            'expiringSoon' => $asesi
                ->where('tanggal_berakhir >=', $today)
                ->where('tanggal_berakhir <=', date('Y-m-d', strtotime('+90 days')))
                ->orderBy('tanggal_berakhir', 'ASC')
                ->findAll(5),
        ];

        return $this->adminView('admin/dashboard', $data);
    }
}
