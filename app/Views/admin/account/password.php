<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl space-y-6">
    <!-- Tabs -->
    <div class="flex gap-1 border-b border-slate-200">
        <a href="<?= site_url('admin/account/profile') ?>"
           class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 border-b-2 border-transparent">Profil</a>
        <a href="<?= site_url('admin/account/password') ?>"
           class="px-4 py-2 text-sm font-medium text-emerald-700 border-b-2 border-emerald-600">Ganti Password</a>
    </div>

    <form method="POST" action="<?= site_url('admin/account/password') ?>" class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <?= csrf_field() ?>

        <div>
            <h3 class="text-sm font-semibold text-slate-900">Ganti Password</h3>
            <p class="text-xs text-slate-500 mt-1">Pastikan password baru memuat minimal 8 karakter. Setelah ganti, Anda tetap login.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Saat Ini <span class="text-rose-600">*</span></label>
            <input type="password" name="current_password" required autocomplete="current-password"
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Baru <span class="text-rose-600">*</span></label>
            <input type="password" name="new_password" required minlength="8" autocomplete="new-password"
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            <p class="text-xs text-slate-500 mt-1">Minimal 8 karakter.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password Baru <span class="text-rose-600">*</span></label>
            <input type="password" name="new_password_confirm" required minlength="8" autocomplete="new-password"
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
        </div>

        <div class="pt-2 flex items-center justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm transition">
                Simpan Password Baru
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
