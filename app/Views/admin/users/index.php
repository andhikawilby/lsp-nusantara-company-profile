<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded-xl border border-slate-200">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-semibold text-slate-900">Manage User</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun admin yang dapat mengakses dashboard.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" class="flex">
                <input type="text" name="q" value="<?= esc($q) ?>"
                    placeholder="Cari nama, email, username..."
                    class="px-3 py-2 text-sm rounded-l-lg border border-slate-300 focus:border-emerald-500 outline-none w-56">
                <button type="submit" class="px-3 py-2 text-sm rounded-r-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-l-0 border-slate-300">Cari</button>
            </form>
            <a href="<?= site_url('admin/users/create') ?>"
               class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">+ Tambah User</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Nama</th>
                    <th class="text-left px-5 py-3 font-semibold">Login</th>
                    <th class="text-left px-5 py-3 font-semibold">Role</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-left px-5 py-3 font-semibold">Login Terakhir</th>
                    <th class="text-right px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($list)): ?>
                    <tr><td colspan="6" class="text-center py-12 text-slate-500">Tidak ada user.</td></tr>
                <?php else: foreach ($list as $u): ?>
                    <?php $isSelf = (int) $u['id'] === (int) $currentUser['id']; ?>
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold text-xs">
                                    <?= esc(strtoupper(substr($u['name'], 0, 1))) ?>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-900"><?= esc($u['name']) ?><?= $isSelf ? ' <span class="text-xs text-emerald-600">(Anda)</span>' : '' ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <p class="text-xs text-slate-700"><?= esc($u['email']) ?></p>
                            <p class="text-xs text-slate-500 font-mono">@<?= esc($u['username']) ?></p>
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium <?= $u['role'] === 'superadmin' ? 'bg-violet-50 text-violet-700' : 'bg-sky-50 text-sky-700' ?>">
                                <?= esc(ucfirst($u['role'])) ?>
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium <?= $u['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                <?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-xs text-slate-500">
                            <?= $u['last_login_at'] ? esc($u['last_login_at']) : '—' ?>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="<?= site_url('admin/users/edit/' . $u['id']) ?>" class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                <?php if (! $isSelf): ?>
                                    <form method="POST" action="<?= site_url('admin/users/delete/' . $u['id']) ?>" class="inline" onsubmit="return confirm('Hapus user ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-2 py-1 rounded text-xs text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pager): ?>
        <div class="px-5 py-4 border-t border-slate-100">
            <?= $pager->links('users', 'admin_pager') ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
