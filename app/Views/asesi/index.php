<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-lime-700 pt-32 pb-32 overflow-hidden text-center">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-white/5 rounded-full -mt-96 blur-3xl"></div>
    <div class="absolute inset-0 -z-10 opacity-20">
        <img src="<?= base_url($lsp['images']['hero_bg']) ?>"
             alt="Latar halaman verifikasi sertifikat asesi LSP Energi Nusantara"
             width="1600" height="1052"
             class="w-full h-full object-cover"
             fetchpriority="high" decoding="async">
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <nav class="flex justify-center mb-8 text-sm text-white/70" aria-label="Breadcrumb">
            <a href="<?= base_url('/') ?>" class="hover:text-white transition">Beranda</a>
            <span class="mx-3 text-white/30">/</span>
            <span class="text-white font-medium">Verifikasi Sertifikat</span>
        </nav>

        <div data-aos="fade-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-white bg-white/10 border border-white/20 px-3 py-1.5 rounded-full mb-4">
                Sistem Verifikasi Resmi
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 leading-tight tracking-tight">
                Verifikasi <span class="font-serif italic text-amber-300">Sertifikat Asesi</span>
            </h1>
            <p class="text-base md:text-lg text-white/80 max-w-2xl mx-auto leading-relaxed">
                Pastikan keaslian dan validitas sertifikat kompetensi yang diterbitkan oleh
                <?= esc($lsp['name']) ?> melalui basis data resmi kami.
            </p>
        </div>
    </div>
</section>

<!-- Search Form Card -->
<section class="pb-20 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto -mt-20 relative z-20">

            <div class="bg-white rounded-[40px] p-8 md:p-12 shadow-2xl shadow-emerald-700/10 border border-emerald-100" data-aos="zoom-in" data-aos-delay="200">
                <div class="text-center mb-10">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-emerald-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 mb-2 tracking-tight">Masukkan Nomor Blanko</h2>
                    <p class="text-sm text-slate-500 italic">Validasi instan langsung dari database pusat</p>
                </div>

                <form action="<?= base_url('asesi/cari') ?>" method="POST" class="max-w-2xl mx-auto">
                    <?= csrf_field() ?>

                    <div class="relative group">
                        <div class="absolute inset-0 bg-emerald-500/10 rounded-2xl blur group-focus-within:bg-emerald-500/20 transition duration-500"></div>

                        <div class="relative flex flex-col md:flex-row gap-3">
                            <div class="relative flex-grow">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                    </svg>
                                </span>
                                <input type="text" name="q" required autofocus
                                    class="w-full pl-12 pr-4 py-5 bg-white border border-slate-200 rounded-2xl text-slate-700 font-bold tracking-widest placeholder:font-normal placeholder:tracking-normal focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition shadow-sm"
                                    placeholder="Contoh: 14491986 atau BNSP-LSPEN-000001/2026">
                            </div>
                            <button type="submit"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-5 px-10 rounded-2xl transition duration-300 shadow-xl shadow-emerald-600/20 flex items-center justify-center gap-2 transform hover:-translate-y-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-amber-300">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                                Cek Sertifikat
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-10 flex items-start gap-4 p-5 bg-emerald-50 rounded-2xl border border-emerald-100 max-w-2xl mx-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-500 mt-0.5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    <p class="text-xs text-emerald-700 leading-relaxed">
                        <span class="font-bold">Tips:</span> Nomor Blanko terletak di bagian sudut kanan atas Sertifikat Kompetensi Anda. Pastikan input nomor sesuai dengan yang tertera.
                    </p>
                </div>

                <!-- Sub-section -->
                <div class="container mx-auto px-4 text-center mt-12">
                    <div class="max-w-2xl mx-auto mb-10" data-aos="fade-up">
                        <h3 class="text-2xl md:text-3xl font-black text-slate-900 mb-4 tracking-tight">Sistem Verifikasi Terpadu</h3>
                        <p class="text-slate-500 text-sm md:text-base leading-relaxed">
                            Kami menjamin integritas data setiap asesi yang telah dinyatakan Kompeten (K).
                            Sistem verifikasi ini terhubung secara berkala dengan database LSP untuk memastikan
                            tidak ada pemalsuan dokumen sertifikat.
                        </p>
                    </div>

                    <div class="flex justify-center" data-aos="zoom-in" data-aos-delay="400">
                        <div class="inline-flex items-center bg-white px-6 md:px-8 py-5 rounded-full shadow-2xl shadow-slate-200/60 border border-slate-50 gap-6 group hover:shadow-emerald-500/10 transition-all duration-300 transform hover:-translate-y-1">
                            <div class="w-14 h-14 flex-shrink-0 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center group-hover:rotate-12 transition duration-500 shadow-inner">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 animate-pulse">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                </svg>
                            </div>
                            <div class="text-left">
                                <h6 class="font-black text-slate-800 text-lg leading-tight mb-1">Bantuan Admin</h6>
                                <a href="<?= base_url('informasi') ?>" class="text-sm text-emerald-600 font-bold hover:underline inline-flex items-center gap-2 group/link">
                                    Hubungi Sekarang
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3 group-hover/link:translate-x-1 transition-transform">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>
