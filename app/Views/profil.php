<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Page Hero -->
<section class="relative pt-32 pb-16 bg-emerald-50 overflow-hidden">
    <div class="absolute inset-0 -z-10 overflow-hidden">
        <img src="<?= base_url($lsp['images']['detail_bg']) ?>"
             alt="Latar profil LSP Energi Nusantara — infrastruktur energi nasional"
             width="1600" height="1067"
             class="w-full h-full object-cover opacity-20"
             fetchpriority="high" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-50/95 via-emerald-50/70 to-emerald-50/30"></div>
    </div>
    <div class="absolute bottom-0 left-0 w-full h-16 bg-gradient-to-t from-white to-transparent"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6" data-aos="fade-down">
            <a href="<?= base_url() ?>" class="hover:text-emerald-600 transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <span class="text-emerald-600">Profil LSP</span>
        </div>

        <div data-aos="fade-up">
            <span class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.4em] text-lime-700 bg-lime-50 border border-lime-200 px-3 py-1.5 rounded-full mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-lime-500 animate-pulse"></span>
                <?= $lsp['license_number'] ?>
            </span>
            <h1 class="text-3xl lg:text-5xl font-black text-slate-900 tracking-tighter leading-tight mb-4">
                Profil <span class="text-emerald-600 italic font-serif serif-italic">LSP Energi</span> Nusantara
            </h1>
            <p class="text-slate-700 font-medium text-base lg:text-lg max-w-2xl leading-relaxed">
                <?= $lsp['tagline'] ?>
            </p>
        </div>
    </div>
</section>

<!-- Tentang Kami -->
<section class="py-14 bg-white relative overflow-hidden">
    <div class="absolute -top-32 right-0 w-[480px] h-[480px] bg-emerald-50/70 rounded-full blur-[140px] pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12">
        <div class="flex flex-col lg:flex-row items-center gap-12 mb-12">

            <!-- Photo Stack -->
            <div class="w-full lg:w-2/5 relative h-[260px] md:h-[300px] shrink-0" data-aos="zoom-in-right">
                <div class="absolute z-30 top-0 left-0 w-4/5 h-4/5 rounded-3xl overflow-hidden border-4 border-white shadow-2xl shadow-emerald-100 rotate-[-3deg] hover:rotate-0 transition-transform duration-500">
                    <img src="<?= base_url($lsp['images']['detail_pic1']) ?>" alt="Asesor LSP Energi Nusantara melakukan verifikasi lapangan kompetensi audit energi" width="800" height="532" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="absolute z-20 top-12 left-16 w-4/5 h-4/5 rounded-3xl overflow-hidden border-4 border-white shadow-xl rotate-[5deg] opacity-80">
                    <img src="<?= base_url($lsp['images']['detail_pic2']) ?>" alt="Panel surya — sertifikasi kompetensi energi terbarukan BNSP LSP Energi Nusantara" width="800" height="533" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="absolute z-10 top-24 left-24 w-4/5 h-4/5 rounded-3xl overflow-hidden border-4 border-white shadow-lg rotate-[12deg] opacity-60">
                    <img src="<?= base_url($lsp['images']['detail_pic3']) ?>" alt="Tim asesor LSP Energi Nusantara dalam pelaksanaan asesmen kompetensi BNSP" width="800" height="534" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
            </div>

            <!-- Text Content -->
            <div class="w-full lg:w-3/5" data-aos="fade-left">
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 mb-3 block">Tentang Kami</span>
                <h2 class="text-2xl lg:text-4xl font-black text-slate-900 tracking-tighter leading-tight mb-4">
                    Mendorong Standar Kompetensi<br>
                    <span class="text-emerald-500 italic font-serif serif-italic">Energi Nasional</span>
                </h2>
                <p class="text-slate-700 font-medium leading-relaxed mb-8">
                    <?= $lsp['name'] ?> adalah Lembaga Sertifikasi Profesi Pihak Ketiga (LSP-P3) berlisensi resmi BNSP yang berkomitmen menghadirkan sistem asesmen yang <span class="text-emerald-600 font-black">valid, reliabel,</span> dan objektif. Kami hadir untuk meningkatkan kualitas dan daya saing tenaga kerja di sektor energi Indonesia.
                </p>

                <!-- Quick Stats -->
                <div class="flex items-center gap-8 pt-6 border-t border-emerald-50">
                    <div>
                        <p class="text-3xl font-black text-slate-900 leading-none"><?= $asesor_count ?>+</p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mt-1">Asesor Aktif</p>
                    </div>
                    <div class="w-px h-10 bg-emerald-100"></div>
                    <div>
                        <p class="text-3xl font-black text-slate-900 leading-none"><?= $scheme_count ?></p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mt-1">Skema Sertifikasi</p>
                    </div>
                    <div class="w-px h-10 bg-emerald-100"></div>
                    <div>
                        <p class="text-3xl font-black text-slate-900 leading-none"><?= $tuk_count ?></p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mt-1">Tempat Uji Kompetensi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi -->
