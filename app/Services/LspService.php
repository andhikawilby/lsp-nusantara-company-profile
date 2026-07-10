<?php

namespace App\Services;

use App\Models\AsesiCertificateModel;
use App\Models\AsesorModel;
use App\Models\CompanyLegalitasModel;
use App\Models\CompanyModel;
use App\Models\GalleryModel;
use App\Models\InformationFlowModel;
use App\Models\InformationRequirementModel;
use App\Models\InformationRightsObligationModel;
use App\Models\NewsModel;
use App\Models\PartnerModel;
use App\Models\SchemeModel;
use App\Models\SchemeRequirementModel;
use App\Models\SchemeUnitModel;
use App\Models\TestimonialModel;
use App\Models\TukModel;

/**
 * Aggregator service: read-only facade over the LSP data Models.
 *
 * Output shape is preserved for backward compatibility with existing views.
 * All write operations live in the admin controllers / Models.
 */
class LspService
{
    /** @var array<string, mixed> Per-request cache to avoid duplicate queries within one request. */
    protected array $cache = [];

    // ────────────────────────────────────────────────────────────────────
    // Company
    // ────────────────────────────────────────────────────────────────────

    public function getCompanyData(): array
    {
        if (isset($this->cache['company'])) {
            return $this->cache['company'];
        }

        $row = (new CompanyModel())->getSingleton();
        if (! $row) {
            return $this->cache['company'] = $this->emptyCompany();
        }

        $legalitas = (new CompanyLegalitasModel())->forCompany((int) $row['id']);

        return $this->cache['company'] = [
            'name'           => $row['name'],
            'license_number' => $row['license_number'] ?? '',
            'sk_number'      => $row['sk_number'] ?? '',
            'type'           => $row['type'] ?? '',
            'address'        => $row['address'] ?? '',
            'email'          => $row['email'] ?? '',
            'phone'          => [
                'primary'   => $row['phone_primary']   ?? '',
                'secondary' => $row['phone_secondary'] ?? '',
            ],
            'sectors'        => json_decode($row['sectors'] ?? '[]', true) ?: [],
            'tagline'        => $row['tagline']       ?? '',
            'hero_title'     => $row['hero_title']    ?? '',
            'hero_subtitle'  => $row['hero_subtitle'] ?? '',
            'established'    => $row['established']   ?? '',
            'visi'           => $row['visi']          ?? '',
            'misi'           => json_decode($row['misi']   ?? '[]', true) ?: [],
            'images'         => json_decode($row['images'] ?? '{}', true) ?: [],
            'legalitas'      => array_map(static fn ($l) => [
                'title'  => $l['title'],
                'label'  => $l['label'],
                'value'  => $l['value'],
                'issuer' => $l['issuer'],
            ], $legalitas),
        ];
    }

    /**
     * Safe defaults so the public site still renders before/without seeded data.
     */
    protected function emptyCompany(): array
    {
        return [
            'name'           => 'LSP Energi Nusantara',
            'license_number' => '',
            'sk_number'      => '',
            'type'           => 'LSP Pihak Ketiga (LSP-P3)',
            'address'        => '',
            'email'          => '',
            'phone'          => ['primary' => '', 'secondary' => ''],
            'sectors'        => ['Energi'],
            'tagline'        => '',
            'hero_title'     => 'Sertifikasi Kompetensi Profesional Sektor Energi',
            'hero_subtitle'  => '',
            'established'    => '',
            'visi'           => '',
            'misi'           => [],
            'images'         => [],
            'legalitas'      => [],
        ];
    }

    // ────────────────────────────────────────────────────────────────────
    // Trusted Partners
    // ────────────────────────────────────────────────────────────────────

