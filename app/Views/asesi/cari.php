<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $isFound  = !empty($asesi);
    $isActive = $isFound && ($asesi['status_color'] ?? '') === 'success';
?>

<!-- Hero -->
<section class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-lime-700 pt-32 pb-32 overflow-hidden text-center">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-white/5 rounded-full -mt-96 blur-3xl"></div>
    <div class="absolute inset-0 -z-10 opacity-20">
        <img src="<?= base_url($lsp['images']['hero_bg']) ?>"
             alt="Latar hasil pencarian sertifikat LSP Energi Nusantara"
             width="1600" height="1052"
             class="w-full h-full object-cover"
             fetchpriority="high" decoding="async">
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <nav class="flex justify-center mb-8 text-sm text-white/70" aria-label="Breadcrumb">
            <a href="<?= base_url('/') ?>" class="hover:text-white transition">Beranda</a>
            <span class="mx-3 text-white/30">/</span>
            <a href="<?= base_url('asesi') ?>" class="hover:text-white transition">Verifikasi Sertifikat</a>
            <span class="mx-3 text-white/30">/</span>
            <span class="text-white font-medium">Hasil Pencarian</span>
        </nav>

        <div data-aos="fade-up">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.4em] text-white bg-white/10 border border-white/20 px-3 py-1.5 rounded-full mb-4">
                Hasil Verifikasi
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 leading-tight tracking-tight">
                <?php if ($isFound): ?>
                    Sertifikat <span class="font-serif italic text-amber-300">Ditemukan</span>
                <?php else: ?>
                    Sertifikat <span class="font-serif italic text-amber-300">Tidak Ditemukan</span>
                <?php endif; ?>
            </h1>
            <p class="text-base md:text-lg text-white/80 max-w-2xl mx-auto leading-relaxed">
                Pencarian untuk: <span class="font-bold text-white">"<?= esc($keyword) ?>"</span>
            </p>
        </div>
    </div>
</section>

