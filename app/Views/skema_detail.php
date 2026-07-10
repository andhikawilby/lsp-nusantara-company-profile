<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="relative pt-28 lg:pt-36 pb-16 lg:pb-24 overflow-hidden bg-slate-900">
    <!-- Background Effects -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-900/40 to-slate-900"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-teal-500/10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[120px] translate-y-1/2 -translate-x-1/4"></div>
        
        <!-- Grid Pattern -->
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.05) 1px, transparent 1px); background-size: 40px 40px;"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        <div class="max-w-4xl" data-aos="fade-up">
            <nav class="flex items-center flex-wrap gap-2 text-teal-400 text-[10px] lg:text-xs font-bold uppercase tracking-widest mb-6 lg:mb-10">
                <a href="<?= base_url() ?>" class="hover:text-white transition-colors">Beranda</a>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-2.5 h-2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-slate-400">Skema Sertifikasi</span>
            </nav>

            <h1 class="text-2xl md:text-3xl lg:text-5xl font-black text-white leading-tight mb-6 tracking-tighter">
                <?= esc($scheme['name']) ?>
            </h1>
            
            <p class="text-slate-300 text-sm lg:text-xl font-medium leading-relaxed mb-8 lg:mb-10 max-w-2xl">
                <?= esc($scheme['description']) ?>
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 lg:flex lg:flex-wrap">
                <div class="flex items-center gap-3 px-6 py-3 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md">
                    <div class="w-10 h-10 rounded-xl bg-teal-500/20 flex items-center justify-center text-teal-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Sertifikasi</div>
                        <div class="text-white font-bold">BNSP-LSP-P3</div>
                    </div>
                </div>
                <div class="flex items-center gap-3 px-6 py-3 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Kompetensi</div>
                        <div class="text-white font-bold"><?= count($scheme['units']) ?> Unit</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-12 lg:py-20 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="grid lg:grid-cols-12 gap-16">
            
            <!-- Left: Competency Units -->
            <div class="lg:col-span-8 min-w-0">

                <!-- Informasi Skema Sertifikasi -->
                <?php
                $waPhone = '62' . ltrim(str_replace('-', '', $lsp['phone']['primary']), '0');
                $waMsgRegister  = rawurlencode("Halo, saya tertarik untuk mendaftar skema sertifikasi: {$scheme['name']} ({$scheme['code']}). Mohon informasi pendaftarannya.");
                $waMsgConsult   = rawurlencode("Halo, saya ingin konsultasi mengenai skema sertifikasi: {$scheme['name']}.");

                $infoRows = [
                    ['label' => 'Nama Skema',          'value' => $scheme['name']],
                    ['label' => 'Kode Skema',          'value' => $scheme['code']],
                    ['label' => 'Jenis',               'value' => $scheme['type']],
                    ['label' => 'Harga',               'value' => 'Rp ' . number_format($scheme['price'], 0, ',', '.')],
                    ['label' => 'Jadwal Uji Kompetensi','value' => $scheme['schedule']],
                    ['label' => 'Unit Kompetensi',     'value' => count($scheme['units']) . ' Unit'],
                    ['label' => 'Metode Uji',          'value' => $scheme['method']],
                ];
                ?>
                <div class="mb-10 lg:mb-12 p-6 lg:p-10 rounded-2xl lg:rounded-3xl bg-white border border-slate-200 shadow-lg shadow-slate-200/40" data-aos="fade-up">
                    <h3 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tighter mb-6 lg:mb-8">
                        Informasi Skema Sertifikasi
                    </h3>

                    <dl class="divide-y divide-dashed divide-slate-200">
                        <?php foreach ($infoRows as $row) : ?>
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 py-3.5 lg:py-4">
                                <dt class="text-slate-500 text-sm lg:text-base font-medium"><?= esc($row['label']) ?></dt>
                                <dd class="text-slate-900 text-sm lg:text-base font-bold sm:text-right"><?= esc($row['value']) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 lg:gap-4 mt-6 lg:mt-8">
                        <a href="https://wa.me/<?= $waPhone ?>?text=<?= $waMsgRegister ?>" target="_blank" rel="noopener"
                           class="flex items-center justify-center gap-2 py-4 rounded-2xl bg-teal-600 text-white text-sm lg:text-base font-bold hover:bg-teal-700 hover:shadow-lg hover:shadow-teal-500/30 transition-all">
                            Daftar Sekarang
                        </a>
                        <a href="https://wa.me/<?= $waPhone ?>?text=<?= $waMsgConsult ?>" target="_blank" rel="noopener"
                           class="flex items-center justify-center gap-2 py-4 rounded-2xl bg-white text-teal-600 text-sm lg:text-base font-bold border-2 border-teal-600 hover:bg-teal-50 transition-all">
                            Konsultasi
                        </a>
                    </div>
                </div>

                <div class="mb-10 lg:mb-12" data-aos="fade-up" data-scheme-tabs>
                    <h2 class="text-[10px] lg:text-xs font-black uppercase tracking-[0.4em] text-teal-600 mb-4">Struktur Skema</h2>
                    <h3 class="text-2xl lg:text-3xl font-black text-slate-900 tracking-tighter mb-6 lg:mb-8">Unit Kompetensi & Persyaratan</h3>

                    <!-- Tab Header Bar -->
                    <div class="bg-gradient-to-r from-teal-600 to-teal-700 rounded-t-2xl p-2 flex gap-2 shadow-lg shadow-teal-900/10">
                        <button type="button" data-tab-btn="uji"
                                class="tab-btn flex-1 px-4 py-3 rounded-xl text-[10px] sm:text-xs lg:text-sm font-black uppercase tracking-[0.15em] transition-all duration-300">
                            Uji Kompetensi
                        </button>
                        <button type="button" data-tab-btn="syarat"
                                class="tab-btn flex-1 px-4 py-3 rounded-xl text-[10px] sm:text-xs lg:text-sm font-black uppercase tracking-[0.15em] transition-all duration-300">
                            Persyaratan Dasar
                        </button>
                    </div>

                    <!-- Tab Panels -->
                    <div class="border-x border-b border-slate-200 rounded-b-2xl overflow-hidden">

                        <!-- Panel: Uji Kompetensi -->
                        <div data-tab-panel="uji">
                            <div class="overflow-x-auto custom-scrollbar">
                                <table class="w-full text-left min-w-[500px]">
                                    <thead>
                                        <tr class="bg-slate-50 text-slate-500 text-[9px] lg:text-[10px] font-black uppercase tracking-[0.2em] border-b border-slate-200">
                                            <th class="px-4 lg:px-6 py-3.5 w-32 lg:w-44">Kode Unit</th>
                                            <th class="px-4 lg:px-6 py-3.5">Judul Unit Kompetensi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($scheme['units'] as $unit) : ?>
                                            <tr class="group border-b border-slate-100 last:border-b-0 hover:bg-teal-50/50 transition-colors">
                                                <td class="px-4 lg:px-6 py-4 font-mono text-teal-600 text-xs lg:text-sm font-bold align-top">
                                                    <?= esc($unit['code']) ?>
                                                </td>
                                                <td class="px-4 lg:px-6 py-4 text-slate-700 text-xs lg:text-sm font-semibold leading-relaxed">
                                                    <?= esc($unit['name']) ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Panel: Persyaratan Dasar -->
                        <div data-tab-panel="syarat" hidden>
                            <?php $reqs = $scheme['requirements'] ?? []; ?>
                            <?php if (! empty($reqs)) : ?>
                                <table class="w-full text-left">
                                    <tbody>
                                        <?php foreach ($reqs as $i => $req) : ?>
                                            <tr class="border-b border-slate-100 last:border-b-0 hover:bg-teal-50/50 transition-colors">
                                                <td class="px-4 lg:px-6 py-4 w-12 lg:w-16 text-center text-slate-700 font-bold align-top text-sm lg:text-base"><?= $i + 1 ?></td>
                                                <td class="px-4 lg:px-6 py-4 text-slate-700 text-xs lg:text-sm font-medium leading-relaxed border-l border-slate-100"><?= esc($req) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else : ?>
                                <p class="px-4 lg:px-6 py-8 text-center text-sm text-slate-400 italic">Persyaratan dasar belum tersedia untuk skema ini.</p>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right: Sidebar/CTA -->
            <div class="lg:col-span-4 min-w-0">
                <div class="lg:sticky lg:top-32 space-y-8">
                    <div class="p-6 lg:p-8 rounded-[1.5rem] lg:rounded-[2.5rem] bg-gradient-to-br from-slate-900 to-teal-950 text-white shadow-2xl relative overflow-hidden" data-aos="fade-up" lg-data-aos="fade-left">
                        <!-- Glow -->
                        <div class="absolute -top-24 -right-24 w-48 h-48 bg-teal-500/20 rounded-full blur-[60px]"></div>
                        
                        <h4 class="text-xl font-black mb-4 relative z-10">Siap untuk Sertifikasi?</h4>
                        <p class="text-slate-300 text-sm leading-relaxed mb-8 relative z-10">
                            Amankan posisi Anda dan tingkatkan daya saing profesional di sektor energi dengan sertifikasi resmi BNSP.
                        </p>
                        
                        <div class="space-y-4 relative z-10">
                            <a href="https://wa.me/<?= str_replace('-', '', $lsp['phone']['primary']) ?>" target="_blank" class="flex items-center justify-center gap-3 w-full py-4 rounded-2xl bg-teal-600 text-white text-sm font-black uppercase tracking-widest hover:bg-teal-500 hover:shadow-lg hover:shadow-teal-500/20 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-1.074-.765 1.652 1.652 0 00-.33-1.323A9.195 9.195 0 013 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                                </svg>
                                Konsultasi Gratis
                            </a>
                            <p class="text-center text-[10px] text-slate-500 font-bold uppercase tracking-widest">Atau hubungi kami via Email</p>
                            <div class="text-center text-teal-400 font-bold text-sm"><?= $lsp['email'] ?></div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="p-6 lg:p-8 rounded-[1.5rem] lg:rounded-[2.5rem] border border-slate-100 bg-slate-50" data-aos="fade-up" lg-data-aos="fade-left" data-aos-delay="100">
                        <h4 class="text-slate-900 font-black mb-4">Prasyarat Umum</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-teal-600 mt-1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span class="text-slate-600 text-sm font-medium">CV & Pas Foto Terbaru</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-teal-600 mt-1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span class="text-slate-600 text-sm font-medium">Ijazah Terakhir & Identitas (KTP)</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-teal-600 mt-1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span class="text-slate-600 text-sm font-medium">Surat Keterangan Pengalaman Kerja</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Related Section -->
