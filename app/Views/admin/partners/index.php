<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded-xl border border-slate-200">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-semibold text-slate-900">Mitra & Partner</h2>
            <p class="text-xs text-slate-500 mt-0.5">Instansi, BUMN, swasta, asosiasi & TUK internal.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <form method="GET" class="flex items-center gap-2">
                <select name="category" class="px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <option value="">Semua kategori</option>
                    <?php foreach ($categories as $key => $label): ?>
                        <option value="<?= esc($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="q" value="<?= esc($q) ?>"
                    placeholder="Cari nama..."
                    class="px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none w-48">
                <button type="submit" class="px-3 py-2 text-sm rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300">Filter</button>
            </form>
            <a href="<?= site_url('admin/partners/create') ?>"
               class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">+ Tambah</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Mitra</th>
                    <th class="text-left px-5 py-3 font-semibold">Kategori</th>
                    <th class="text-left px-5 py-3 font-semibold">Logo</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-right px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($list)): ?>
                    <tr><td colspan="5" class="text-center py-12 text-slate-500">Tidak ada mitra.</td></tr>
                <?php else: foreach ($list as $p): ?>
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-slate-900"><?= esc($p['name']) ?></p>
                            <?php if (! empty($p['subtitle'])): ?>
                                <p class="text-xs text-slate-500 line-clamp-1"><?= esc($p['subtitle']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 text-slate-600 text-xs"><?= esc($categories[$p['category']] ?? '—') ?></td>
                        <td class="px-5 py-3">
                            <?php if (! empty($p['logo'])): ?>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] bg-emerald-50 text-emerald-700">✓ <?= esc($p['logo']) ?></span>
                            <?php else: ?>
                                <span class="text-xs text-slate-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium <?= $p['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                <?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="<?= site_url('admin/partners/edit/' . $p['id']) ?>" class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                <form method="POST" action="<?= site_url('admin/partners/delete/' . $p['id']) ?>" class="inline" onsubmit="return confirm('Hapus mitra ini?');">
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
            <?= $pager->links('partners', 'admin_pager') ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
