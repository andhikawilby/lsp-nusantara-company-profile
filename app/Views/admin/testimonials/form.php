<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/testimonials/edit/' . $item['id'])
        : site_url('admin/testimonials/create');
    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama <span class="text-rose-600">*</span></label>
                <input type="text" name="name" value="<?= esc($val('name')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Role / Jabatan <span class="text-rose-600">*</span></label>
                <input type="text" name="role" value="<?= esc($val('role')) ?>" required
                    placeholder="Manajer Energi - PT. Indonesia Power"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Konten Testimoni <span class="text-rose-600">*</span></label>
                <textarea name="content" rows="5" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc($val('content')) ?></textarea>
            </div>

            <div class="md:col-span-2">
                <?= view('admin/partials/image_upload', [
                    'field'   => 'image',
                    'label'   => 'Foto',
                    'current' => $val('image'),
                    'hint'    => 'Bisa juga URL eksternal (https://...)',
                ], ['saveData' => false]) ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Rating (1-5)</label>
                <select name="rating" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?= $i ?>" <?= (int) $val('rating', 5) === $i ? 'selected' : '' ?>>
                            <?= str_repeat('★', $i) ?> (<?= $i ?>)
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="<?= esc($val('sort_order', 0)) ?>" min="0"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div class="md:col-span-2 flex items-center gap-6">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" <?= $val('is_active', 1) ? 'checked' : '' ?>
                        class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Aktif
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_featured" value="1" <?= $val('is_featured') ? 'checked' : '' ?>
                        class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Featured
                </label>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/testimonials') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Testimoni' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>
