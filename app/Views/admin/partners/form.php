<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/partners/edit/' . $item['id'])
        : site_url('admin/partners/create');
    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Mitra <span class="text-rose-600">*</span></label>
                <input type="text" name="name" value="<?= esc($val('name')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Subtitle / Kepanjangan</label>
                <input type="text" name="subtitle" value="<?= esc($val('subtitle')) ?>"
                    placeholder="Badan Nasional Sertifikasi Profesi"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori</label>
                <select name="category" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <option value="">— Pilih kategori —</option>
                    <?php foreach ($categories as $key => $label): ?>
                        <option value="<?= esc($key) ?>" <?= $val('category') === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <?= view('admin/partials/image_upload', [
                    'field'       => 'logo',
                    'label'       => 'Logo Mitra',
                    'current'     => $val('logo'),
                    'path_prefix' => 'assets/images/partners/',
                    'placeholder' => 'bnsp.png',
                    'hint'        => 'Cukup nama file (mis. <code>bnsp.png</code>). File akan otomatis dibaca dari <code>public/assets/images/partners/</code>.',
                ], ['saveData' => false]) ?>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Website</label>
                <input type="url" name="website" value="<?= esc($val('website')) ?>"
                    placeholder="https://..."
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="<?= esc($val('sort_order', 0)) ?>" min="0"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" <?= $val('is_active', 1) ? 'checked' : '' ?>
                    class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_active" class="text-sm text-slate-700">Aktifkan mitra ini</label>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/partners') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Mitra' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>
