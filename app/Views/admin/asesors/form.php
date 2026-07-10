<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/asesors/edit/' . $item['id'])
        : site_url('admin/asesors/create');

    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Asesor <span class="text-rose-600">*</span></label>
                <input type="text" name="name" value="<?= esc($val('name')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">No Registrasi <span class="text-rose-600">*</span></label>
                <input type="text" name="registration" value="<?= esc($val('registration')) ?>" required
                    placeholder="MET.000.000948 2025"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="<?= esc($val('sort_order', 0)) ?>" min="0"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat</label>
                <input type="text" name="address" value="<?= esc($val('address')) ?>"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                    <?= $val('is_active', 1) ? 'checked' : '' ?>
                    class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_active" class="text-sm text-slate-700">Aktifkan asesor ini</label>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/asesors') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm transition">
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Asesor' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>