<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/information/flow/edit/' . $item['id'])
        : site_url('admin/information/flow/create');
    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Step <span class="text-rose-600">*</span></label>
                <input type="number" name="step" value="<?= esc($val('step')) ?>" required min="1"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul <span class="text-rose-600">*</span></label>
                <input type="text" name="title" value="<?= esc($val('title')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi <span class="text-rose-600">*</span></label>
                <textarea name="description" rows="4" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc($val('description')) ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Icon (lucide name)</label>
                <input type="text" name="icon" value="<?= esc($val('icon')) ?>"
                    placeholder="user-plus, clipboard-check, award..."
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div class="md:col-span-2 flex items-end">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" <?= $val('is_active', 1) ? 'checked' : '' ?>
                        class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Aktif
                </label>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/information') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Langkah' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>
