<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/asesi/edit/' . $item['id'])
        : site_url('admin/asesi/create');

    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Asesi <span class="text-rose-600">*</span></label>
                <input type="text" name="nama" value="<?= esc($val('nama')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">No Blanko <span class="text-rose-600">*</span></label>
                <input type="text" name="no_blanko" value="<?= esc($val('no_blanko')) ?>" required
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">No Sertifikat <span class="text-rose-600">*</span></label>
                <input type="text" name="no_sertifikat" value="<?= esc($val('no_sertifikat')) ?>" required
                    placeholder="BNSP-LSPEN-000001/2026"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Skema (Pilih dari DB)</label>
                <select name="scheme_id"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <option value="">— Pilih skema —</option>
                    <?php foreach ($schemes as $sid => $sname): ?>
                        <option value="<?= esc($sid) ?>" <?= (int) $val('scheme_id') === (int) $sid ? 'selected' : '' ?>>
                            <?= esc($sname) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-slate-500 mt-1">Akan otomatis mengisi nama skema di bawah jika kosong.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Skema (text) <span class="text-rose-600">*</span></label>
                <input type="text" name="skema_sertifikat" value="<?= esc($val('skema_sertifikat')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Sertifikat <span class="text-rose-600">*</span></label>
                <input type="date" name="tanggal_sertifikat" value="<?= esc($val('tanggal_sertifikat')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Berakhir <span class="text-rose-600">*</span></label>
                <input type="date" name="tanggal_berakhir" value="<?= esc($val('tanggal_berakhir')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/asesi') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm transition">
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Sertifikat' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>
