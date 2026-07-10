<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => base_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Berita',  'item' => base_url('berita')],
    ],
];

$itemListSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'ItemList',
    'name'     => 'Berita & Wawasan ' . $lsp['name'],
    'numberOfItems' => count($news),
    'itemListElement' => array_map(function ($i, $a) {
        return [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'url'      => base_url('berita/' . $a['slug']),
            'name'     => $a['title'],
        ];
    }, array_keys($news), $news),
];

$categories = array_values(array_unique(array_column($news, 'category')));
$featured   = $news[0] ?? null;
$rest       = array_slice($news, 1);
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
                <span class="text-slate-400">Berita</span>
            </nav>

            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-300 bg-emerald-500/10 border border-emerald-400/30 px-3 py-1.5 rounded-full mb-5">
                Berita &amp; Wawasan
            </span>

            <h1 class="text-2xl md:text-3xl lg:text-5xl font-black text-white leading-tight mb-5 tracking-tighter">
                Update Terbaru dari Dunia Sertifikasi Energi
            </h1>
            <p class="text-slate-300 text-sm lg:text-lg font-medium leading-relaxed max-w-3xl">
                Berita resmi, tips persiapan asesmen, dan wawasan industri seputar sertifikasi kompetensi BNSP di sektor energi nasional.
            </p>
        </div>
    </div>
</section>

<!-- Filter Bar -->
<section class="sticky top-0 z-30 bg-white/85 backdrop-blur-xl border-b border-slate-200 py-4">
    <div class="max-w-6xl mx-auto px-6 md:px-12">
        <div class="flex flex-col md:flex-row md:items-center gap-4">
            <!-- Search -->
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 absolute top-1/2 left-4 -translate-y-1/2 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input id="newsSearch" type="search" placeholder="Cari berita atau topik…"
                       class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition-all">
            </div>

            <!-- Category filter -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0">
                <button data-filter="all" class="news-chip active shrink-0 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider border transition-all">
                    Semua
                </button>
                <?php foreach ($categories as $cat): ?>
                    <button data-filter="<?= esc(strtolower($cat), 'attr') ?>" class="news-chip shrink-0 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider border transition-all">
                        <?= esc($cat) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Featured Article -->
<?php if ($featured): ?>
<section class="py-10 lg:py-14 bg-white">
    <div class="max-w-6xl mx-auto px-6 md:px-12">
        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 mb-3 block" data-aos="fade-up">Artikel Unggulan</span>

        <a href="<?= base_url('berita/' . $featured['slug']) ?>"
           class="news-card group grid md:grid-cols-2 gap-6 lg:gap-10 rounded-3xl overflow-hidden bg-gradient-to-br from-emerald-50/40 to-white border border-emerald-100 hover:border-emerald-300 hover:shadow-2xl hover:shadow-emerald-200/50 transition-all duration-500"
           data-name="<?= esc(strtolower($featured['title']), 'attr') ?>"
           data-category="<?= esc(strtolower($featured['category']), 'attr') ?>"
           data-aos="fade-up">
            <div class="aspect-[16/10] md:aspect-auto overflow-hidden bg-slate-100">
                <img src="<?= base_url($featured['image']) ?>" alt="<?= esc($featured['title']) ?>"
                     width="1200" height="800"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                     loading="eager" decoding="async" fetchpriority="high">
            </div>

            <div class="p-6 lg:p-10 flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-700 bg-emerald-100 border border-emerald-200 px-3 py-1 rounded-full">
                        <?= esc($featured['category']) ?>
                    </span>
                    <span class="text-xs text-slate-500 font-semibold">
                        <?= esc($featured['date']) ?> · <?= esc($featured['reading']) ?>
                    </span>
                </div>
                <h2 class="text-xl lg:text-3xl font-black text-slate-900 leading-tight tracking-tight mb-4 group-hover:text-emerald-700 transition-colors">
                    <?= esc($featured['title']) ?>
                </h2>
                <p class="text-slate-600 text-sm lg:text-base leading-relaxed mb-5 line-clamp-3">
                    <?= esc($featured['excerpt']) ?>
                </p>
                <span class="inline-flex items-center gap-2 text-emerald-700 font-bold text-sm">
                    Baca Artikel Lengkap
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 group-hover:translate-x-1 transition-transform">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </span>
            </div>
        </a>
    </div>
