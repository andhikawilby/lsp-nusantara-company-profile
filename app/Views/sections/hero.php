<section id="hero" class="relative min-h-[100dvh] flex flex-col">
    <!-- Background Image Layer -->
    <div class="absolute inset-0 -z-10 bg-emerald-50 overflow-hidden">
        <img id="hero-bg"
             src="<?= base_url($lsp['images']['hero_bg']) ?>"
             alt="Panel surya bersih dengan latar langit cerah — sertifikasi kompetensi energi terbarukan LSP Energi Nusantara"
             class="w-full h-full object-cover opacity-70 will-change-transform"
             style="transform: scale(1.3);"
             width="1600" height="1052"
             fetchpriority="high"
             decoding="async">
        <!-- Light overlay so text stays readable -->
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-50/95 via-emerald-50/30 to-transparent"></div>
    </div>

    <!-- Navbar Spacer -->
    <div class="h-20 lg:h-24 w-full flex-none"></div>

    <!-- Hero Content Container -->
    <div class="flex-grow flex items-center py-4 lg:py-0 pb-20 relative z-30">
        <div class="container mx-auto px-6 md:px-12">
            <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-16">

                <!-- Text Content -->
                <div class="w-full lg:w-3/5 text-center lg:text-left">
                    <!-- Professional Badge -->
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/80 border border-lime-200 text-slate-700 mb-6 shadow-sm backdrop-blur-sm" data-aos="fade-down" data-aos-delay="100">
                        <span class="w-2 h-2 rounded-full bg-lime-500 shadow-[0_0_8px_rgba(16,185,129,0.6)] animate-pulse"></span>
                        <span class="text-[10px] lg:text-xs font-bold uppercase tracking-widest"><?= $lsp['license_number'] ?></span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl md:text-5xl lg:text-6xl font-black text-slate-900 leading-[1.1] mb-6 tracking-tighter" data-aos="fade-right" data-aos-delay="200">
                        Akselerasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-700 via-emerald-600 to-emerald-500">Kompetensi</span> <br class="hidden lg:block">
                        <span class="text-emerald-600 italic font-serif serif-italic">Energi</span> Nusantara
                    </h1>

                    <p class="text-sm md:text-lg text-slate-700 mb-8 max-w-2xl leading-relaxed font-medium" data-aos="fade-right" data-aos-delay="300">
                        <?= $lsp['hero_subtitle'] ?> Membangun standar keunggulan profesional melalui sertifikasi terakreditasi untuk masa depan energi berkelanjutan.
                    </p>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4" data-aos="fade-up" data-aos-delay="300">
                        <a href="<?= base_url('skema') ?>" class="px-8 py-3.5 bg-emerald-500 text-white font-bold rounded-full transition-all duration-300 hover:bg-emerald-600 shadow-lg shadow-emerald-200 flex items-center gap-2">
                            Jelajahi Skema
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="<?= base_url('profil') ?>" class="px-8 py-3.5 bg-white text-slate-700 font-bold rounded-full border border-emerald-200 hover:bg-emerald-50 hover:border-emerald-400 transition-all shadow-sm">
                            Profil
                        </a>
                    </div>
                </div>

                <!-- Visual Section -->
                <div class="w-full lg:w-2/5 relative hidden md:block">
                    <div class="relative z-10">
                        <div id="hero-img-wrap" class="rounded-3xl overflow-hidden border border-emerald-200 shadow-2xl shadow-emerald-100 relative group">
                            <img src="<?= base_url($lsp['images']['hero_pic']) ?>"
                                 alt="Tim profesional LSP Energi Nusantara berkolaborasi dalam asesmen kompetensi BNSP sektor energi"
                                 class="w-full aspect-video lg:aspect-[4/5] object-cover max-h-[30vh] lg:max-h-[50vh] transition-transform duration-1000 group-hover:scale-110"
                                 width="1000" height="667"
                                 decoding="async">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/20 via-transparent to-transparent"></div>
                        </div>

                        <!-- Stat Card -->
                        <div class="absolute -bottom-4 -left-6 p-4 bg-white/90 backdrop-blur-xl border border-lime-100 rounded-2xl shadow-xl shadow-lime-100/50 hidden lg:block">
                            <p class="text-lime-600 font-black text-xl leading-none flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                    <path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 01.208 1.04l-9 13.5a.75.75 0 01-1.154.114l-6-6a.75.75 0 011.06-1.06l5.353 5.353 8.493-12.74a.75.75 0 011.04-.207z" clip-rule="evenodd" />
                                </svg>
                                100%
                            </p>
                            <p class="text-slate-500 text-[8px] uppercase tracking-wider font-bold mt-1">Validasi BNSP</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Transition Bridge to next section -->
    <div class="absolute bottom-0 left-0 w-full h-40 z-20 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-t from-emerald-50 via-emerald-50/40 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-full h-[1px] bg-emerald-200/50">
            <div class="absolute top-0 left-0 w-1/2 h-full bg-gradient-to-r from-transparent via-emerald-400/40 to-transparent animate-pulse"></div>
        </div>
    </div>

    <!-- Floating Licensing Badge -->
    <div class="absolute -bottom-5 left-1/2 -translate-x-1/2 z-30" data-aos="zoom-in" data-aos-delay="600">
        <div class="px-8 py-3 rounded-full bg-white/90 backdrop-blur-2xl border border-lime-200 flex items-center gap-4 shadow-lg shadow-lime-100/60 group hover:border-lime-400 transition-all duration-700">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-lime-600">
                    <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.498 4.49 4.49 0 013.497-1.306zm4.207 5.392a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                </svg>
                <span class="text-[9px] md:text-[10px] font-black uppercase tracking-[0.3em] text-slate-500">Lisensi BNSP</span>
            </div>
            <div class="w-[1px] h-3 bg-lime-200"></div>
            <span class="text-[9px] md:text-[10px] font-black uppercase tracking-[0.3em] text-slate-800"><?= $lsp['license_number'] ?></span>
        </div>
    </div>
</section>

<style>
    @keyframes reveal-image {
        0% {
            -webkit-clip-path: inset(100% 0 0 100% round 1.5rem);
            clip-path: inset(100% 0 0 100% round 1.5rem);
            opacity: 0;
        }
        100% {
            -webkit-clip-path: inset(0 0 0 0 round 1.5rem);
            clip-path: inset(0 0 0 0 round 1.5rem);
            opacity: 1;
        }
    }
    .animate-reveal-image {
        -webkit-animation: reveal-image 1.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        animation: reveal-image 1.8s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .serif-italic {
        font-family: 'Times New Roman', Times, serif;
    }
</style>

<script>
    (function () {
        var el = document.getElementById('hero-img-wrap');
        if (!el) return;
        var done = false;
        function lock() {
            if (done) return;
            done = true;
            el.style.webkitClipPath = 'inset(0 0 0 0 round 1.5rem)';
            el.style.clipPath = 'inset(0 0 0 0 round 1.5rem)';
            el.style.opacity = '1';
            el.classList.remove('animate-reveal-image');
        }
        el.classList.add('animate-reveal-image');
        el.addEventListener('animationend', lock, { once: true });
        setTimeout(lock, 2000);
    })();
</script>
