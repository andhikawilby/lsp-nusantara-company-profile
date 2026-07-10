<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl space-y-6">

    <?php if ($result === null): ?>

        <!-- ─── FORM UPLOAD ─── -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-8">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Import Data Asesi dari Excel</h2>
                    <p class="text-sm text-slate-500 mt-1">Upload file <strong>.xlsx</strong> atau <strong>.xls</strong> sesuai format template untuk menambahkan data asesi secara massal.</p>
                </div>
            </div>

            <!-- Petunjuk -->
            <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200">
                <p class="text-sm font-semibold text-amber-900 mb-2">Petunjuk:</p>
                <ol class="text-xs text-amber-900 space-y-1 list-decimal list-inside leading-relaxed">
                    <li>Download template terlebih dahulu kalau belum punya.</li>
                    <li>Isi data sesuai kolom: <strong>Nama, No Blanko, No Sertifikat, Skema, Tgl Sertifikat, Tgl Berakhir</strong>.</li>
                    <li>Tanggal boleh format Excel date atau text (YYYY-MM-DD / DD/MM/YYYY).</li>
                    <li>Nama skema akan dicocokkan otomatis dengan skema yang sudah terdaftar (case-insensitive).</li>
                    <li>Baris kosong akan dilewati. Baris error akan dilaporkan tanpa membatalkan import lainnya.</li>
                    <li>No Blanko & No Sertifikat harus unik — duplikat akan ditolak.</li>
                </ol>
                <a href="<?= site_url('admin/asesi/template') ?>" class="inline-flex items-center gap-1.5 mt-3 text-xs text-emerald-700 hover:text-emerald-800 font-semibold">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                    Download template Excel
                </a>
            </div>

            <form method="POST" action="<?= site_url('admin/asesi/import') ?>" enctype="multipart/form-data" class="space-y-5">
                <?= csrf_field() ?>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">File Excel <span class="text-rose-600">*</span></label>
                    <input type="file" name="excel_file" accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required
                        class="w-full text-sm text-slate-700 file:mr-3 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold hover:file:bg-emerald-100 cursor-pointer">
                    <p class="text-xs text-slate-500 mt-1">Maksimal 5 MB. Format: .xlsx atau .xls</p>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                    <a href="<?= site_url('admin/asesi') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Kembali</a>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        Upload & Import
                    </button>
                </div>
            </form>
        </div>

    <?php else: ?>

        <!-- ─── RESULT PANEL ─── -->
        <?php
            $total    = $result['total'];
            $imported = $result['imported'];
            $skipped  = $result['skipped'];
            $failedCount = count($skipped);
            $allSuccess  = $failedCount === 0 && $imported > 0;
        ?>

        <!-- Summary banner -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 <?= $allSuccess ? 'bg-emerald-50 border-b border-emerald-100' : 'bg-amber-50 border-b border-amber-100' ?>">
                <div class="flex items-center gap-4">
                    <?php if ($allSuccess): ?>
                        <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-emerald-900">Import berhasil!</h2>
                            <p class="text-sm text-emerald-700 mt-0.5">Semua <?= $imported ?> baris data berhasil ditambahkan.</p>
                        </div>
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-amber-900">Import selesai dengan catatan</h2>
                            <p class="text-sm text-amber-800 mt-0.5"><?= $imported ?> berhasil, <?= $failedCount ?> dilewati.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Stats grid -->
            <div class="grid grid-cols-3 divide-x divide-slate-100">
                <div class="p-5 text-center">
                    <p class="text-xs uppercase tracking-wider font-semibold text-slate-500">Total Baris</p>
                    <p class="mt-1 text-3xl font-bold text-slate-900 tabular-nums"><?= $total ?></p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-xs uppercase tracking-wider font-semibold text-emerald-600">Imported</p>
                    <p class="mt-1 text-3xl font-bold text-emerald-700 tabular-nums"><?= $imported ?></p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-xs uppercase tracking-wider font-semibold <?= $failedCount > 0 ? 'text-rose-600' : 'text-slate-400' ?>">Skipped</p>
                    <p class="mt-1 text-3xl font-bold <?= $failedCount > 0 ? 'text-rose-700' : 'text-slate-400' ?> tabular-nums"><?= $failedCount ?></p>
                </div>
            </div>
        </div>

        <!-- Error details -->
        <?php if ($failedCount > 0): ?>
            <div class="bg-white rounded-2xl border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-900">Daftar Baris yang Dilewati</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Periksa & perbaiki di file Excel, lalu import ulang.</p>
                </div>
                <ul class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
                    <?php foreach ($skipped as $msg): ?>
                        <li class="px-6 py-3 flex items-start gap-3">
                            <svg class="w-4 h-4 text-rose-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            <span class="text-sm text-slate-700"><?= esc($msg) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <a href="<?= site_url('admin/asesi/import') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Import Lagi
            </a>
            <a href="<?= site_url('admin/asesi') ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                Lihat Daftar Asesi →
            </a>
        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>