<section class="py-14 bg-emerald-50">
    <div class="container mx-auto px-6 lg:px-12">

        <div class="text-center mb-10" data-aos="fade-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-full mb-4">
                Landasan Organisasi
            </span>
            <h2 class="text-2xl lg:text-4xl font-black text-slate-900 tracking-tighter">Visi & Misi</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Visi -->
            <div class="bg-white rounded-2xl p-8 border border-emerald-100 shadow-sm" data-aos="fade-right">
                <div class="w-12 h-12 bg-emerald-500 rounded-xl flex items-center justify-center mb-5 shadow-lg shadow-emerald-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-black text-slate-900 mb-4 tracking-tight">Visi</h3>
                <p class="text-slate-700 font-medium leading-relaxed"><?= $lsp['visi'] ?></p>
            </div>

            <!-- Misi -->
            <div class="bg-white rounded-2xl p-8 border border-emerald-100 shadow-sm" data-aos="fade-left">
                <div class="w-12 h-12 bg-lime-500 rounded-xl flex items-center justify-center mb-5 shadow-lg shadow-lime-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-black text-slate-900 mb-4 tracking-tight">Misi</h3>
                <ul class="space-y-3">
                    <?php foreach ($lsp['misi'] as $point): ?>
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-lime-50 border border-lime-200 flex items-center justify-center shrink-0 mt-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3 text-lime-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>
                        <span class="text-slate-700 font-medium leading-relaxed text-sm"><?= $point ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Data Kelembagaan -->
<section class="py-14 bg-white">
    <div class="container mx-auto px-6 lg:px-12">

        <div class="text-center mb-10" data-aos="fade-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-full mb-4">
                Legalitas & Informasi Resmi
            </span>
            <h2 class="text-2xl lg:text-4xl font-black text-slate-900 tracking-tighter">Data Kelembagaan</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Jenis LSP -->
            <div class="group flex items-start gap-4 p-5 rounded-2xl border border-emerald-100 bg-emerald-50/40 hover:border-emerald-300 hover:bg-emerald-50 transition-all duration-300" data-aos="fade-up">
                <div class="flex-none w-11 h-11 rounded-xl bg-white border border-emerald-100 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-300 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 c-.035.505-.054 1.015-.054 1.528 0 5.103 3.32 9.435 7.94 10.933a12.47 12.47 0 006.365-1.126 11.934 11.934 0 003.116-2.522 12.012 12.012 0 001.977-4.757c.04-.366.066-.734.078-1.104.013-.396.02-.793.02-1.192 0-.513-.02-1.023-.059-1.527A11.959 11.959 0 0112 2.25c-3.269 0-6.256 1.31-8.437 3.441z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Jenis Lembaga</p>
                    <p class="text-slate-900 font-extrabold text-sm leading-snug"><?= $lsp['type'] ?></p>
                </div>
            </div>

            <!-- Nomor Lisensi -->
            <div class="group flex items-start gap-4 p-5 rounded-2xl border border-lime-100 bg-lime-50/40 hover:border-lime-300 hover:bg-lime-50 transition-all duration-300" data-aos="fade-up" data-aos-delay="50">
                <div class="flex-none w-11 h-11 rounded-xl bg-white border border-lime-100 flex items-center justify-center text-lime-600 group-hover:bg-lime-600 group-hover:text-white group-hover:border-lime-600 transition-all duration-300 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-lime-600 mb-1">Nomor Lisensi</p>
                    <p class="text-slate-900 font-extrabold text-sm font-mono leading-snug"><?= $lsp['license_number'] ?></p>
                </div>
            </div>

            <!-- Nomor SK -->
            <div class="group flex items-start gap-4 p-5 rounded-2xl border border-lime-100 bg-lime-50/40 hover:border-lime-300 hover:bg-lime-50 transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="flex-none w-11 h-11 rounded-xl bg-white border border-lime-100 flex items-center justify-center text-lime-600 group-hover:bg-lime-600 group-hover:text-white group-hover:border-lime-600 transition-all duration-300 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-lime-600 mb-1">Nomor SK BNSP</p>
                    <p class="text-slate-900 font-extrabold text-sm font-mono leading-snug"><?= $lsp['sk_number'] ?></p>
                </div>
            </div>

            <!-- Fokus Sektor -->
            <div class="group flex items-start gap-4 p-5 rounded-2xl border border-emerald-100 bg-emerald-50/40 hover:border-emerald-300 hover:bg-emerald-50 transition-all duration-300" data-aos="fade-up" data-aos-delay="150">
                <div class="flex-none w-11 h-11 rounded-xl bg-white border border-emerald-100 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-300 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Fokus Sektor</p>
                    <div class="flex flex-wrap gap-1.5">
                        <?php foreach ($lsp['sectors'] as $sector): ?>
                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-1 bg-emerald-100 text-emerald-700 rounded-lg border border-emerald-200"><?= $sector ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Tahun Berdiri -->
            <div class="group flex items-start gap-4 p-5 rounded-2xl border border-emerald-100 bg-emerald-50/40 hover:border-emerald-300 hover:bg-emerald-50 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="flex-none w-11 h-11 rounded-xl bg-white border border-emerald-100 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-300 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Tahun Berdiri</p>
                    <p class="text-slate-900 font-extrabold text-sm leading-snug"><?= $lsp['established'] ?></p>
                </div>
            </div>

            <!-- Wilayah -->
            <div class="group flex items-start gap-4 p-5 rounded-2xl border border-emerald-100 bg-emerald-50/40 hover:border-emerald-300 hover:bg-emerald-50 transition-all duration-300" data-aos="fade-up" data-aos-delay="250">
                <div class="flex-none w-11 h-11 rounded-xl bg-white border border-emerald-100 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-300 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Wilayah Operasi</p>
                    <p class="text-slate-900 font-extrabold text-sm leading-snug">Seluruh Indonesia</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Hubungi Kami -->
