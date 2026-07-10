<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Compact Hero -->
<section class="relative pt-24 lg:pt-32 pb-10 lg:pb-16 overflow-hidden bg-slate-900">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-900/40 to-slate-900"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.03) 1px, transparent 1px); background-size: 30px 30px;"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10 text-center">
        <div class="max-w-3xl mx-auto" data-aos="fade-up">
            <h1 class="text-3xl lg:text-5xl font-black text-white leading-tight mb-4 tracking-tighter">
                Pusat Informasi
            </h1>
            <p class="text-slate-400 text-sm lg:text-base font-medium max-w-xl mx-auto">
                Panduan lengkap alur sertifikasi, dokumen persyaratan, dan wawasan terbaru sektor energi dalam satu genggaman.
            </p>
        </div>
    </div>
</section>

<!-- Compact Content Layout -->
<section class="py-10 lg:py-16 bg-slate-50 relative">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10">
            
            <!-- Left: Info & Flow -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Certification Flow (Compact Horizontal) -->
                <div class="bg-white p-6 lg:p-8 rounded-[2rem] border border-slate-100 shadow-sm" data-aos="fade-up">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-black text-slate-900">Alur Sertifikasi</h3>
                        <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-600 text-[10px] font-black uppercase tracking-widest border border-teal-100">Step-by-Step</span>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <?php foreach($info['flow'] as $step): ?>
                        <div class="flex gap-4 p-4 rounded-2xl bg-slate-50 border border-transparent hover:border-teal-200 hover:bg-white hover:shadow-lg hover:shadow-teal-900/5 transition-all duration-300">
                            <div class="w-10 h-10 shrink-0 rounded-xl bg-teal-600 text-white flex items-center justify-center font-black text-sm">
                                <?= $step['step'] ?>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 mb-1"><?= $step['title'] ?></h4>
                                <p class="text-xs text-slate-500 leading-relaxed"><?= $step['description'] ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Requirements & Rights (Compact Grid) -->
                <div class="grid sm:grid-cols-2 gap-8">
                    <!-- Requirements -->
                    <div class="bg-white p-6 lg:p-8 rounded-[2rem] border border-slate-100 shadow-sm" data-aos="fade-up">
                        <h3 class="text-lg font-black text-slate-900 mb-6">Persyaratan</h3>
                        <div class="space-y-6">
                            <?php foreach($info['requirements'] as $category => $items): ?>
                            <div>
                                <h4 class="text-[10px] font-black uppercase tracking-widest text-teal-600 mb-3"><?= $category ?></h4>
                                <ul class="space-y-2">
                                    <?php foreach($items as $item): ?>
                                    <li class="flex items-start gap-2 text-xs text-slate-600 font-medium">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3.5 h-3.5 text-lime-500 mt-0.5 shrink-0">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        <?= $item ?>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Rights & Obligations (Compact) -->
                    <div class="space-y-6">
                        <div class="bg-slate-900 p-6 lg:p-8 rounded-[2rem] text-white" data-aos="fade-up">
                            <h3 class="text-base font-black mb-4">Hak Asesi</h3>
                            <ul class="space-y-2">
                                <?php foreach($info['rights_obligations']['rights'] as $right): ?>
                                <li class="flex items-start gap-2 text-[11px] text-slate-400 leading-relaxed">
                                    <span class="w-1.5 h-1.5 bg-teal-500 rounded-full mt-1.5 shrink-0"></span>
                                    <?= $right ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="bg-teal-600 p-6 lg:p-8 rounded-[2rem] text-white" data-aos="fade-up">
                            <h3 class="text-base font-black mb-4">Kewajiban</h3>
                            <ul class="space-y-2">
                                <?php foreach($info['rights_obligations']['obligations'] as $obligation): ?>
                                <li class="flex items-start gap-2 text-[11px] text-teal-100 leading-relaxed">
                                    <span class="w-1.5 h-1.5 bg-white rounded-full mt-1.5 shrink-0"></span>
                                    <?= $obligation ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Sidebar News & CTA -->
            <div class="lg:col-span-4 space-y-8">
                <!-- CTA Card -->
                <div class="p-8 rounded-[2rem] bg-gradient-to-br from-teal-600 to-teal-800 text-white shadow-xl shadow-teal-900/10" data-aos="fade-left">
                    <h3 class="text-xl font-black mb-4">Butuh Bantuan?</h3>
                    <p class="text-teal-100 text-xs leading-relaxed mb-6">
                        Konsultasikan kebutuhan sertifikasi Anda dengan tim ahli kami sekarang.
                    </p>
                    <a href="https://wa.me/<?= str_replace('-', '', $lsp['phone']['primary']) ?>" class="flex items-center justify-center gap-3 w-full py-3 rounded-xl bg-white text-teal-600 text-xs font-black uppercase tracking-widest hover:bg-teal-50 transition-all">
                        WhatsApp Admin
                    </a>
                </div>

                <!-- Latest News List (Compact) -->
                <div class="bg-white p-6 lg:p-8 rounded-[2rem] border border-slate-100 shadow-sm" data-aos="fade-left" data-aos-delay="100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-base font-black text-slate-900">Berita Terbaru</h3>
                        <a href="<?= base_url('berita') ?>" class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 hover:text-emerald-800 transition-colors inline-flex items-center gap-1">
                            Lihat Semua
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                    <div class="space-y-6">
                        <?php foreach($news as $article): ?>
                        <a href="<?= base_url('berita/' . $article['slug']) ?>" class="group flex gap-4 items-center">
                            <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden bg-slate-100">
                                <img src="<?= base_url($article['image']) ?>" alt="<?= esc($article['title']) ?>" width="800" height="533" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy" decoding="async">
                            </div>
                            <div>
                                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest"><?= esc($article['category']) ?></span>
                                <h4 class="text-xs font-bold text-slate-800 line-clamp-2 group-hover:text-emerald-700 transition-colors leading-snug mt-1">
                                    <?= esc($article['title']) ?>
                                </h4>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                    <a href="<?= base_url('berita') ?>" class="mt-5 w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl border border-emerald-200 text-emerald-700 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 text-[11px] font-black uppercase tracking-[0.2em] transition-all">
                        Lihat Semua Berita
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                <!-- Gallery Section (SEO Optimized) -->
                <div class="bg-white p-6 lg:p-8 rounded-[2rem] border border-slate-100 shadow-sm" data-aos="fade-left" data-aos-delay="200">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-base font-black text-slate-900">Gallery Kegiatan</h3>
                        <a href="<?= base_url('galeri') ?>" class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 hover:text-emerald-800 transition-colors inline-flex items-center gap-1">
                            Lihat Semua
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <?php foreach($gallery as $item): ?>
                        <button type="button"
                                data-gallery-trigger
                                data-image="<?= base_url($item['image']) ?>"
                                data-title="<?= esc($item['title'], 'attr') ?>"
                                data-desc="<?= esc($item['desc'], 'attr') ?>"
                                aria-label="<?= esc($item['title'], 'attr') ?>"
                                class="group relative aspect-square rounded-2xl overflow-hidden bg-slate-100 cursor-zoom-in focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['desc']) ?>" title="<?= esc($item['title']) ?>" width="800" height="800" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy" decoding="async">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                                <span class="text-[9px] text-white font-bold leading-tight text-left"><?= $item['title'] ?></span>
                            </div>
                            <!-- Zoom hint icon -->
                            <div class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/90 backdrop-blur text-slate-700 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
                                </svg>
                            </div>
                        </button>
                        <?php endforeach; ?>
                    </div>

                    <!-- Lihat Galeri Lengkap -->
                    <a href="<?= base_url('galeri') ?>" class="mt-5 w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl border border-emerald-200 text-emerald-700 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 text-[11px] font-black uppercase tracking-[0.2em] transition-all">
                        Lihat Galeri Lengkap
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <p class="text-[9px] text-slate-400 mt-4 leading-relaxed italic text-center">
                        Dokumentasi kegiatan asesmen, pelatihan, dan fasilitas TUK LSP Energi Nusantara.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<?= $this->include('partials/gallery_modal') ?>

<?= $this->endSection() ?>
