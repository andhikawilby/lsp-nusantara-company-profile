<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda',   'item' => base_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Informasi', 'item' => base_url('informasi')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Galeri',    'item' => base_url('galeri')],
    ],
];

$imageGallerySchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'ImageGallery',
    'name'     => 'Galeri Kegiatan ' . $lsp['name'],
    'description' => 'Dokumentasi kegiatan asesmen, fasilitas TUK, dan pelatihan ' . $lsp['name'],
    'image'    => array_map(fn ($g) => [
        '@type'       => 'ImageObject',
        'contentUrl'  => base_url($g['image']),
        'name'        => $g['title'],
        'description' => $g['desc'],
    ], $gallery),
];
?>
<script type="application/ld+json">
<?= json_encode($breadcrumbSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<script type="application/ld+json">
<?= json_encode($imageGallerySchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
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
                <a href="<?= base_url('informasi') ?>" class="hover:text-white transition-colors">Informasi</a>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-2.5 h-2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-slate-400">Galeri</span>
            </nav>

            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-300 bg-emerald-500/10 border border-emerald-400/30 px-3 py-1.5 rounded-full mb-5">
                Dokumentasi Visual
            </span>

            <h1 class="text-2xl md:text-3xl lg:text-5xl font-black text-white leading-tight mb-5 tracking-tighter">
                Galeri Kegiatan &amp; Dokumentasi
            </h1>
            <p class="text-slate-300 text-sm lg:text-lg font-medium leading-relaxed max-w-3xl">
                Momen pelaksanaan asesmen, fasilitas Tempat Uji Kompetensi (TUK), pelatihan asesor, dan penyerahan sertifikat kompetensi BNSP di <?= esc($lsp['name']) ?>.
            </p>

            <div class="mt-6 inline-flex items-center gap-3 text-slate-400 text-xs">
                <span class="inline-flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-emerald-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <?= count($gallery) ?> Foto
                </span>
                <span class="text-slate-600">•</span>
                <span>Klik foto untuk memperbesar</span>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-6xl mx-auto px-6 md:px-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6">
            <?php foreach ($gallery as $i => $item): ?>
                <button type="button"
                        data-gallery-trigger
                        data-image="<?= base_url($item['image']) ?>"
                        data-title="<?= esc($item['title'], 'attr') ?>"
                        data-desc="<?= esc($item['desc'], 'attr') ?>"
                        aria-label="Lihat foto: <?= esc($item['title'], 'attr') ?>"
                        class="group relative aspect-[4/3] rounded-2xl overflow-hidden bg-slate-200 cursor-zoom-in focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 shadow-md hover:shadow-xl hover:shadow-emerald-200/50 transition-all duration-500"
                        data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                    <img src="<?= base_url($item['image']) ?>"
                         alt="<?= esc($item['desc']) ?>"
                         title="<?= esc($item['title']) ?>"
                         width="800" height="600"
                         loading="<?= $i < 3 ? 'eager' : 'lazy' ?>"
                         decoding="async"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/40 to-transparent flex flex-col justify-end p-5 opacity-100 lg:opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        <h2 class="text-white text-base lg:text-lg font-black leading-tight mb-1 text-left tracking-tight">
                            <?= esc($item['title']) ?>
                        </h2>
                        <p class="text-slate-200 text-xs leading-relaxed line-clamp-2 text-left">
                            <?= esc($item['desc']) ?>
                        </p>
                    </div>

                    <!-- Zoom hint -->
                    <div class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/95 backdrop-blur text-emerald-700 flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-500 scale-90 group-hover:scale-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
                        </svg>
                    </div>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Empty state -->
        <?php if (empty($gallery)): ?>
            <div class="text-center py-20">
                <p class="text-slate-500">Belum ada dokumentasi yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->include('partials/gallery_modal') ?>

<?= $this->endSection() ?>
