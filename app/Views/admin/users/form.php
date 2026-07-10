<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = $mode === 'edit';
    $action = $isEdit
        ? site_url('admin/users/edit/' . $item['id'])
        : site_url('admin/users/create');
    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
?>

<form method="POST" action="<?= esc($action) ?>" class="max-w-2xl space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama <span class="text-rose-600">*</span></label>
                <input type="text" name="name" value="<?= esc($val('name')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-rose-600">*</span></label>
                <input type="email" name="email" value="<?= esc($val('email')) ?>" required
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Username <span class="text-rose-600">*</span></label>
                <input type="text" name="username" value="<?= esc($val('username')) ?>" required
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Role <span class="text-rose-600">*</span></label>
                <select name="role" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <option value="admin" <?= $val('role', 'admin') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="superadmin" <?= $val('role') === 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
                </select>
                <p class="text-xs text-slate-500 mt-1">Superadmin punya akses ke Manage User.</p>
            </div>

            <div class="flex items-end">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" <?= $val('is_active', 1) ? 'checked' : '' ?>
                        class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    Akun aktif
                </label>
            </div>

            <div class="md:col-span-2 pt-3 border-t border-slate-100">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">
                    Password <?= $isEdit ? '' : '<span class="text-rose-600">*</span>' ?>
                </label>
                <input type="password" name="password" minlength="8" autocomplete="new-password"
                    <?= $isEdit ? '' : 'required' ?>
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                <p class="text-xs text-slate-500 mt-1">
                    <?= $isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' ?>
                </p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between">
        <a href="<?= site_url('admin/users') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah User' ?>
        </button>
    </div>
</form>

<?= $this->endSection() ?>
