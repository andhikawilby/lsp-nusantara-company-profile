<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/company/legalitas/edit/' . $item['id'])
        : site_url('admin/company/legalitas/create');
    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul <span class="text-rose-600">*</span></label>
                <input type="text" name="title" value="<?= esc($val('title')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Label <span class="text-rose-600">*</span></label>
                <input type="text" name="label" value="<?= esc($val('label')) ?>" required
                    placeholder="Nomor / NPWP / dll"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nilai <span class="text-rose-600">*</span></label>
                <input type="text" name="value" value="<?= esc($val('value')) ?>" required
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Penerbit</label>
                <input type="text" name="issuer" value="<?= esc($val('issuer')) ?>"
                    placeholder="BNSP / DJP / Kemenkumham"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="<?= esc($val('sort_order', 0)) ?>" min="0"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/company/edit') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Legalitas' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>