</section>
<?php endif; ?>

<!-- News Grid -->
<section class="pb-14 lg:pb-20 bg-white">
    <div class="max-w-6xl mx-auto px-6 md:px-12">
        <?php if (!empty($rest)): ?>
            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-slate-500 mb-6 block" data-aos="fade-up">Artikel Lainnya</span>
        <?php endif; ?>

        <div id="newsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($rest as $a): ?>
                <a href="<?= base_url('berita/' . $a['slug']) ?>"
                   class="news-card group flex flex-col rounded-2xl overflow-hidden bg-white border border-slate-100 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-100/40 hover:-translate-y-1 transition-all duration-500"
                   data-name="<?= esc(strtolower($a['title']), 'attr') ?>"
                   data-category="<?= esc(strtolower($a['category']), 'attr') ?>"
                   data-aos="fade-up">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="<?= base_url($a['image']) ?>" alt="<?= esc($a['title']) ?>"
                             width="800" height="500"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="p-5 lg:p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-[9px] font-black uppercase tracking-[0.25em] text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full">
                                <?= esc($a['category']) ?>
                            </span>
                        </div>
                        <h3 class="text-base lg:text-lg font-black text-slate-900 leading-snug tracking-tight line-clamp-2 group-hover:text-emerald-700 transition-colors mb-2">
                            <?= esc($a['title']) ?>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-2 mb-4 flex-grow"><?= esc($a['excerpt']) ?></p>
                        <div class="flex items-center justify-between text-[11px] text-slate-500 font-semibold pt-3 border-t border-slate-100">
                            <time datetime="<?= esc($a['date_iso']) ?>"><?= esc($a['date']) ?></time>
                            <span><?= esc($a['reading']) ?> baca</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Empty State -->
        <div id="newsEmpty" class="hidden text-center py-20">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 text-slate-300 mx-auto mb-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <h3 class="text-lg font-bold text-slate-700 mb-2">Tidak ada artikel yang cocok</h3>
            <p class="text-sm text-slate-500">Coba kata kunci atau kategori yang berbeda.</p>
        </div>
    </div>
</section>

<style>
    .news-chip {
        background: white;
        border-color: #e2e8f0;
        color: #475569;
    }
    .news-chip:hover {
        border-color: #10b981;
        color: #065f46;
        background: #ecfdf5;
    }
    .news-chip.active {
        background: #059669;
        border-color: #059669;
        color: white;
        box-shadow: 0 6px 16px -8px rgba(5,150,105,0.5);
    }
</style>

<script>
(function () {
    const search    = document.getElementById('newsSearch');
    const grid      = document.getElementById('newsGrid');
    const empty     = document.getElementById('newsEmpty');
    const allCards  = Array.from(document.querySelectorAll('.news-card'));
    const chips     = Array.from(document.querySelectorAll('.news-chip'));

    let activeCat = 'all';

    function applyFilter() {
        const q = search.value.trim().toLowerCase();
        let visibleInGrid = 0;

        allCards.forEach(card => {
            const name = card.dataset.name || '';
            const cat  = card.dataset.category || '';
            const matchCat    = activeCat === 'all' || cat === activeCat;
            const matchSearch = q === '' || name.includes(q);
            const show = matchCat && matchSearch;
            card.style.display = show ? '' : 'none';

            // count only those inside #newsGrid for empty-state
            if (show && grid && grid.contains(card)) visibleInGrid++;
        });

        if (empty) empty.classList.toggle('hidden', visibleInGrid > 0);
    }

    search.addEventListener('input', applyFilter);

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            chips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeCat = chip.dataset.filter;
            applyFilter();
        });
    });
})();
</script>

<?= $this->endSection() ?>
