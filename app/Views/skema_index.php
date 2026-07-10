<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => base_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Skema Sertifikasi', 'item' => base_url('skema')],
    ],
];

$itemListSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'ItemList',
    'name'     => 'Skema Sertifikasi Kompetensi ' . $lsp['name'],
    'numberOfItems' => count($schemes),
    'itemListElement' => array_map(function ($i, $s) {
        return [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'url'      => base_url('skema/' . $s['slug']),
            'name'     => $s['name'],
        ];
    }, array_keys($schemes), $schemes),
];

$schemeTypes = array_values(array_unique(array_column($schemes, 'type')));
?>
<script type="application/ld+json">
<?= json_encode($breadcrumbSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<script type="application/ld+json">
<?= json_encode($itemListSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>

<!-- Hero -->
<section class="relative pt-28 lg:pt-36 pb-12 lg:pb-16 overflow-hidden bg-slate-900">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/40 to-slate-900"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-teal-500/10 rounded-full blur-[120px] translate-y-1/2 -translate-x-1/4"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 40px 40px;"></div>
    </div>

    <div class="max-w-6xl mx-auto px-6 md:px-12 relative z-10">
        <div data-aos="fade-up">
            <nav class="flex items-center flex-wrap gap-2 text-emerald-400 text-[10px] lg:text-xs font-bold uppercase tracking-widest mb-6 lg:mb-8" aria-label="Breadcrumb">
                <a href="<?= base_url() ?>" class="hover:text-white transition-colors">Beranda</a>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-2.5 h-2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-slate-400">Skema Sertifikasi</span>
            </nav>

            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-300 bg-emerald-500/10 border border-emerald-400/30 px-3 py-1.5 rounded-full mb-5">
                Program Sertifikasi BNSP
            </span>

            <h1 class="text-2xl md:text-3xl lg:text-5xl font-black text-white leading-tight mb-5 tracking-tighter">
                Daftar Skema Sertifikasi Kompetensi Energi
            </h1>
            <p class="text-slate-300 text-sm lg:text-lg font-medium leading-relaxed max-w-3xl">
                Jelajahi <?= count($schemes) ?> skema sertifikasi yang tersedia di <?= esc($lsp['name']) ?> — dirancang sesuai SKKNI dan terlisensi BNSP untuk kebutuhan industri energi nasional.
            </p>
        </div>
    </div>
</section>

<!-- Filter Bar -->
<section class="sticky top-0 z-30 bg-white/80 backdrop-blur-xl border-b border-slate-200 py-4">
    <div class="max-w-6xl mx-auto px-6 md:px-12">
        <div class="flex flex-col md:flex-row md:items-center gap-4">
            <!-- Search -->
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 absolute top-1/2 left-4 -translate-y-1/2 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input id="schemeSearch" type="search" placeholder="Cari skema (mis. Auditor, Manajer, Verifikator)…"
                       class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition-all">
            </div>

            <!-- Type filter -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
                <button data-filter="all" class="filter-chip active shrink-0 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider border transition-all">
                    Semua
                </button>
                <?php foreach ($schemeTypes as $type): ?>
                    <button data-filter="<?= esc(strtolower($type), 'attr') ?>" class="filter-chip shrink-0 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider border transition-all">
                        <?= esc($type) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Schemes Grid -->
<section class="py-12 lg:py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6 md:px-12">
        <div id="schemeGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($schemes as $scheme): ?>
                <article class="scheme-card group relative flex flex-col p-6 rounded-2xl bg-gradient-to-br from-white to-emerald-50/40 border border-emerald-200/60 shadow-lg shadow-emerald-100/60 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-200/70 hover:-translate-y-1 transition-all duration-500"
                         data-name="<?= esc(strtolower($scheme['name']), 'attr') ?>"
                         data-type="<?= esc(strtolower($scheme['type']), 'attr') ?>"
                         data-aos="fade-up">

                    <!-- Header: code + type pill -->
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <span class="text-[10px] font-black uppercase tracking-[0.25em] text-emerald-700 bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-full">
                            <?= esc($scheme['type']) ?>
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono tracking-tight">
                            <?= esc($scheme['code']) ?>
                        </span>
                    </div>

                    <!-- Title -->
                    <h2 class="text-lg lg:text-xl font-black text-slate-900 leading-snug mb-3 tracking-tight group-hover:text-emerald-700 transition-colors">
                        <?= esc($scheme['name']) ?>
                    </h2>

                    <!-- Description -->
                    <p class="text-slate-600 text-sm leading-relaxed mb-5 line-clamp-3 flex-grow">
                        <?= esc($scheme['description']) ?>
                    </p>

                    <!-- Meta Grid -->
                    <dl class="grid grid-cols-2 gap-3 mb-5 text-xs">
                        <div>
                            <dt class="text-slate-400 font-bold uppercase tracking-widest text-[9px] mb-1">Harga</dt>
                            <dd class="text-slate-900 font-extrabold">Rp <?= number_format($scheme['price'], 0, ',', '.') ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-bold uppercase tracking-widest text-[9px] mb-1">Unit</dt>
                            <dd class="text-slate-900 font-extrabold"><?= count($scheme['units']) ?> Kompetensi</dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-bold uppercase tracking-widest text-[9px] mb-1">Jadwal</dt>
                            <dd class="text-slate-700 font-semibold"><?= esc($scheme['schedule']) ?></dd>
                        </div>
                        <div>
                            <dt class="text-slate-400 font-bold uppercase tracking-widest text-[9px] mb-1">Metode</dt>
                            <dd class="text-slate-700 font-semibold"><?= esc($scheme['method']) ?></dd>
                        </div>
                    </dl>

                    <!-- CTA -->
                    <a href="<?= base_url('skema/' . $scheme['slug']) ?>"
                       class="mt-auto w-full py-3 rounded-xl bg-emerald-600 text-white text-[11px] font-black uppercase tracking-[0.2em] hover:bg-emerald-700 shadow-md shadow-emerald-200 hover:shadow-lg hover:shadow-emerald-300/60 transition-all text-center inline-flex items-center justify-center gap-2">
                        Detail Skema
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Empty State -->
        <div id="schemeEmpty" class="hidden text-center py-20">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-slate-300 mx-auto mb-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <h3 class="text-lg font-bold text-slate-700 mb-2">Tidak ada skema yang cocok</h3>
            <p class="text-sm text-slate-500">Coba kata kunci atau filter yang berbeda.</p>
        </div>
    </div>
</section>

<style>
    .filter-chip {
        background: white;
        border-color: #e2e8f0;
        color: #475569;
    }
    .filter-chip:hover {
        border-color: #10b981;
        color: #065f46;
        background: #ecfdf5;
    }
    .filter-chip.active {
        background: #059669;
        border-color: #059669;
        color: white;
        box-shadow: 0 6px 16px -8px rgba(5,150,105,0.5);
    }
</style>

<script>
(function () {
    const search    = document.getElementById('schemeSearch');
    const grid      = document.getElementById('schemeGrid');
    const empty     = document.getElementById('schemeEmpty');
    const cards     = Array.from(grid.querySelectorAll('.scheme-card'));
    const chips     = Array.from(document.querySelectorAll('.filter-chip'));

    let activeType = 'all';

    function applyFilter() {
        const q = search.value.trim().toLowerCase();
        let visible = 0;

        cards.forEach(card => {
            const name = card.dataset.name;
            const type = card.dataset.type;
            const matchType = activeType === 'all' || type === activeType;
            const matchSearch = q === '' || name.includes(q);
            const show = matchType && matchSearch;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        empty.classList.toggle('hidden', visible > 0);
    }

    search.addEventListener('input', applyFilter);

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            chips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeType = chip.dataset.filter;
            applyFilter();
        });
    });
})();
</script>

<?= $this->endSection() ?>
