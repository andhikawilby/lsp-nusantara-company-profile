<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/news/edit/' . $item['id'])
        : site_url('admin/news/create');

    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul <span class="text-rose-600">*</span></label>
                <input type="text" name="title" value="<?= esc($val('title')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Slug <span class="text-rose-600">*</span></label>
                <input type="text" name="slug" value="<?= esc($val('slug')) ?>" required
                    placeholder="contoh: pentingnya-sertifikasi-energi-2026"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                <p class="text-xs text-slate-500 mt-1">Hanya huruf kecil, angka, strip (-) dan underscore.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori <span class="text-rose-600">*</span></label>
                <input type="text" name="category" value="<?= esc($val('category')) ?>" required
                    placeholder="Wawasan / Berita / Tips"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal (ISO) <span class="text-rose-600">*</span></label>
                <input type="date" name="date_iso" value="<?= esc($val('date_iso')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal (label tampil)</label>
                <input type="text" name="date_label" value="<?= esc($val('date_label')) ?>"
                    placeholder="contoh: 24 Apr 2026"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Penulis</label>
                <input type="text" name="author" value="<?= esc($val('author')) ?>"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Estimasi Baca</label>
                <input type="text" name="reading" value="<?= esc($val('reading')) ?>"
                    placeholder="contoh: 6 menit"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div class="md:col-span-2">
                <?= view('admin/partials/image_upload', [
                    'field'   => 'image',
                    'label'   => 'Gambar Sampul',
                    'current' => $val('image'),
                ], ['saveData' => false]) ?>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Excerpt <span class="text-rose-600">*</span></label>
                <textarea name="excerpt" rows="2" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none"><?= esc($val('excerpt')) ?></textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Konten (HTML) <span class="text-rose-600">*</span></label>
                <textarea name="body" rows="14" required
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none"><?= esc($val('body')) ?></textarea>
                <p class="text-xs text-slate-500 mt-1">Gunakan tag HTML: &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;, &lt;strong&gt;, dll.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <h3 class="text-sm font-semibold text-slate-900">SEO & Status</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Meta Title</label>
                <input type="text" name="meta_title" value="<?= esc($val('meta_title')) ?>"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Meta Description</label>
                <input type="text" name="meta_description" value="<?= esc($val('meta_description')) ?>"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <input type="checkbox" id="is_published" name="is_published" value="1"
                    <?= $val('is_published', 1) ? 'checked' : '' ?>
                    class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <label for="is_published" class="text-sm text-slate-700">Publikasikan</label>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/news') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm shadow-emerald-600/20 transition">
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>