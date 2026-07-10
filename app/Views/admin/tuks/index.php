<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded-xl border border-slate-200">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-semibold text-slate-900">Daftar TUK</h2>
            <p class="text-xs text-slate-500 mt-0.5">Tempat Uji Kompetensi terdaftar.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" class="flex">
                <input type="text" name="q" value="<?= esc($q) ?>"
                    placeholder="Cari kode, nama, kota..."
                    class="px-3 py-2 text-sm rounded-l-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none w-56">
                <button type="submit" class="px-3 py-2 text-sm rounded-r-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-l-0 border-slate-300">Cari</button>
            </form>
            <a href="<?= site_url('admin/tuks/create') ?>"
               class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
                + Tambah
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Kode / Tipe</th>
                    <th class="text-left px-5 py-3 font-semibold">Nama</th>
                    <th class="text-left px-5 py-3 font-semibold">Kota</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-right px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($list)): ?>
                    <tr><td colspan="5" class="text-center py-12 text-slate-500">Tidak ada data TUK.</td></tr>
                <?php else: foreach ($list as $t): ?>
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-5 py-3">
                            <p class="font-mono text-xs text-slate-700"><?= esc($t['code']) ?></p>
                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[11px] bg-sky-50 text-sky-700"><?= esc($t['type']) ?></span>
                        </td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-slate-900"><?= esc($t['name']) ?></p>
                            <p class="text-xs text-slate-500 line-clamp-1"><?= esc($t['address']) ?></p>
                        </td>
                        <td class="px-5 py-3 text-slate-600"><?= esc($t['city']) ?></td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium <?= $t['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                <?= $t['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="<?= site_url('admin/tuks/edit/' . $t['id']) ?>" class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                <form method="POST" action="<?= site_url('admin/tuks/delete/' . $t['id']) ?>" class="inline" onsubmit="return confirm('Hapus TUK ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="px-2 py-1 rounded text-xs text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pager): ?>
        <div class="px-5 py-4 border-t border-slate-100">
            <?= $pager->links('tuks', 'admin_pager') ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>