<section class="py-14 bg-emerald-50">
    <div class="container mx-auto px-6 lg:px-12">

        <div class="text-center mb-10" data-aos="fade-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-full mb-4">
                Informasi Kontak
            </span>
            <h2 class="text-2xl lg:text-4xl font-black text-slate-900 tracking-tighter">Hubungi Kami</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Alamat -->
            <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm flex flex-col gap-4" data-aos="fade-up">
                <div class="w-12 h-12 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-center text-emerald-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Alamat Kantor</p>
                    <p class="text-slate-800 font-semibold text-sm leading-relaxed"><?= $lsp['address'] ?></p>
                </div>
            </div>

            <!-- Email -->
            <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm flex flex-col gap-4" data-aos="fade-up" data-aos-delay="100">
                <div class="w-12 h-12 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-center text-emerald-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Email Resmi</p>
                    <a href="mailto:<?= $lsp['email'] ?>" class="text-emerald-600 font-extrabold text-sm hover:text-emerald-700 transition-colors break-all">
                        <?= $lsp['email'] ?>
                    </a>
                </div>
            </div>

            <!-- Telepon -->
            <div class="bg-white rounded-2xl p-6 border border-emerald-100 shadow-sm flex flex-col gap-4" data-aos="fade-up" data-aos-delay="200">
                <div class="w-12 h-12 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-center text-emerald-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Nomor Telepon</p>
                    <a href="tel:<?= str_replace('-', '', $lsp['phone']['primary']) ?>" class="block text-slate-900 font-extrabold text-sm hover:text-emerald-600 transition-colors">
                        <?= $lsp['phone']['primary'] ?>
                    </a>
                    <a href="tel:<?= str_replace('-', '', $lsp['phone']['secondary']) ?>" class="block text-slate-600 font-semibold text-sm mt-1 hover:text-emerald-600 transition-colors">
                        <?= $lsp['phone']['secondary'] ?>
                    </a>
                </div>
            </div>

        </div>

        <!-- Back Button -->
        <div class="mt-10" data-aos="fade-up">
            <a href="<?= base_url() ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-emerald-200 text-emerald-700 font-bold text-sm rounded-full hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>

    </div>
</section>

<style>
    .serif-italic {
        font-family: 'Times New Roman', Times, serif;
    }
</style>

<?= $this->endSection() ?>