<section class="py-12 lg:py-20 bg-slate-50 border-t border-slate-100 overflow-hidden relative">
     <!-- Ambient Background Glow -->
     <div class="absolute bottom-0 right-0 w-96 h-96 bg-emerald-200/50 rounded-full blur-[120px]"></div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10 text-center mb-12">
        <h2 class="text-xs font-black uppercase tracking-[0.4em] text-teal-600 mb-4">Rekomendasi</h2>
        <h3 class="text-3xl font-black text-slate-900 tracking-tighter">Skema Sertifikasi Lainnya</h3>
    </div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php 
            $allSchemes = (new \App\Services\LspService())->getSchemes();
            $others = array_filter($allSchemes, fn($s) => $s['id'] !== $scheme['id']);
            $others = array_slice($others, 0, 3);
            
            foreach($others as $other): 
            ?>
            <a href="<?= base_url('skema/' . $other['slug']) ?>" class="group block p-6 lg:p-8 rounded-2xl lg:rounded-3xl bg-white border border-slate-200 hover:border-teal-500 hover:shadow-2xl hover:shadow-teal-900/10 transition-all duration-500" data-aos="fade-up">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 rounded-full bg-teal-50 text-teal-600 text-[10px] font-black uppercase tracking-widest border border-teal-100">LSP-P3</span>
                    <div class="w-8 h-8 rounded-full border border-slate-200 flex items-center justify-center text-slate-300 group-hover:text-teal-500 group-hover:border-teal-500 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </div>
                </div>
                <h4 class="text-slate-900 font-bold leading-tight group-hover:text-teal-600 transition-colors"><?= $other['name'] ?></h4>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        height: 4px;
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #14b8a6;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #0d9488;
    }

    /* Tab states */
    .tab-btn {
        color: rgba(255, 255, 255, 0.85);
        background-color: transparent;
    }
    .tab-btn:hover {
        color: #ffffff;
        background-color: rgba(255, 255, 255, 0.08);
    }
    .tab-btn.is-active {
        color: #0d9488;
        background-color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
</style>

<script>
    (function () {
        document.querySelectorAll('[data-scheme-tabs]').forEach(function (root) {
            const buttons = root.querySelectorAll('[data-tab-btn]');
            const panels  = root.querySelectorAll('[data-tab-panel]');

            function activate(name) {
                buttons.forEach(function (b) {
                    b.classList.toggle('is-active', b.dataset.tabBtn === name);
                });
                panels.forEach(function (p) {
                    if (p.dataset.tabPanel === name) {
                        p.removeAttribute('hidden');
                    } else {
                        p.setAttribute('hidden', '');
                    }
                });
            }

            buttons.forEach(function (b) {
                b.addEventListener('click', function () { activate(b.dataset.tabBtn); });
            });

            // default = first tab
            if (buttons.length) activate(buttons[0].dataset.tabBtn);
        });
    })();
</script>

<?= $this->endSection() ?>
