<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Dashboard') ?> — Admin LSPEN</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-32.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.min.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-full bg-slate-50 text-slate-800">

<?php
    $route = $currentRoute ?? '';

    $iconHome  = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>';
    $iconBuild = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>';
    $iconScheme= '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>';
    $iconInfo  = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    $iconHand  = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>';
    $iconStar  = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>';
    $iconImg   = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
    $iconNews  = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2M9 9h1m-1 4h6m-6 4h6"/></svg>';
    $iconCert  = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>';
    $iconTuk   = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M3 7l9-4 9 4M4 21V7m16 14V7M9 9v3m6-3v3M9 16v3m6-3v3"/></svg>';
    $iconUser  = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>';

    $navItem = function ($href, $label, $icon, $active) {
        $base = 'flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition';
        $cls  = $active
                    ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
        return '<a href="' . esc($href) . '" class="' . $base . ' ' . $cls . '">' . $icon . '<span>' . esc($label) . '</span></a>';
    };
?>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="hidden lg:flex w-64 shrink-0 flex-col bg-white border-r border-slate-200">
        <div class="h-16 flex items-center px-6 border-b border-slate-200">
            <a href="<?= site_url('admin') ?>" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center">
                    <span class="text-white font-bold text-sm">L</span>
                </div>
                <span class="font-semibold text-slate-900">Admin LSPEN</span>
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <?= $navItem(site_url('admin'), 'Dashboard', $iconHome, $route === '' || $route === 'index') ?>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Konten</p>
            <?= $navItem(site_url('admin/company/edit'),  'Profil Perusahaan', $iconBuild,  $route === 'company') ?>
            <?= $navItem(site_url('admin/schemes'),       'Skema Sertifikasi', $iconScheme, $route === 'schemes') ?>
            <?= $navItem(site_url('admin/information'),   'Informasi',         $iconInfo,   $route === 'information') ?>
            <?= $navItem(site_url('admin/partners'),      'Mitra & Partner',   $iconHand,   $route === 'partners') ?>
            <?= $navItem(site_url('admin/testimonials'),  'Testimoni',         $iconStar,   $route === 'testimonials') ?>
            <?= $navItem(site_url('admin/gallery'),       'Galeri',            $iconImg,    $route === 'gallery') ?>
            <?= $navItem(site_url('admin/news'),          'Berita',            $iconNews,   $route === 'news') ?>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Operasional</p>
            <?= $navItem(site_url('admin/asesi'),    'Sertifikat Asesi', $iconCert, $route === 'asesi') ?>
            <?= $navItem(site_url('admin/tuks'),     'TUK',              $iconTuk,  $route === 'tuks') ?>
            <?= $navItem(site_url('admin/asesors'),  'Asesor',           $iconUser, $route === 'asesors') ?>
        </nav>

        <div class="p-4 border-t border-slate-200">
            <a href="<?= site_url('/') ?>" target="_blank" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs text-slate-500 hover:bg-slate-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat situs publik</span>
            </a>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-8">
            <div class="flex items-center gap-3">
                <h1 class="text-lg font-semibold text-slate-900"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
            </div>

            <div class="flex items-center gap-3">
                <!-- Account dropdown -->
                <div class="relative" id="account-menu">
                    <button type="button" id="account-menu-btn"
                        class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-slate-100 transition">
                        <div class="hidden sm:flex flex-col items-end leading-tight">
                            <span class="text-sm font-medium text-slate-900"><?= esc($currentUser['name'] ?? 'Admin') ?></span>
                            <span class="text-xs text-slate-500"><?= esc(ucfirst($currentUser['role'] ?? 'admin')) ?></span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold text-sm">
                            <?= esc(strtoupper(substr($currentUser['name'] ?? 'A', 0, 1))) ?>
                        </div>
                    </button>

                    <div id="account-menu-panel"
                         class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl border border-slate-200 shadow-lg py-1 z-50">
                        <a href="<?= site_url('admin/account/profile') ?>" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil Akun
                        </a>
                        <a href="<?= site_url('admin/account/password') ?>" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Ganti Password
                        </a>
                        <?php if (($currentUser['role'] ?? '') === 'superadmin'): ?>
                            <a href="<?= site_url('admin/users') ?>" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Manage User
                            </a>
                        <?php endif; ?>
                        <hr class="my-1 border-slate-100">
                        <form method="POST" action="<?= site_url('admin/logout') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-sm text-rose-600 hover:bg-rose-50 text-left">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <script>
        (function () {
            const btn   = document.getElementById('account-menu-btn');
            const panel = document.getElementById('account-menu-panel');
            const wrap  = document.getElementById('account-menu');
            if (!btn || !panel) return;
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                panel.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!wrap.contains(e.target)) panel.classList.add('hidden');
            });
        })();
        </script>

        <!-- Mobile nav (scrollable chips) -->
        <nav class="lg:hidden bg-white border-b border-slate-200 px-4 py-2 flex gap-2 overflow-x-auto">
            <?php
                $chips = [
                    ['href' => 'admin',                   'label' => 'Dashboard', 'route' => ''],
                    ['href' => 'admin/company/edit',      'label' => 'Profil',    'route' => 'company'],
                    ['href' => 'admin/schemes',           'label' => 'Skema',     'route' => 'schemes'],
                    ['href' => 'admin/information',       'label' => 'Info',      'route' => 'information'],
                    ['href' => 'admin/partners',          'label' => 'Mitra',     'route' => 'partners'],
                    ['href' => 'admin/testimonials',      'label' => 'Testimoni', 'route' => 'testimonials'],
                    ['href' => 'admin/gallery',           'label' => 'Galeri',    'route' => 'gallery'],
                    ['href' => 'admin/news',              'label' => 'Berita',    'route' => 'news'],
                    ['href' => 'admin/asesi',             'label' => 'Asesi',     'route' => 'asesi'],
                    ['href' => 'admin/tuks',              'label' => 'TUK',       'route' => 'tuks'],
                    ['href' => 'admin/asesors',           'label' => 'Asesor',    'route' => 'asesors'],
                ];
                foreach ($chips as $c):
                    $active = ($c['route'] === '' && ($route === '' || $route === 'index')) || ($route === $c['route']);
            ?>
                <a href="<?= site_url($c['href']) ?>"
                   class="shrink-0 px-3 py-1.5 rounded-lg text-xs font-medium <?= $active ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600' ?>">
                    <?= esc($c['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Content -->
        <main class="flex-1 p-4 lg:p-8">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-sm text-emerald-700">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-sm text-rose-700">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="px-4 lg:px-8 py-4 text-xs text-slate-400 border-t border-slate-200">
            &copy; <?= date('Y') ?> LSP Energi Nusantara. Admin Panel.
        </footer>
    </div>
</div>

</body>
</html>
