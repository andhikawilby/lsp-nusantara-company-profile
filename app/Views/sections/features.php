<!-- Features Highlight Section -->
<section id="features" class="relative py-16 lg:py-20 bg-gradient-to-b from-emerald-50 via-white to-white overflow-hidden">
    <!-- Decorative glows -->
    <div class="absolute -top-20 left-1/4 w-72 h-72 bg-emerald-200/30 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-lime-100/40 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">

            <!-- Card 1: Sertifikasi Resmi BNSP -->
            <div class="relative bg-emerald-50/70 border border-emerald-100 rounded-2xl p-8 text-center transition-all duration-500 hover:bg-white hover:shadow-xl hover:shadow-emerald-100/60 hover:-translate-y-1 group" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute left-0 top-8 bottom-8 w-1 bg-gradient-to-b from-emerald-400 to-emerald-600 rounded-r-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-900 text-amber-400 shadow-lg shadow-emerald-900/20 mb-6 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8">
                        <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.498 4.49 4.49 0 013.497-1.306zm4.207 5.392a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                </div>

                <h3 class="text-xl lg:text-2xl font-black text-slate-900 mb-3 tracking-tight">Sertifikasi Resmi BNSP</h3>
                <p class="text-slate-600 text-sm lg:text-base leading-relaxed font-medium">
                    Sebagai <?= $lsp['type'] ?> berlisensi BNSP <span class="font-bold text-emerald-700"><?= $lsp['license_number'] ?></span>, kami menjamin proses asesmen yang valid, reliabel, dan terakreditasi penuh.
                </p>
            </div>

            <!-- Card 2: Akselerasi Karir -->
            <div class="relative bg-emerald-50/70 border border-emerald-100 rounded-2xl p-8 text-center transition-all duration-500 hover:bg-white hover:shadow-xl hover:shadow-emerald-100/60 hover:-translate-y-1 group" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute left-0 top-8 bottom-8 w-1 bg-gradient-to-b from-emerald-400 to-emerald-600 rounded-r-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-900 text-amber-400 shadow-lg shadow-emerald-900/20 mb-6 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8">
                        <path fill-rule="evenodd" d="M15.22 6.268a.75.75 0 01.968-.432l5.942 2.28a.75.75 0 01.431.97l-2.28 5.941a.75.75 0 11-1.4-.537l1.63-4.251-1.086.483a11.2 11.2 0 00-5.45 5.174.75.75 0 01-1.199.19L9 12.31l-6.22 6.22a.75.75 0 11-1.06-1.06l6.75-6.75a.75.75 0 011.06 0l3.606 3.605a12.694 12.694 0 015.68-4.973l1.086-.484-4.251-1.631a.75.75 0 01-.432-.97z" clip-rule="evenodd" />
                    </svg>
                </div>

                <h3 class="text-xl lg:text-2xl font-black text-slate-900 mb-3 tracking-tight">Akselerasi Karir Energi</h3>
                <p class="text-slate-600 text-sm lg:text-base leading-relaxed font-medium">
                    Sertifikat kami adalah akselerator menuju posisi strategis di sub-sektor <?= implode(', ', $lsp['sectors']) ?>, meningkatkan daya tawar Anda di pasar kerja kompetitif.
                </p>
            </div>

            <!-- Card 3: Ekosistem Industri -->
            <div class="relative bg-emerald-50/70 border border-emerald-100 rounded-2xl p-8 text-center transition-all duration-500 hover:bg-white hover:shadow-xl hover:shadow-emerald-100/60 hover:-translate-y-1 group" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute left-0 top-8 bottom-8 w-1 bg-gradient-to-b from-emerald-400 to-emerald-600 rounded-r-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-900 text-amber-400 shadow-lg shadow-emerald-900/20 mb-6 group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8">
                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM6.262 6.072a8.25 8.25 0 1010.562-.766 4.5 4.5 0 01-1.318 1.357L14.25 7.5l.165.33a.809.809 0 01-1.086 1.085l-.604-.302a1.125 1.125 0 00-1.298.21l-.132.131c-.439.44-.439 1.152 0 1.591l.296.296c.256.257.622.374.98.314l1.17-.195c.323-.054.654.036.905.245l1.33 1.108c.32.267.46.694.358 1.1a8.7 8.7 0 01-2.288 4.04l-.723.724a1.125 1.125 0 01-1.298.21l-.153-.076a1.125 1.125 0 01-.622-1.006v-1.089c0-.298-.119-.585-.33-.796l-1.347-1.347a1.125 1.125 0 01-.21-1.298L9.75 12l-1.64-1.64a6 6 0 01-1.676-3.257l-.172-1.03z" clip-rule="evenodd" />
                    </svg>
                </div>

                <h3 class="text-xl lg:text-2xl font-black text-slate-900 mb-3 tracking-tight">Ekosistem Industri Energi</h3>
                <p class="text-slate-600 text-sm lg:text-base leading-relaxed font-medium">
                    Bergabunglah dengan jaringan <span class="font-bold text-emerald-700"><?= count($tuks) ?> TUK</span> mitra dan <span class="font-bold text-emerald-700"><?= count($schemes) ?> skema</span> sertifikasi terakreditasi yang tersebar di Jabodetabek dan sekitarnya.
                </p>
            </div>

        </div>
    </div>
</section>