<!-- Result Card -->
<section class="pb-20 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto -mt-20 relative z-20">

            <?php if ($isFound): ?>

            <!-- ===== FOUND ===== -->
            <div class="bg-white rounded-[40px] shadow-2xl shadow-emerald-700/10 border border-emerald-100 overflow-hidden" data-aos="zoom-in" data-aos-delay="200">

                <!-- Status Banner -->
                <?php if ($isActive): ?>
                <div class="bg-gradient-to-r from-lime-500 to-lime-600 px-8 md:px-12 py-6 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-white/80">Status Sertifikat</p>
                            <p class="text-2xl md:text-3xl font-black text-white tracking-tight">Aktif &amp; Valid</p>
                        </div>
                    </div>
                    <div class="hidden md:flex items-center gap-2 bg-white/15 backdrop-blur px-4 py-2 rounded-full border border-white/20">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        <span class="text-xs font-bold text-white uppercase tracking-wider">Terverifikasi</span>
                    </div>
                </div>
                <?php else: ?>
                <div class="bg-gradient-to-r from-rose-500 to-red-600 px-8 md:px-12 py-6 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-white/80">Status Sertifikat</p>
                            <p class="text-2xl md:text-3xl font-black text-white tracking-tight">Kedaluwarsa</p>
                        </div>
                    </div>
                    <div class="hidden md:flex items-center gap-2 bg-white/15 backdrop-blur px-4 py-2 rounded-full border border-white/20">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        <span class="text-xs font-bold text-white uppercase tracking-wider">Expired</span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Body -->
                <div class="p-8 md:p-12">
                    <!-- Owner Identity -->
                    <div class="flex items-center gap-5 pb-8 mb-8 border-b border-slate-100">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-lime-500 text-white flex items-center justify-center text-2xl font-black uppercase shrink-0 shadow-lg shadow-emerald-500/20">
                            <?= esc(strtoupper(substr($asesi['nama'], 0, 1))) ?>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-1">Pemegang Sertifikat</p>
                            <h2 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight truncate">
                                <?= esc($asesi['nama']) ?>
                            </h2>
                        </div>
                    </div>

                    <!-- Detail Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <!-- Skema -->
                        <div class="md:col-span-2 p-5 bg-emerald-50 border border-emerald-100 rounded-2xl">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-600 mb-2">Skema Sertifikasi</p>
                            <p class="text-base md:text-lg font-extrabold text-slate-900 leading-snug">
                                <?= esc($asesi['skema_sertifikat']) ?>
                            </p>
                        </div>

                        <!-- No Blanko -->
                        <div class="p-5 bg-white border border-slate-200 rounded-2xl">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-2">Nomor Blanko</p>
                            <p class="font-mono text-base font-bold text-slate-900 break-all">
                                <?= esc($asesi['no_blanko']) ?>
                            </p>
                        </div>

                        <!-- No Sertifikat -->
                        <div class="p-5 bg-white border border-slate-200 rounded-2xl">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-2">Nomor Sertifikat</p>
                            <p class="font-mono text-base font-bold text-slate-900 break-all">
                                <?= esc($asesi['no_sertifikat']) ?>
                            </p>
                        </div>

                        <!-- Tanggal Terbit -->
                        <div class="p-5 bg-white border border-slate-200 rounded-2xl">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-2">Tanggal Terbit</p>
                            <p class="text-base font-bold text-slate-900">
                                <?= esc(date('d F Y', strtotime($asesi['tanggal_sertifikat']))) ?>
                            </p>
                        </div>

                        <!-- Tanggal Berakhir -->
                        <div class="p-5 <?= $isActive ? 'bg-white border-slate-200' : 'bg-rose-50 border-rose-200' ?> border rounded-2xl">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] <?= $isActive ? 'text-slate-400' : 'text-rose-500' ?> mb-2">Berlaku Hingga</p>
                            <p class="text-base font-bold <?= $isActive ? 'text-slate-900' : 'text-rose-700' ?>">
                                <?= esc(date('d F Y', strtotime($asesi['tanggal_berakhir']))) ?>
                            </p>
                        </div>
                    </div>

                    <!-- QR Code Verifikasi -->
                    <?php $verifyUrl = base_url('asesi/cari?q=' . rawurlencode($asesi['no_blanko'])); ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8 p-5 md:p-6 bg-gradient-to-br from-slate-50 to-emerald-50/40 rounded-2xl border border-slate-200">
                        <div class="md:col-span-1 flex items-center justify-center">
                            <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
                                <div id="cert-qr" class="w-40 h-40 flex items-center justify-center text-slate-300 text-xs">
                                    Memuat QR...
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2 flex flex-col justify-center min-w-0">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-600 mb-2">QR Verifikasi</p>
                            <h3 class="text-base md:text-lg font-extrabold text-slate-900 mb-2 tracking-tight">
                                Scan untuk verifikasi sertifikat
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                Arahkan kamera ke kode QR untuk membuka halaman verifikasi resmi <?= esc($lsp['name']) ?>.
                                Cocok untuk dicetak pada sertifikat fisik.
                            </p>
                            <div class="flex items-center gap-2 mb-3">
                                <button type="button" id="downloadQrBtn"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                    Download QR
                                </button>
                                <button type="button" id="copyUrlBtn"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75"/></svg>
                                    <span id="copyUrlText">Salin Link</span>
                                </button>
                            </div>
                            <p class="text-[10px] text-slate-400 font-mono break-all leading-relaxed">
                                <?= esc($verifyUrl) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Issuer Note -->
                    <div class="flex items-start gap-4 p-5 bg-lime-50 rounded-2xl border border-lime-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-lime-600 mt-0.5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                        </svg>
                        <div class="text-xs text-lime-800 leading-relaxed">
                            <p class="font-bold mb-1">Diterbitkan oleh <?= esc($lsp['name']) ?></p>
                            <p>Lisensi BNSP Nomor <span class="font-mono font-bold"><?= esc($lsp['license_number']) ?></span> &mdash; SK <?= esc($lsp['sk_number']) ?>.</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex flex-col sm:flex-row gap-3">
                        <a href="<?= base_url('asesi') ?>"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-2xl transition shadow-lg shadow-emerald-600/20">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            Cari Sertifikat Lain
                        </a>
                        <button type="button" onclick="window.print()"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm rounded-2xl border border-slate-200 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                            </svg>
                            Cetak Hasil
                        </button>
                    </div>
                </div>
            </div>

            <?php else: ?>

            <!-- ===== NOT FOUND ===== -->
            <div class="bg-white rounded-[40px] p-8 md:p-12 shadow-2xl shadow-rose-500/5 border border-rose-100 text-center" data-aos="zoom-in" data-aos-delay="200">

                <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-rose-50 border border-rose-100 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-10 h-10 text-rose-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>

                <h2 class="text-2xl md:text-3xl font-black text-slate-900 mb-3 tracking-tight">Sertifikat Tidak Ditemukan</h2>
                <p class="text-slate-500 text-sm md:text-base leading-relaxed max-w-xl mx-auto mb-8">
                    <?= esc($error ?? 'Data sertifikat tidak ditemukan. Pastikan Nomor Blanko atau Nomor Sertifikat sudah benar.') ?>
                </p>

                <!-- Try again form -->
                <form action="<?= base_url('asesi/cari') ?>" method="POST" class="max-w-xl mx-auto mb-8">
                    <?= csrf_field() ?>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" name="q" required
                               value="<?= esc($keyword) ?>"
                               class="flex-grow px-5 py-4 bg-white border border-slate-200 rounded-2xl text-slate-700 font-bold tracking-widest placeholder:font-normal placeholder:tracking-normal focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition shadow-sm"
                               placeholder="Masukkan nomor blanko / sertifikat">
                        <button type="submit"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 px-8 rounded-2xl transition shadow-lg shadow-emerald-600/20 inline-flex items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            Coba Lagi
                        </button>
                    </div>
                </form>

                <div class="text-left max-w-xl mx-auto p-5 bg-amber-50 rounded-2xl border border-amber-100">
                    <p class="text-xs font-black uppercase tracking-widest text-amber-700 mb-2">Tidak Yakin Nomornya?</p>
                    <ul class="text-sm text-amber-900 space-y-1.5 list-disc list-inside leading-relaxed">
                        <li>Periksa kembali Nomor Blanko di pojok kanan atas sertifikat fisik.</li>
                        <li>Pastikan tidak ada spasi atau karakter tambahan saat mengetik.</li>
                        <li>Hubungi admin LSP melalui kontak resmi jika Anda yakin nomor sudah benar.</li>
                    </ul>
                </div>
            </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<style>
    @media print {
        nav, footer, #navbar, #mobile-menu, #mobile-menu-toggle { display: none !important; }
        /* Tetap tampilkan QR code & status banner saat print, sembunyikan tombol aksi */
        button:not([data-keep-print]) { display: none !important; }
        section { padding: 0 !important; background: #fff !important; }
        .shadow-2xl, .shadow-xl, .shadow-lg { box-shadow: none !important; }
        #cert-qr { width: 180px !important; height: 180px !important; }
    }
</style>

<?php if ($isFound): ?>
<!-- qrcodejs by davidshim — self-hosted di public/assets/vendor/qrcode/ -->
<script src="<?= base_url('assets/vendor/qrcode/qrcode.min.js') ?>"></script>
<script>
(function () {
    const target = document.getElementById('cert-qr');
    if (!target) return;

    const verifyUrl = <?= json_encode($verifyUrl, JSON_UNESCAPED_SLASHES) ?>;

    // Tunggu library loaded — qrcodejs taruh global `QRCode` setelah script tag dieksekusi
    function renderQR() {
        if (typeof QRCode === 'undefined') {
            target.innerHTML = '<span class="text-rose-500 text-xs text-center">Gagal memuat QR.<br>Periksa koneksi internet.</span>';
            return;
        }

        // Bersihkan placeholder
        target.innerHTML = '';
        target.classList.remove('text-slate-300');

        // Render QR (qrcodejs bikin <table> + <canvas> di dalam div)
        new QRCode(target, {
            text: verifyUrl,
            width: 160,
            height: 160,
            colorDark:  '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H,
        });
    }

    // qrcodejs loads sync via <script> tag. Defer init sampai DOM ready.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderQR);
    } else {
        renderQR();
    }

    // ─── Tombol Download QR ───
    const dlBtn = document.getElementById('downloadQrBtn');
    if (dlBtn) {
        dlBtn.addEventListener('click', () => {
            // Render versi hi-res ke canvas baru (600px) untuk download
            const tempDiv = document.createElement('div');
            tempDiv.style.position = 'absolute';
            tempDiv.style.left = '-9999px';
            document.body.appendChild(tempDiv);

            new QRCode(tempDiv, {
                text: verifyUrl,
                width: 600,
                height: 600,
                colorDark:  '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H,
            });

            // qrcodejs render async; ambil canvas setelah micro delay
            setTimeout(() => {
                const canvas = tempDiv.querySelector('canvas');
                if (!canvas) {
                    document.body.removeChild(tempDiv);
                    alert('Gagal generate QR untuk download.');
                    return;
                }
                const dataUrl = canvas.toDataURL('image/png');
                const a = document.createElement('a');
                a.href = dataUrl;
                a.download = 'qr-sertifikat-<?= esc($asesi['no_blanko']) ?>.png';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                document.body.removeChild(tempDiv);
            }, 100);
        });
    }

    // ─── Tombol Copy URL ───
    const copyBtn  = document.getElementById('copyUrlBtn');
    const copyText = document.getElementById('copyUrlText');
    if (copyBtn && copyText) {
        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(verifyUrl);
                copyText.textContent = 'Tersalin ✓';
            } catch (err) {
                // Fallback untuk browser tanpa Clipboard API (mis. http context)
                const ta = document.createElement('textarea');
                ta.value = verifyUrl;
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); copyText.textContent = 'Tersalin ✓'; }
                catch (e) { copyText.textContent = 'Gagal salin'; }
                document.body.removeChild(ta);
            }
            setTimeout(() => { copyText.textContent = 'Salin Link'; }, 1800);
        });
    }
})();
</script>
<?php endif; ?>

<?= $this->endSection() ?>
