<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Page Hero -->
<section class="relative pt-32 pb-16 bg-emerald-50 overflow-hidden">
    <div class="absolute inset-0 -z-10 overflow-hidden">
        <img src="<?= base_url($lsp['images']['hero_bg']) ?>"
             alt="Latar halaman asesor LSP Energi Nusantara"
             width="1600" height="1052"
             class="w-full h-full object-cover opacity-20"
             fetchpriority="high" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-50/95 via-emerald-50/70 to-emerald-50/30"></div>
    </div>
    <div class="absolute bottom-0 left-0 w-full h-16 bg-gradient-to-t from-white to-transparent"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6" data-aos="fade-down">
            <a href="<?= base_url() ?>" class="hover:text-emerald-600 transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <span class="text-emerald-600">Asesor Kompetensi</span>
        </div>

        <div data-aos="fade-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-emerald-600 bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-full mb-4">
                SDM Bersertifikat BNSP
            </span>
            <h1 class="text-3xl lg:text-5xl font-black text-slate-900 tracking-tighter leading-tight mb-4">
                Daftar <span class="text-emerald-500 italic font-serif serif-italic">Asesor</span> Kompetensi
            </h1>
            <p class="text-slate-700 font-medium text-base lg:text-lg max-w-2xl leading-relaxed">
                Asesor kompetensi LSP Energi Nusantara adalah profesional bersertifikat yang telah diregistrasi oleh Badan Nasional Sertifikasi Profesi (BNSP).
            </p>
        </div>
    </div>
</section>

<!-- Asesor Table Section -->
<section class="py-14 bg-white">
    <div class="container mx-auto px-6 lg:px-12">

        <!-- Stats + Search Bar -->
        <div class="flex flex-col lg:flex-row lg:items-center gap-4 mb-8" data-aos="fade-up">
            <!-- Stats -->
            <div class="flex items-center gap-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-slate-900 leading-none"><?= count($asesors) ?></p>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mt-0.5">Total Asesor</p>
                    </div>
                </div>
                <div class="w-px h-10 bg-emerald-200"></div>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-lime-500 animate-pulse"></div>
                    <span class="text-xs font-bold text-slate-600">Terdaftar &amp; Aktif</span>
                </div>
            </div>

            <!-- Search -->
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 absolute top-1/2 left-4 -translate-y-1/2 text-slate-400 pointer-events-none">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input id="asesorSearch" type="search" placeholder="Cari asesor (nama, no. registrasi, atau domisili)…"
                       autocomplete="off"
                       class="w-full pl-11 pr-11 py-3.5 rounded-2xl border border-slate-200 bg-white text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition-all">
                <button id="asesorSearchClear" type="button" aria-label="Hapus pencarian"
                        class="hidden absolute top-1/2 right-3 -translate-y-1/2 w-7 h-7 rounded-full bg-slate-100 hover:bg-emerald-500 hover:text-white text-slate-500 flex items-center justify-center transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Result count (only shown when filtering) -->
        <p id="asesorResultCount" class="hidden text-sm text-slate-600 font-medium mb-4">
            Menampilkan <span id="asesorResultVisible">0</span> dari <?= count($asesors) ?> asesor.
        </p>

        <!-- Table -->
        <div class="overflow-x-auto rounded-2xl border border-emerald-100 shadow-sm" data-aos="fade-up" data-aos-delay="100">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-emerald-50 border-b border-emerald-100">
                        <th class="px-5 py-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 w-12">No</th>
                        <th class="px-5 py-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Nama Asesor</th>
                        <th class="px-5 py-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">No. Registrasi</th>
                        <th class="px-5 py-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Domisili</th>
                    </tr>
                </thead>
                <tbody id="asesorTableBody" class="divide-y divide-emerald-50">
                    <?php foreach($asesors as $asesor): ?>
                    <tr class="asesor-row group hover:bg-emerald-50/60 transition-colors duration-200"
                        data-name="<?= esc(strtolower($asesor['name']), 'attr') ?>"
                        data-registration="<?= esc(strtolower($asesor['registration']), 'attr') ?>"
                        data-address="<?= esc(strtolower($asesor['address']), 'attr') ?>">
                        <td class="px-5 py-4 text-slate-400 text-sm font-bold">
                            <?= str_pad($asesor['no'], 2, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-600 text-xs font-black uppercase shrink-0">
                                    <?= substr($asesor['name'], 0, 1) ?>
                                </div>
                                <span class="text-slate-900 font-extrabold text-sm"><?= esc($asesor['name']) ?></span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-block font-mono text-emerald-600 font-bold text-xs bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-lg">
                                <?= esc($asesor['registration']) ?>
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-emerald-400 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                                <span class="text-slate-600 font-semibold text-sm"><?= esc($asesor['address']) ?></span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Empty state -->
        <div id="asesorEmpty" class="hidden text-center py-16 border border-slate-200 border-dashed rounded-2xl mt-4">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-14 h-14 text-slate-300 mx-auto mb-3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <h3 class="text-base font-bold text-slate-700 mb-1">Asesor tidak ditemukan</h3>
            <p class="text-sm text-slate-500">Coba kata kunci lain atau periksa ejaan nama / nomor registrasi.</p>
        </div>

        <!-- Back Button -->
        <div class="mt-8" data-aos="fade-up" data-aos-delay="200">
            <a href="<?= base_url() ?>" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-sm rounded-full hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all duration-300">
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

<script>
(function () {
    const input    = document.getElementById('asesorSearch');
    const clearBtn = document.getElementById('asesorSearchClear');
    const tbody    = document.getElementById('asesorTableBody');
    const empty    = document.getElementById('asesorEmpty');
    const counter  = document.getElementById('asesorResultCount');
    const visEl    = document.getElementById('asesorResultVisible');
    if (!input || !tbody) return;

    const rows = Array.from(tbody.querySelectorAll('.asesor-row'));

    function applyFilter() {
        const q = input.value.trim().toLowerCase();
        let visible = 0;

        rows.forEach(row => {
            const haystack = [
                row.dataset.name,
                row.dataset.registration,
                row.dataset.address
            ].join(' ');
            const show = q === '' || haystack.includes(q);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (q === '') {
            counter.classList.add('hidden');
            empty.classList.add('hidden');
        } else {
            counter.classList.remove('hidden');
            visEl.textContent = visible;
            empty.classList.toggle('hidden', visible > 0);
        }

        clearBtn.classList.toggle('hidden', q === '');
    }

    input.addEventListener('input', applyFilter);

    clearBtn.addEventListener('click', () => {
        input.value = '';
        applyFilter();
        input.focus();
    });

    // Cmd/Ctrl + K shortcut
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            input.focus();
            input.select();
        }
    });
})();
</script>

<?= $this->endSection() ?>