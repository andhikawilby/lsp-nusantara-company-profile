<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    // Time-based greeting
    $hour = (int) date('H');
    $greeting = match (true) {
        $hour >= 4  && $hour < 11 => 'Selamat pagi',
        $hour >= 11 && $hour < 15 => 'Selamat siang',
        $hour >= 15 && $hour < 18 => 'Selamat sore',
        default                   => 'Selamat malam',
    };

    $namaUser = $currentUser['name'] ?? 'Admin';
    $firstName = explode(' ', $namaUser)[0];

    // Indonesian date
    $hariMap = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
    $bulanMap = ['January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April','May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus','September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'];
    $tanggalIndo = $hariMap[date('l')] . ', ' . date('j') . ' ' . $bulanMap[date('F')] . ' ' . date('Y');

    // SVG icons (string constants for inline use)
    $iconCert  = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>';
    $iconTuk   = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M3 7l9-4 9 4M4 21V7m16 14V7M9 9v3m6-3v3M9 16v3m6-3v3"/></svg>';
    $iconUser  = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>';
    $iconScheme= '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>';
    $iconNews  = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2M9 9h1m-1 4h6m-6 4h6"/></svg>';
    $iconHand  = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>';
    $iconStar  = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>';
    $iconImg   = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';

    /**
     * Render a stat card.
     */
    $statCard = function ($label, $value, $sub, $icon, $color, $href) {
        $colors = [
            'emerald' => ['bg-emerald-50', 'text-emerald-700', 'bg-emerald-100', 'text-emerald-600'],
            'sky'     => ['bg-sky-50',     'text-sky-700',     'bg-sky-100',     'text-sky-600'],
            'amber'   => ['bg-amber-50',   'text-amber-700',   'bg-amber-100',   'text-amber-600'],
            'rose'    => ['bg-rose-50',    'text-rose-700',    'bg-rose-100',    'text-rose-600'],
            'violet'  => ['bg-violet-50',  'text-violet-700',  'bg-violet-100',  'text-violet-600'],
            'slate'   => ['bg-slate-50',   'text-slate-700',   'bg-slate-100',   'text-slate-600'],
            'teal'    => ['bg-teal-50',    'text-teal-700',    'bg-teal-100',    'text-teal-600'],
            'pink'    => ['bg-pink-50',    'text-pink-700',    'bg-pink-100',    'text-pink-600'],
        ];
        [$bg, $text, $iconBg, $iconText] = $colors[$color] ?? $colors['emerald'];

        return <<<HTML
<a href="{$href}" class="group block bg-white rounded-2xl border border-slate-200 p-5 hover:border-emerald-300 hover:shadow-lg hover:shadow-slate-200/60 hover:-translate-y-0.5 transition-all duration-200">
    <div class="flex items-start justify-between">
        <div class="w-11 h-11 rounded-xl {$iconBg} {$iconText} flex items-center justify-center">
            {$icon}
        </div>
        <svg class="w-4 h-4 text-slate-300 group-hover:text-emerald-500 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </div>
    <p class="mt-4 text-xs uppercase tracking-wider font-semibold text-slate-500">{$label}</p>
    <p class="mt-1 text-3xl font-bold text-slate-900 tabular-nums">{$value}</p>
    <p class="mt-2 text-xs {$text} font-medium">{$sub}</p>
</a>
HTML;
    };
?>