    public function getTrustedPartners(): array
    {
        $rows = (new PartnerModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $items = array_map(static fn ($p) => [
            'name'     => $p['name'],
            'subtitle' => $p['subtitle'],
            'logo'     => $p['logo'],
        ], $rows);

        $count = count($items);

        return [
            'label' => (floor($count / 10) * 10) . '+',
            'count' => $count,
            'items' => $items,
        ];
    }

    // ────────────────────────────────────────────────────────────────────
    // Schemes (with units & requirements)
    // ────────────────────────────────────────────────────────────────────

    public function getSchemes(): array
    {
        if (isset($this->cache['schemes'])) {
            return $this->cache['schemes'];
        }

        $schemes = (new SchemeModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        if (empty($schemes)) {
            return $this->cache['schemes'] = [];
        }

        // Single batched fetch of units & requirements for all schemes (no N+1).
        $schemeIds = array_column($schemes, 'id');

        $allUnits = (new SchemeUnitModel())
            ->whereIn('scheme_id', $schemeIds)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $allReqs = (new SchemeRequirementModel())
            ->whereIn('scheme_id', $schemeIds)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $unitsBySchemeId = [];
        foreach ($allUnits as $u) {
            $unitsBySchemeId[$u['scheme_id']][] = ['code' => $u['code'], 'name' => $u['name']];
        }
        $reqsBySchemeId = [];
        foreach ($allReqs as $r) {
            $reqsBySchemeId[$r['scheme_id']][] = $r['requirement'];
        }

        $result = [];
        foreach ($schemes as $s) {
            $sid = (int) $s['id'];
            $result[] = [
                'id'           => $sid,
                'slug'         => $s['slug'],
                'label'        => $s['label'],
                'name'         => $s['name'],
                'code'         => $s['code'],
                'type'         => $s['type'],
                'price'        => (int) $s['price'],
                'schedule'     => $s['schedule'],
                'method'       => $s['method'],
                'description'  => $s['description'],
                'requirements' => $reqsBySchemeId[$sid]  ?? [],
                'units'        => $unitsBySchemeId[$sid] ?? [],
            ];
        }

        return $this->cache['schemes'] = $result;
    }

    public function getSchemeBySlug(string $slug): ?array
    {
        foreach ($this->getSchemes() as $scheme) {
            if ($scheme['slug'] === $slug) {
                return $scheme;
            }
        }
        return null;
    }

    // ────────────────────────────────────────────────────────────────────
    // Asesor
    // ────────────────────────────────────────────────────────────────────

    public function getAsesors(): array
    {
        $rows = (new AsesorModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $result = [];
        foreach ($rows as $i => $a) {
            $result[] = [
                'no'           => $i + 1,
                'name'         => $a['name'],
                'registration' => $a['registration'],
                'address'      => $a['address'] ?? '',
            ];
        }
        return $result;
    }

    // ────────────────────────────────────────────────────────────────────
    // Asesi Certificates
    // ────────────────────────────────────────────────────────────────────

    public function getAsesiList(): array
    {
        $rows = (new AsesiCertificateModel())
            ->orderBy('tanggal_sertifikat', 'DESC')
            ->findAll();

        return array_map(static fn ($a) => [
            'nama'               => $a['nama'],
            'no_blanko'          => $a['no_blanko'],
            'no_sertifikat'      => $a['no_sertifikat'],
            'skema_sertifikat'   => $a['skema_sertifikat'],
            'tanggal_sertifikat' => $a['tanggal_sertifikat'],
            'tanggal_berakhir'   => $a['tanggal_berakhir'],
        ], $rows);
    }

    public function searchSertifikat(string $keyword): ?array
    {
        $keyword = trim($keyword);
        if ($keyword === '') {
            return null;
        }

        $row = (new AsesiCertificateModel())
            ->groupStart()
                ->where('no_blanko', $keyword)
                ->orWhere('no_sertifikat', $keyword)
            ->groupEnd()
            ->first();

        if (! $row) {
            return null;
        }

        return [
            'nama'               => $row['nama'],
            'no_blanko'          => $row['no_blanko'],
            'no_sertifikat'      => $row['no_sertifikat'],
            'skema_sertifikat'   => $row['skema_sertifikat'],
            'tanggal_sertifikat' => $row['tanggal_sertifikat'],
            'tanggal_berakhir'   => $row['tanggal_berakhir'],
        ];
    }

    // ────────────────────────────────────────────────────────────────────
    // TUK
    // ────────────────────────────────────────────────────────────────────

    public function getTuks(): array
    {
        $rows = (new TukModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return array_map(static fn ($t) => [
            'code'    => $t['code'],
            'type'    => $t['type'],
            'name'    => $t['name'],
            'address' => $t['address'],
            'city'    => $t['city'] ?? '',
        ], $rows);
    }

    // ────────────────────────────────────────────────────────────────────
    // Testimonials
    // ────────────────────────────────────────────────────────────────────

    public function getTestimonials(): array
    {
        $rows = (new TestimonialModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return array_map(static fn ($t) => [
            'name'    => $t['name'],
            'role'    => $t['role'],
            'content' => $t['content'],
            'image'   => $t['image'],
        ], $rows);
    }

    // ────────────────────────────────────────────────────────────────────
    // Information (flow + requirements + rights/obligations)
    // ────────────────────────────────────────────────────────────────────

    public function getInformationData(): array
    {
        $flows = (new InformationFlowModel())
            ->where('is_active', 1)
            ->orderBy('step', 'ASC')
            ->findAll();

        $reqs = (new InformationRequirementModel())
            ->where('is_active', 1)
            ->orderBy('category', 'ASC')
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        // Group by category, preserve fixed order: Dokumen Utama → Dokumen Pendukung
        $reqGrouped = ['Dokumen Utama' => [], 'Dokumen Pendukung' => []];
        foreach ($reqs as $r) {
            $reqGrouped[$r['category']][] = $r['item'];
        }

        $ros = (new InformationRightsObligationModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $rights      = [];
        $obligations = [];
        foreach ($ros as $r) {
            if ($r['type'] === 'rights') {
                $rights[] = $r['item'];
            } else {
                $obligations[] = $r['item'];
            }
        }

        return [
            'flow' => array_map(static fn ($f) => [
                'step'        => (int) $f['step'],
                'title'       => $f['title'],
                'description' => $f['description'],
                'icon'        => $f['icon'] ?? '',
            ], $flows),
            'requirements' => $reqGrouped,
            'rights_obligations' => [
                'rights'      => $rights,
                'obligations' => $obligations,
            ],
        ];
    }

    // ────────────────────────────────────────────────────────────────────
    // News
    // ────────────────────────────────────────────────────────────────────

    public function getNews(): array
    {
        $rows = (new NewsModel())
            ->where('is_published', 1)
            ->orderBy('date_iso', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        return array_map(fn ($n) => $this->mapNews($n), $rows);
    }

    public function getNewsBySlug(string $slug): ?array
    {
        $row = (new NewsModel())
            ->where('slug', $slug)
            ->where('is_published', 1)
            ->first();

        return $row ? $this->mapNews($row) : null;
    }

    /**
     * Map a news DB row to public-facing shape.
     * Note: 'date' = human-readable label (DB column `date_label`); falls back to ISO when empty.
     */
    protected function mapNews(array $n): array
    {
        return [
            'id'       => (int) $n['id'],
            'slug'     => $n['slug'],
            'title'    => $n['title'],
            'category' => $n['category'],
            'date'     => $n['date_label'] ?: $n['date_iso'],
            'date_iso' => $n['date_iso'],
            'author'   => $n['author']  ?? '',
            'reading'  => $n['reading'] ?? '',
            'excerpt'  => $n['excerpt'],
            'image'    => $n['image']   ?? '',
            'body'     => $n['body']    ?? '',
        ];
    }

    // ────────────────────────────────────────────────────────────────────
    // Gallery
    // ────────────────────────────────────────────────────────────────────

    public function getGallery(): array
    {
        $rows = (new GalleryModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return array_map(static fn ($g) => [
            'title' => $g['title'],
            'desc'  => $g['description'] ?? '',
            'image' => $g['image'],
        ], $rows);
    }
}
