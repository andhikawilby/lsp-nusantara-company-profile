<!-- Legalitas Section -->
<section id="legalitas" class="relative py-20 lg:py-24 bg-gradient-to-br from-emerald-900 via-emerald-800 to-slate-900 overflow-hidden">
    <!-- Decorative pattern -->
    <div class="absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-emerald-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-lime-400/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <!-- Section Header -->
        <div class="text-center mb-12 lg:mb-16" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-emerald-100 text-[10px] lg:text-xs font-bold uppercase tracking-[0.3em] mb-5 backdrop-blur-sm">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-lime-300">
                    <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 00-1.032 0 11.209 11.209 0 01-7.877 3.08.75.75 0 00-.722.515A12.74 12.74 0 002.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.75.75 0 00.374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 00-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08z" clip-rule="evenodd" />
                </svg>
                Legalitas Resmi
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-white tracking-tight">
                Legalitas <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-200 to-white"><?= $lsp['name'] ?></span>
            </h2>
            <p class="mt-4 text-emerald-100/80 text-sm lg:text-base max-w-2xl mx-auto font-medium">
                Beroperasi sesuai regulasi dengan dokumen legal yang lengkap dan terverifikasi oleh otoritas resmi.
            </p>
        </div>

        <!-- Legalitas Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6 max-w-6xl mx-auto">
            <?php foreach ($lsp['legalitas'] as $i => $item) : ?>
                <div class="relative bg-emerald-100/90 backdrop-blur-sm rounded-2xl p-6 lg:p-7 flex items-center gap-5 group hover:bg-white transition-all duration-500 hover:-translate-y-1 hover:shadow-2xl hover:shadow-emerald-950/40 overflow-hidden"
                     data-aos="fade-up" data-aos-delay="<?= 100 + ($i * 100) ?>">

                    <!-- Accent line -->
                    <div class="absolute left-0 top-6 bottom-6 w-1 bg-gradient-to-b from-emerald-600 to-emerald-800 rounded-r-full"></div>

                    <!-- Text Content -->
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base lg:text-xl font-black uppercase text-emerald-950 tracking-tight leading-tight">
                            <?= $item['title'] ?>
                        </h3>
                        <p class="mt-2 text-[11px] lg:text-xs text-slate-700 font-semibold tracking-wide">
                            <span class="uppercase text-slate-500"><?= $item['label'] ?>:</span>
                            <span class="text-emerald-900 font-bold"><?= $item['value'] ?></span>
                        </p>
                    </div>

                    <!-- Certificate Icon -->
                    <div class="flex-none relative w-20 h-24 lg:w-24 lg:h-28 transform rotate-6 group-hover:rotate-0 transition-transform duration-500">
                        <!-- Paper -->
                        <div class="absolute inset-0 bg-white rounded-md shadow-lg border border-slate-200 overflow-hidden">
                            <!-- Top stripe -->
                            <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-emerald-700 via-emerald-500 to-emerald-700"></div>
                            <!-- Logo placeholder -->
                            <div class="absolute top-3 left-1/2 -translate-x-1/2 w-5 h-5 lg:w-6 lg:h-6 rounded-full bg-gradient-to-br from-amber-300 to-amber-500 border border-amber-600/40 shadow-inner"></div>
                            <!-- Text lines -->
                            <div class="absolute top-10 left-2 right-2 space-y-1">
                                <div class="h-[2px] bg-slate-300 rounded w-full"></div>
                                <div class="h-[2px] bg-slate-300 rounded w-3/4 mx-auto"></div>
                                <div class="h-[2px] bg-slate-300 rounded w-5/6"></div>
                                <div class="h-[2px] bg-slate-300 rounded w-2/3"></div>
                            </div>
                            <!-- Stamp -->
                            <div class="absolute bottom-2 right-2 w-5 h-5 lg:w-6 lg:h-6 rounded-full border-2 border-rose-500/70 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-2.5 h-2.5 lg:w-3 lg:h-3 text-rose-500/70">
                                    <path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 01.208 1.04l-9 13.5a.75.75 0 01-1.154.114l-6-6a.75.75 0 011.06-1.06l5.353 5.353 8.493-12.74a.75.75 0 011.04-.207z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        <!-- Frame border (dark mat) -->
                        <div class="absolute -inset-1 border-2 border-slate-900/80 rounded-md -z-10 shadow-xl"></div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
