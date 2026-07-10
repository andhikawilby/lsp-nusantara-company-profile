<!-- Schemes Section -->
<section id="schemes" class="pt-16 pb-16 bg-gradient-to-b from-emerald-50 via-white to-emerald-50 relative overflow-hidden">
    <!-- Ambient Background Glow -->
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-emerald-200/50 rounded-full blur-[120px]"></div>
    <div class="absolute top-0 left-0 w-96 h-96 bg-emerald-100/80 rounded-full blur-[120px]"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <!-- Header -->
        <div class="max-w-3xl mb-10" data-aos="fade-up">
            <h2 class="text-xs lg:text-sm font-black uppercase tracking-[0.4em] text-emerald-600 mb-3">Program Sertifikasi</h2>
            <h3 class="text-2xl lg:text-4xl font-black text-slate-900 leading-tight mb-4 tracking-tighter">
                Skema Sertifikasi <span class="text-emerald-500 italic font-serif serif-italic">&</span> Unit Kompetensi
            </h3>
            <p class="text-slate-700 text-lg font-medium leading-relaxed">
                Daftar skema sertifikasi yang tersedia di LSP Energi Nusantara, dirancang sesuai dengan standar Standar Kompetensi Kerja Nasional Indonesia (SKKNI).
            </p>
        </div>

        <?php
        // Helper: render satu kartu skema (dipakai di Swiper & Grid)
        // Style sinkron dengan halaman /skema (skema_index.php)
        $renderSchemeCard = function($scheme) {
            ob_start(); ?>
            <article class="group relative flex flex-col h-full p-6 rounded-2xl bg-gradient-to-br from-white to-emerald-50/40 border border-emerald-200/60 shadow-lg shadow-emerald-100/60 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-200/70 lg:hover:-translate-y-1 transition-all duration-500" data-aos="fade-up">

                <!-- Header: type pill + code -->
                <div class="flex items-start justify-between gap-3 mb-4">
                    <span class="text-[10px] font-black uppercase tracking-[0.25em] text-emerald-700 bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-full">
                        <?= esc($scheme['type']) ?>
                    </span>
                    <span class="text-[10px] text-slate-400 font-mono tracking-tight">
                        <?= esc($scheme['code']) ?>
                    </span>
                </div>

                <!-- Title -->
                <h3 class="text-lg lg:text-xl font-black text-slate-900 leading-snug mb-3 tracking-tight group-hover:text-emerald-700 transition-colors">
                    <?= esc($scheme['name']) ?>
                </h3>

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
            <?php
            return ob_get_clean();
        };

        $totalSchemes    = count($schemes);
        $featuredLimit   = 6;
        $featuredSchemes = array_slice($schemes, 0, $featuredLimit);
        $hasMoreSchemes  = $totalSchemes > $featuredLimit;
        ?>

        <!-- Mobile / Tablet: Swiper -->
        <div class="lg:hidden">
            <div class="swiper schemesSwiper overflow-visible">
                <div class="swiper-wrapper">
                    <?php foreach($featuredSchemes as $scheme): ?>
                    <div class="swiper-slide h-auto">
                        <?= $renderSchemeCard($scheme) ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <div class="swiper-pagination !-bottom-12"></div>
            </div>
        </div>

        <!-- Desktop: Pure Grid -->
        <div class="hidden lg:grid lg:grid-cols-3 lg:gap-6 max-w-6xl mx-auto">
            <?php foreach($featuredSchemes as $scheme): ?>
                <?= $renderSchemeCard($scheme) ?>
            <?php endforeach; ?>
        </div>

        <!-- CTA: Lihat Semua Skema -->
        <div class="mt-14 lg:mt-16 flex flex-col items-center gap-3 text-center" data-aos="fade-up">
            <?php if ($hasMoreSchemes): ?>
                <p class="text-slate-600 text-sm font-medium">
                    Menampilkan <?= count($featuredSchemes) ?> dari <?= $totalSchemes ?> skema sertifikasi yang tersedia.
                </p>
            <?php endif; ?>
            <a href="<?= base_url('skema') ?>"
               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-emerald-600 text-white font-bold text-sm tracking-wide hover:bg-emerald-700 shadow-lg shadow-emerald-200 hover:shadow-xl hover:shadow-emerald-300/60 transition-all">
                Lihat Semua Skema
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Swiper Initialization -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".schemesSwiper", {
            slidesPerView: 1.15,
            spaceBetween: 20,
            grabCursor: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2.2,
                    spaceBetween: 30,
                }
            }
        });
    });
</script>

<style>
    .swiper-pagination-bullet {
        background: #94a3b8 !important;
        opacity: 0.5;
    }
    .swiper-pagination-bullet-active {
        background: #10b981 !important;
        opacity: 1;
        width: 24px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .serif-italic {
        font-family: 'Times New Roman', Times, serif;
    }
</style>
