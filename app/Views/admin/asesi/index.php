<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php $today = date('Y-m-d'); ?>

<div class="bg-white rounded-xl border border-slate-200">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-semibold text-slate-900">Daftar Sertifikat Asesi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Data sertifikat yang sudah diterbitkan.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <form method="GET" class="flex items-center gap-2">
                <select name="status"
                    class="px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    <option value="">Semua status</option>
                    <option value="active"  <?= $status === 'active'  ? 'selected' : '' ?>>Aktif</option>
                    <option value="expired" <?= $status === 'expired' ? 'selected' : '' ?>>Expired</option>
                </select>
                <input type="text" name="q" value="<?= esc($q) ?>"
                    placeholder="Cari nama, no blanko, sertifikat..."
                    class="px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none w-56">
                <button type="submit" class="px-3 py-2 text-sm rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300">Filter</button>
            </form>
            <a href="<?= site_url('admin/asesi/template') ?>"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-sm font-medium transition"
               title="Download template Excel sebagai contoh format data">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Template
            </a>
            <a href="<?= site_url('admin/asesi/import') ?>"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-sm font-medium transition"
               title="Import data asesi dari file Excel">
                <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                Import Excel
            </a>
            <a href="<?= site_url('admin/asesi/create') ?>"
               class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">
                + Tambah
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Nama / No Blanko</th>
                    <th class="text-left px-5 py-3 font-semibold">No Sertifikat</th>
                    <th class="text-left px-5 py-3 font-semibold">Skema</th>
                    <th class="text-left px-5 py-3 font-semibold">Berlaku</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-right px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($list)): ?>
                    <tr><td colspan="6" class="text-center py-12 text-slate-500">Tidak ada data.</td></tr>
                <?php else: foreach ($list as $a): ?>
                    <?php $expired = $a['tanggal_berakhir'] < $today; ?>
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-slate-900"><?= esc($a['nama']) ?></p>
                            <p class="text-xs text-slate-500 font-mono"><?= esc($a['no_blanko']) ?></p>
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-slate-700"><?= esc($a['no_sertifikat']) ?></td>
                        <td class="px-5 py-3 text-slate-600"><?= esc($a['skema_sertifikat']) ?></td>
                        <td class="px-5 py-3 text-slate-600 text-xs">
                            <?= esc($a['tanggal_sertifikat']) ?> <span class="text-slate-400">→</span> <?= esc($a['tanggal_berakhir']) ?>
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-medium <?= $expired ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' ?>">
                                <?= $expired ? 'Expired' : 'Aktif' ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="<?= site_url('admin/asesi/edit/' . $a['id']) ?>"
                                   class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                <form method="POST" action="<?= site_url('admin/asesi/delete/' . $a['id']) ?>"
                                      class="inline" onsubmit="return confirm('Hapus sertifikat ini?');">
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
            <?= $pager->links('asesi', 'admin_pager') ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>