<div class="space-y-6">

    <!-- ─── Welcome banner ────────────────────────────────────────── -->
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 text-white p-6 lg:p-8">
        <!-- Decorative blobs -->
        <div class="absolute -top-12 -right-12 w-64 h-64 rounded-full bg-emerald-400/20 blur-3xl"></div>
        <div class="absolute -bottom-16 -left-10 w-72 h-72 rounded-full bg-teal-400/15 blur-3xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <p class="text-xs uppercase tracking-widest text-emerald-200 font-semibold"><?= esc($tanggalIndo) ?></p>
                <h1 class="mt-1 text-2xl lg:text-3xl font-bold">
                    <?= esc($greeting) ?>, <?= esc($firstName) ?>! 👋
                </h1>
                <p class="mt-2 text-sm text-emerald-100/90 max-w-xl">
                    Berikut ringkasan aktivitas LSP Energi Nusantara hari ini.
                    <?php if ($stats['news_recent'] > 0): ?>
                        Ada <strong class="text-white"><?= $stats['news_recent'] ?> berita baru</strong> dalam 30 hari terakhir.
                    <?php endif; ?>
                </p>
            </div>

            <!-- Quick actions -->
            <div class="flex flex-wrap gap-2">
                <a href="<?= site_url('admin/news/create') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 ring-1 ring-white/20 backdrop-blur text-sm font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Berita
                </a>
                <a href="<?= site_url('admin/asesi/create') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 ring-1 ring-white/20 backdrop-blur text-sm font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Sertifikat
                </a>
                <a href="<?= site_url('admin/schemes/create') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 ring-1 ring-white/20 backdrop-blur text-sm font-medium transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Skema
                </a>
                <a href="<?= site_url('admin/gallery/create') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white text-emerald-700 hover:bg-emerald-50 text-sm font-semibold shadow-md shadow-emerald-900/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Foto Galeri
                </a>
            </div>
        </div>
    </section>

    <!-- ─── Operasional stats ────────────────────────────────────── -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Operasional</h2>
            <span class="text-xs text-slate-400">Real-time</span>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <?= $statCard('Sertifikat Asesi', $stats['asesi_total'], $stats['asesi_active'] . ' aktif · ' . $stats['asesi_expired'] . ' expired', $iconCert, 'emerald', site_url('admin/asesi')) ?>
            <?= $statCard('TUK', $stats['tuks_total'], $stats['tuks_active'] . ' aktif', $iconTuk, 'amber', site_url('admin/tuks')) ?>
            <?= $statCard('Asesor', $stats['asesors_total'], $stats['asesors_active'] . ' aktif', $iconUser, 'rose', site_url('admin/asesors')) ?>
            <?= $statCard('Skema', $stats['schemes_total'], $stats['schemes_active'] . ' aktif', $iconScheme, 'violet', site_url('admin/schemes')) ?>
        </div>
    </div>

    <!-- ─── Konten stats ─────────────────────────────────────────── -->
    <div>
        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Konten Publik</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <?= $statCard('Berita', $stats['news_total'], $stats['news_published'] . ' published', $iconNews, 'sky', site_url('admin/news')) ?>
            <?= $statCard('Mitra', $stats['partners_total'], 'partner terdaftar', $iconHand, 'teal', site_url('admin/partners')) ?>
            <?= $statCard('Testimoni', $stats['testi_total'], 'total entri', $iconStar, 'pink', site_url('admin/testimonials')) ?>
            <?= $statCard('Galeri', $stats['gallery_total'], 'foto', $iconImg, 'slate', site_url('admin/gallery')) ?>
        </div>
    </div>

    <!-- ─── Distribusi & Activity ────────────────────────────────── -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Distribusi Asesi per Skema -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-slate-900">Distribusi Sertifikat per Skema</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Jumlah asesi tersertifikasi per skema kompetensi.</p>
                </div>
                <a href="<?= site_url('admin/schemes') ?>" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">Detail →</a>
            </div>
            <div class="p-6">
                <?php if (empty($distribution)): ?>
                    <p class="text-center py-8 text-sm text-slate-500">Belum ada skema aktif.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($distribution as $d): ?>
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <?php if (! empty($d['label'])): ?>
                                            <span class="shrink-0 inline-flex w-5 h-5 items-center justify-center rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold"><?= esc($d['label']) ?></span>
                                        <?php endif; ?>
                                        <span class="text-sm text-slate-700 truncate"><?= esc($d['name']) ?></span>
                                    </div>
                                    <span class="shrink-0 text-sm font-bold text-slate-900 tabular-nums ml-3"><?= $d['count'] ?></span>
                                </div>
                                <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-500"
                                         style="width: <?= max(2, $d['percentage']) ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Status & Quick info -->
        <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white rounded-2xl p-6 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold">Status Sistem</h3>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-medium ring-1 ring-emerald-400/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Operasional
                </span>
            </div>

            <div class="space-y-3 flex-1">
                <div class="flex items-center justify-between py-2 border-b border-white/10">
                    <span class="text-xs text-slate-400">Login terakhir</span>
                    <span class="text-xs font-medium text-white">
                        <?= ! empty($currentUser['last_login_at']) ? esc(date('d M, H:i', strtotime($currentUser['last_login_at']))) : 'Sekarang' ?>
                    </span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-white/10">
                    <span class="text-xs text-slate-400">Role akun</span>
                    <span class="text-xs font-medium text-white"><?= esc(ucfirst($currentUser['role'] ?? 'admin')) ?></span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-white/10">
                    <span class="text-xs text-slate-400">Berita aktif</span>
                    <span class="text-xs font-bold text-white"><?= $stats['news_published'] ?></span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-white/10">
                    <span class="text-xs text-slate-400">Sertifikat aktif</span>
                    <span class="text-xs font-bold text-white"><?= $stats['asesi_active'] ?></span>
                </div>
                <?php if ($stats['asesi_expired'] > 0): ?>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-xs text-slate-400">Sertifikat expired</span>
                        <span class="text-xs font-bold text-rose-300"><?= $stats['asesi_expired'] ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <a href="<?= site_url('admin/account/profile') ?>" class="mt-4 block text-center py-2.5 rounded-lg bg-white/10 hover:bg-white/20 ring-1 ring-white/20 text-sm font-medium transition">
                Pengaturan Akun
            </a>
        </div>
    </div>

    <!-- ─── Recent activity ──────────────────────────────────────── -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Latest News -->
        <div class="bg-white rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2M9 9h1m-1 4h6m-6 4h6"/></svg>
                    </div>
                    <h3 class="font-semibold text-slate-900">Berita Terbaru</h3>
                </div>
                <a href="<?= site_url('admin/news') ?>" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">Lihat semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                <?php if (empty($latestNews)): ?>
                    <div class="p-8 text-center">
                        <p class="text-sm text-slate-500">Belum ada berita.</p>
                        <a href="<?= site_url('admin/news/create') ?>" class="inline-block mt-2 text-xs text-emerald-600 hover:text-emerald-700 font-medium">Tambah berita pertama →</a>
                    </div>
                <?php else: foreach ($latestNews as $n): ?>
                    <a href="<?= site_url('admin/news/edit/' . $n['id']) ?>" class="flex items-center gap-3 px-6 py-3 hover:bg-slate-50/50 transition">
                        <?php if (! empty($n['image'])): ?>
                            <img src="<?= base_url(esc($n['image'])) ?>" class="w-12 h-12 object-cover rounded-lg shrink-0 bg-slate-100"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <div class="hidden w-12 h-12 rounded-lg bg-slate-100 items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        <?php else: ?>
                            <div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                            </div>
                        <?php endif; ?>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-900 truncate"><?= esc($n['title']) ?></p>
                            <p class="text-xs text-slate-500 mt-0.5"><?= esc($n['category']) ?> · <?= esc($n['date_label'] ?? $n['date_iso']) ?></p>
                        </div>
                        <span class="shrink-0 text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full font-semibold <?= $n['is_published'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                            <?= $n['is_published'] ? 'Live' : 'Draft' ?>
                        </span>
                    </a>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <!-- Expiring Soon -->
        <div class="bg-white rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900">Sertifikat Akan Berakhir</h3>
                        <p class="text-[11px] text-slate-500">Dalam 90 hari ke depan</p>
                    </div>
                </div>
                <a href="<?= site_url('admin/asesi') ?>" class="text-xs text-emerald-600 hover:text-emerald-700 font-medium">Lihat semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                <?php if (empty($expiringSoon)): ?>
                    <div class="p-8 text-center">
                        <div class="inline-flex w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 items-center justify-center mb-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-sm text-slate-700 font-medium">Semua aman 👍</p>
                        <p class="text-xs text-slate-500 mt-0.5">Tidak ada sertifikat yang akan berakhir dalam 90 hari.</p>
                    </div>
                <?php else: foreach ($expiringSoon as $a): ?>
                    <?php
                        $daysLeft = (int) floor((strtotime($a['tanggal_berakhir']) - time()) / 86400);
                        $danger   = $daysLeft <= 30;
                        $warn     = $daysLeft <= 60;
                    ?>
                    <a href="<?= site_url('admin/asesi/edit/' . $a['id']) ?>" class="flex items-center gap-3 px-6 py-3 hover:bg-slate-50/50 transition">
                        <div class="shrink-0 w-9 h-9 rounded-full <?= $danger ? 'bg-rose-100 text-rose-700' : ($warn ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') ?> flex items-center justify-center font-semibold text-xs">
                            <?= esc(strtoupper(substr($a['nama'], 0, 1))) ?>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-900 truncate"><?= esc($a['nama']) ?></p>
                            <p class="text-xs text-slate-500 truncate"><?= esc($a['skema_sertifikat']) ?></p>
                        </div>
                        <span class="shrink-0 text-[11px] font-semibold px-2 py-0.5 rounded-full <?= $danger ? 'bg-rose-50 text-rose-700' : ($warn ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') ?>">
                            <?= $daysLeft ?> hari
                        </span>
                    </a>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
