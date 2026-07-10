<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/schemes/edit/' . $item['id'])
        : site_url('admin/schemes/create');
    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" class="space-y-6" id="schemeForm">
    <?= csrf_field() ?>

    <!-- Identitas -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <h3 class="text-sm font-semibold text-slate-900">Identitas Skema</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Skema <span class="text-rose-600">*</span></label>
                <input type="text" name="name" value="<?= esc($val('name')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Label</label>
                <input type="text" name="label" value="<?= esc($val('label')) ?>" maxlength="10"
                    placeholder="A, B, C..."
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Slug <span class="text-rose-600">*</span></label>
                <input type="text" name="slug" value="<?= esc($val('slug')) ?>" required
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kode Skema <span class="text-rose-600">*</span></label>
                <input type="text" name="code" value="<?= esc($val('code')) ?>" required
                    placeholder="SKEMA.01/LSPEN/XII/2025"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe</label>
                <input type="text" name="type" value="<?= esc($val('type', 'Okupasi')) ?>"
                    placeholder="Okupasi / Klaster / KKNI"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga (Rp)</label>
                <input type="number" name="price" value="<?= esc($val('price', 0)) ?>" min="0" step="1000"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="<?= esc($val('sort_order', 0)) ?>" min="0"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Jadwal</label>
                <input type="text" name="schedule" value="<?= esc($val('schedule', 'Setiap Bulan')) ?>"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Metode</label>
                <input type="text" name="method" value="<?= esc($val('method', 'Offline / Hybrid')) ?>"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc($val('description')) ?></textarea>
            </div>

            <div class="md:col-span-3 flex items-center gap-6">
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

    <!-- Unit Kompetensi -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-900">Unit Kompetensi</h3>
            <button type="button" data-add="unit"
                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">+ Tambah Unit</button>
        </div>
        <div id="units-container" class="space-y-2">
            <?php
                $unitRows = $units ?: [['code' => '', 'name' => '']];
                foreach ($unitRows as $u):
            ?>
                <div class="flex gap-2 items-start" data-row>
                    <input type="text" name="unit_code[]" value="<?= esc($u['code']) ?>"
                        placeholder="M.74AEN00.001.2"
                        class="w-48 shrink-0 px-3 py-2 text-xs font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <input type="text" name="unit_name[]" value="<?= esc($u['name']) ?>"
                        placeholder="Nama unit kompetensi"
                        class="flex-1 px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <button type="button" data-remove
                        class="shrink-0 px-2 py-2 rounded-lg text-rose-600 hover:bg-rose-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22"/></svg>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Persyaratan -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-900">Persyaratan Asesi</h3>
            <button type="button" data-add="req"
                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium">+ Tambah Persyaratan</button>
        </div>
        <div id="reqs-container" class="space-y-2">
            <?php
                $reqRows = $requirements ?: [['requirement' => '']];
                foreach ($reqRows as $r):
            ?>
                <div class="flex gap-2 items-start" data-row>
                    <textarea name="requirement[]" rows="1"
                        placeholder="Misalnya: Ijazah Pendidikan minimal D3..."
                        class="flex-1 px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc($r['requirement']) ?></textarea>
                    <button type="button" data-remove
                        class="shrink-0 px-2 py-2 rounded-lg text-rose-600 hover:bg-rose-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22"/></svg>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/schemes') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Skema' ?>
        </button>
    </div>
</form>

<script>
(function () {
    const form = document.getElementById('schemeForm');
    if (!form) return;

    // Add row
    form.querySelectorAll('[data-add]').forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.add;
            const container = document.getElementById(type === 'unit' ? 'units-container' : 'reqs-container');
            const first = container.querySelector('[data-row]');
            if (!first) return;
            const clone = first.cloneNode(true);
            clone.querySelectorAll('input, textarea').forEach(i => { i.value = ''; });
            container.appendChild(clone);
        });
    });

    // Remove row (event delegation)
    form.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove]');
        if (!btn) return;
        const row = btn.closest('[data-row]');
        const container = row.parentElement;
        if (container.querySelectorAll('[data-row]').length > 1) {
            row.remove();
        } else {
            row.querySelectorAll('input, textarea').forEach(i => { i.value = ''; });
        }
    });
})();
</script>

<?= $this->endSection() ?>
