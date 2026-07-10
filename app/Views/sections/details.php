<!-- Data Detail Section -->
<section id="details" class="pt-14 pb-16 lg:pb-20 bg-white relative overflow-hidden">
    <!-- Background Image with Parallax -->
    <div id="details-bg" class="absolute inset-0 z-0 opacity-25 pointer-events-none will-change-transform" style="transform: scale(1.3);">
        <img src="<?= base_url($lsp['images']['detail_bg']) ?>"
             alt="Infrastruktur energi nasional — latar standar kompetensi LSP Energi Nusantara"
             class="w-full h-full object-cover"
             width="1920" height="1280"
             loading="lazy" decoding="async">
    </div>

    <!-- Light Overlays -->
    <div class="absolute inset-0 z-[1] bg-gradient-to-b from-white via-transparent to-white"></div>

    <!-- Subtle sky glow -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-100/60 rounded-full blur-[120px] z-[2]"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-emerald-100/40 rounded-full blur-[100px] z-[2]"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <!-- Header: Split Layout with Photo Stack -->
        <div class="flex flex-col lg:flex-row items-center gap-10 mb-14">

            <!-- Left: Artistic Photo Stack -->
            <div class="w-full lg:w-2/5 relative h-[360px] md:h-[400px] lg:h-[440px] py-4" data-aos="zoom-in-right">
                <!-- Main Image -->
                <div class="absolute z-30 top-0 left-0 w-[70%] h-[70%] rounded-3xl overflow-hidden border-4 border-white shadow-2xl shadow-emerald-100 rotate-[-3deg] hover:rotate-0 transition-transform duration-500">
                    <img src="<?= base_url($lsp['images']['detail_pic1']) ?>" alt="Asesor LSP Energi Nusantara melakukan verifikasi lapangan kompetensi audit energi" class="w-full h-full object-cover" width="800" height="532" loading="lazy" decoding="async">
                </div>
                <!-- Second Image -->
                <div class="absolute z-20 top-[15%] left-[15%] w-[70%] h-[70%] rounded-3xl overflow-hidden border-4 border-white shadow-xl rotate-[5deg] opacity-90">
                    <img src="<?= base_url($lsp['images']['detail_pic2']) ?>" alt="Panel surya — sertifikasi kompetensi energi terbarukan BNSP LSP Energi Nusantara" class="w-full h-full object-cover" width="800" height="533" loading="lazy" decoding="async">
                </div>
                <!-- Third Image -->
                <div class="absolute z-10 bottom-0 right-0 w-[70%] h-[70%] rounded-3xl overflow-hidden border-4 border-white shadow-lg rotate-[12deg] opacity-70">
                    <img src="<?= base_url($lsp['images']['detail_pic3']) ?>" alt="Tim asesor LSP Energi Nusantara dalam pelaksanaan asesmen kompetensi BNSP" class="w-full h-full object-cover" width="800" height="534" loading="lazy" decoding="async">
                </div>
            </div>

            <!-- Right: Text Content -->
            <div class="w-full lg:w-3/5" data-aos="fade-left">
                <h2 class="text-xs lg:text-sm font-black uppercase tracking-[0.4em] text-emerald-600 mb-5">Kenapa LSP Energi Nusantara</h2>
                <h3 class="text-2xl lg:text-4xl font-black text-slate-900 leading-tight mb-4 tracking-tighter">
                    Membangun Standar Keunggulan di <br>
                    <span class="text-emerald-500 italic font-serif serif-italic">Sektor Energi</span> Nasional
                </h3>
                <p class="text-slate-800 text-lg leading-relaxed font-medium">
                    Sebagai Lembaga Sertifikasi Profesi Pihak Ketiga (LSP-P3), kami menghadirkan sistem asesmen yang <span class="text-emerald-600 font-black">valid, reliabel,</span> dan terakreditasi penuh oleh BNSP untuk memastikan kualitas tenaga kerja nasional.
                </p>
            </div>
        </div>

        <!-- Grid: Info Items -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-8 gap-x-10">

            <!-- Item 1: Jenis Lisensi -->
            <div class="flex items-start gap-4 group" data-aos="fade-up">
                <div class="flex-none w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-500 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6.119c-.035.505-.054 1.015-.054 1.528 0 5.103 3.32 9.435 7.94 10.933a12.47 12.47 0 006.365-1.126 11.934 11.934 0 003.116-2.522 12.012 12.012 0 001.977-4.757c.04-.366.066-.734.078-1.104.013-.396.02-.793.02-1.192 0-.513-.02-1.023-.059-1.527a11.959 11.959 0 01-8.193-4.405zm0 0V22.5" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-slate-900 font-extrabold mb-1 tracking-tight">Jenis Lisensi</h4>
                    <p class="text-slate-700 text-sm leading-snug font-semibold"><?= $lsp['type'] ?></p>
                </div>
            </div>

            <!-- Item 2: Nomor Lisensi -->
            <div class="flex items-start gap-4 group" data-aos="fade-up" data-aos-delay="100">
                <div class="flex-none w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-500 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-slate-900 font-extrabold mb-1 tracking-tight">Nomor Lisensi</h4>
                    <p class="text-slate-700 text-sm leading-snug font-semibold"><?= $lsp['license_number'] ?></p>
                </div>
            </div>

            <!-- Item 3: Fokus Sektor -->
            <div class="flex items-start gap-4 group" data-aos="fade-up" data-aos-delay="200">
                <div class="flex-none w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-500 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-slate-900 font-extrabold mb-1 tracking-tight">Fokus Sektor</h4>
                    <p class="text-slate-700 text-sm leading-snug font-semibold">Sub-sektor Energi Nusantara</p>
                </div>
            </div>

            <!-- Item 4: Email Resmi -->
            <div class="flex items-start gap-4 group" data-aos="fade-up" data-aos-delay="300">
                <div class="flex-none w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-500 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-slate-900 font-extrabold mb-1 tracking-tight">Email Resmi</h4>
                    <p class="text-slate-700 text-sm leading-snug font-semibold"><?= $lsp['email'] ?></p>
                </div>
            </div>

            <!-- Item 5: Hotline -->
            <div class="flex items-start gap-4 group" data-aos="fade-up" data-aos-delay="400">
                <div class="flex-none w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-500 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-slate-900 font-extrabold mb-1 tracking-tight">Hotline</h4>
                    <p class="text-slate-700 text-sm leading-snug font-semibold"><?= $lsp['phone']['primary'] ?></p>
                </div>
            </div>

            <!-- Item 6: Kantor Pusat -->
            <div class="flex items-start gap-4 group" data-aos="fade-up" data-aos-delay="500">
                <div class="flex-none w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-500 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-slate-900 font-extrabold mb-1 tracking-tight">Kantor Pusat</h4>
                    <p class="text-slate-700 text-sm leading-snug font-semibold">Jakarta Selatan, Indonesia</p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    .serif-italic {
        font-family: 'Times New Roman', Times, serif;
    }
</style>
