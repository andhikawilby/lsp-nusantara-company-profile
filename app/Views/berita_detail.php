<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
// Breadcrumb + Article structured data
$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda',   'item' => base_url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Informasi', 'item' => base_url('informasi')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $article['title'], 'item' => base_url('berita/' . $article['slug'])],
    ],
];

$articleSchema = [
    '@context'         => 'https://schema.org',
    '@type'            => 'NewsArticle',
    'headline'         => $article['title'],
    'description'      => $article['excerpt'],
    'image'            => [base_url($article['image'])],
    'datePublished'    => $article['date_iso'],
    'dateModified'     => $article['date_iso'],
    'articleSection'   => $article['category'],
    'inLanguage'       => 'id-ID',
    'mainEntityOfPage' => [
        '@type' => 'WebPage',
        '@id'   => base_url('berita/' . $article['slug']),
    ],
    'author' => [
        '@type' => 'Organization',
        'name'  => $article['author'],
        'url'   => base_url(),
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name'  => $lsp['name'],
        'logo'  => [
            '@type' => 'ImageObject',
            'url'   => base_url('assets/images/logo.png'),
        ],
    ],
];
?>
<script type="application/ld+json">
<?= json_encode($breadcrumbSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<script type="application/ld+json">
<?= json_encode($articleSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>

<!-- Hero -->
<section class="relative pt-28 lg:pt-36 pb-12 lg:pb-16 overflow-hidden bg-slate-900">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-900/40 to-slate-900"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-teal-500/10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[120px] translate-y-1/2 -translate-x-1/4"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 40px 40px;"></div>
    </div>

    <div class="max-w-5xl mx-auto px-6 md:px-12 relative z-10">
        <div data-aos="fade-up">
            <nav class="flex items-center flex-wrap gap-2 text-teal-400 text-[10px] lg:text-xs font-bold uppercase tracking-widest mb-6 lg:mb-8" aria-label="Breadcrumb">
                <a href="<?= base_url() ?>" class="hover:text-white transition-colors">Beranda</a>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-2.5 h-2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <a href="<?= base_url('informasi') ?>" class="hover:text-white transition-colors">Informasi</a>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-2.5 h-2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-slate-400 line-clamp-1"><?= esc($article['category']) ?></span>
            </nav>

            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-teal-300 bg-teal-500/10 border border-teal-400/30 px-3 py-1.5 rounded-full mb-5">
                <?= esc($article['category']) ?>
            </span>

            <h1 class="text-2xl md:text-3xl lg:text-5xl font-black text-white leading-tight mb-6 tracking-tighter">
                <?= esc($article['title']) ?>
            </h1>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-slate-300 text-sm">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-teal-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span class="font-semibold"><?= esc($article['author']) ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-teal-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <time datetime="<?= esc($article['date_iso']) ?>"><?= esc($article['date']) ?></time>
                </div>
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-teal-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><?= esc($article['reading']) ?> baca</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured image -->
<section class="bg-white relative">
    <div class="max-w-5xl mx-auto px-6 md:px-12 -mt-16 lg:-mt-24 relative z-10">
        <figure class="rounded-2xl lg:rounded-3xl overflow-hidden border border-slate-200 shadow-2xl shadow-slate-300/50" data-aos="zoom-in">
            <img src="<?= base_url($article['image']) ?>"
                 alt="<?= esc($article['title']) ?>"
                 width="1200" height="800"
                 class="w-full h-auto object-cover aspect-[3/2]"
                 fetchpriority="high" decoding="async">
        </figure>
    </div>
</section>

<!-- Article body -->
<section class="py-12 lg:py-16 bg-white">
    <div class="max-w-3xl mx-auto px-6 md:px-12">
        <article class="prose-article" data-aos="fade-up">
            <?= $article['body'] ?>
        </article>

        <!-- Share + Back -->
        <?php
        $shareUrl   = urlencode(base_url('berita/' . $article['slug']));
        $shareTitle = urlencode($article['title']);
        ?>
        <div class="mt-12 lg:mt-16 pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <a href="<?= base_url('informasi') ?>" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-600 hover:text-emerald-800 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Informasi
            </a>

            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest mr-2">Bagikan</span>
                <a href="https://wa.me/?text=<?= $shareTitle ?>%20<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp"
                   class="w-9 h-9 rounded-full bg-lime-50 border border-lime-100 hover:bg-lime-500 hover:text-white hover:border-lime-500 text-lime-600 flex items-center justify-center transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook"
                   class="w-9 h-9 rounded-full bg-emerald-50 border border-emerald-100 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 text-emerald-600 flex items-center justify-center transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://twitter.com/intent/tweet?text=<?= $shareTitle ?>&url=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Bagikan ke X (Twitter)"
                   class="w-9 h-9 rounded-full bg-slate-50 border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-700 flex items-center justify-center transition-all">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Bagikan ke LinkedIn"
                   class="w-9 h-9 rounded-full bg-teal-50 border border-teal-100 hover:bg-teal-700 hover:text-white hover:border-teal-700 text-teal-700 flex items-center justify-center transition-all">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.063 2.063 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Related Articles -->
<?php if (!empty($related)) : ?>
<section class="py-14 lg:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="flex items-end justify-between mb-10" data-aos="fade-up">
            <div>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 mb-3 block">Berita Lainnya</span>
                <h2 class="text-2xl lg:text-4xl font-black text-slate-900 tracking-tighter">Bacaan Terkait</h2>
            </div>
            <a href="<?= base_url('informasi') ?>" class="hidden md:inline-flex items-center gap-2 text-sm font-bold text-emerald-600 hover:text-emerald-800">
                Lihat Semua
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($related as $rel) : ?>
                <a href="<?= base_url('berita/' . $rel['slug']) ?>" class="group block bg-white rounded-2xl overflow-hidden border border-slate-100 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-100/40 transition-all" data-aos="fade-up">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="<?= base_url($rel['image']) ?>" alt="<?= esc($rel['title']) ?>" width="800" height="500" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 lg:p-6">
                        <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest"><?= esc($rel['category']) ?></span>
                        <h3 class="mt-2 text-base lg:text-lg font-black text-slate-900 leading-snug tracking-tight line-clamp-2 group-hover:text-emerald-700 transition-colors">
                            <?= esc($rel['title']) ?>
                        </h3>
                        <p class="mt-2 text-sm text-slate-600 line-clamp-2 leading-relaxed"><?= esc($rel['excerpt']) ?></p>
                        <div class="mt-4 flex items-center justify-between text-[11px] text-slate-500 font-semibold">
                            <time datetime="<?= esc($rel['date_iso']) ?>"><?= esc($rel['date']) ?></time>
                            <span><?= esc($rel['reading']) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<style>
    .prose-article { color: #334155; font-size: 1.05rem; line-height: 1.85; }
    .prose-article > * + * { margin-top: 1.1em; }
    .prose-article h2 {
        font-size: 1.5rem; font-weight: 800; color: #0f172a;
        margin-top: 2.2em; margin-bottom: 0.6em; letter-spacing: -0.02em; line-height: 1.25;
    }
    .prose-article h3 {
        font-size: 1.2rem; font-weight: 700; color: #0f172a;
        margin-top: 1.8em; margin-bottom: 0.5em;
    }
    .prose-article p { margin: 0; }
    .prose-article strong { color: #0f172a; font-weight: 700; }
    .prose-article a { color: #0284c7; text-decoration: underline; text-underline-offset: 3px; }
    .prose-article a:hover { color: #065f46; }
    .prose-article ul, .prose-article ol { padding-left: 1.4em; }
    .prose-article ul { list-style: disc; }
    .prose-article ol { list-style: decimal; }
    .prose-article li + li { margin-top: 0.4em; }
    .prose-article blockquote {
        border-left: 4px solid #10b981; padding-left: 1.2em;
        font-style: italic; color: #475569;
    }
</style>

<?= $this->endSection() ?>
