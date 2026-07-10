<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl space-y-6">
    <div class="flex gap-1 border-b border-slate-200">
        <a href="<?= site_url('admin/account/profile') ?>"
           class="px-4 py-2 text-sm font-medium text-emerald-700 border-b-2 border-emerald-600">Profil</a>
        <a href="<?= site_url('admin/account/password') ?>"
           class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 border-b-2 border-transparent">Ganti Password</a>
    </div>

    <form method="POST" action="<?= site_url('admin/account/profile') ?>" class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <?= csrf_field() ?>

        <div>
            <h3 class="text-sm font-semibold text-slate-900">Profil Akun</h3>
            <p class="text-xs text-slate-500 mt-1">Perbarui nama dan email akun Anda.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama <span class="text-rose-600">*</span></label>
            <input type="text" name="name" value="<?= esc(old('name', $currentUser['name'])) ?>" required
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-rose-600">*</span></label>
            <input type="email" name="email" value="<?= esc(old('email', $currentUser['email'])) ?>" required
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Username</label>
            <input type="text" value="<?= esc($currentUser['username']) ?>" disabled
                class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-200 bg-slate-50 text-slate-500">
            <p class="text-xs text-slate-500 mt-1">Username tidak bisa diubah.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Role</label>
            <input type="text" value="<?= esc(ucfirst($currentUser['role'])) ?>" disabled
                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-500">
        </div>

        <div class="pt-2 flex items-center justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
                Simpan Profil
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
