<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Flow -->
    <div class="bg-white rounded-xl border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Alur Pendaftaran</h2>
                <p class="text-xs text-slate-500 mt-0.5">Step-by-step pendaftaran asesi.</p>
            </div>
            <a href="<?= site_url('admin/information/flow/create') ?>" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">+ Tambah</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold w-20">Step</th>
                        <th class="text-left px-5 py-3 font-semibold">Judul</th>
                        <th class="text-left px-5 py-3 font-semibold">Deskripsi</th>
                        <th class="text-left px-5 py-3 font-semibold">Icon</th>
                        <th class="text-right px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($flows)): ?>
                        <tr><td colspan="5" class="text-center py-8 text-slate-500">Belum ada langkah alur.</td></tr>
                    <?php else: foreach ($flows as $f): ?>
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-5 py-3">
                                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 font-bold text-xs"><?= esc($f['step']) ?></span>
                            </td>
                            <td class="px-5 py-3 font-medium text-slate-900"><?= esc($f['title']) ?></td>
                            <td class="px-5 py-3 text-slate-600 text-xs max-w-md line-clamp-2"><?= esc($f['description']) ?></td>
                            <td class="px-5 py-3 text-xs font-mono text-slate-500"><?= esc($f['icon']) ?></td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex gap-1">
                                    <a href="<?= site_url('admin/information/flow/edit/' . $f['id']) ?>" class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                    <form method="POST" action="<?= site_url('admin/information/flow/delete/' . $f['id']) ?>" class="inline" onsubmit="return confirm('Hapus langkah ini?');">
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
    </div>

    <!-- Requirements -->
    <div class="bg-white rounded-xl border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Dokumen Persyaratan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Dokumen utama dan pendukung asesi.</p>
            </div>
            <a href="<?= site_url('admin/information/req/create') ?>" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">+ Tambah</a>
        </div>
        <?php
            $reqGrouped = [];
            foreach ($requirements as $r) { $reqGrouped[$r['category']][] = $r; }
            foreach ($reqCategories as $cat):
                $items = $reqGrouped[$cat] ?? [];
        ?>
            <div class="px-5 py-3 bg-slate-50/50 border-t border-slate-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500"><?= esc($cat) ?></p>
            </div>
            <ul class="divide-y divide-slate-100">
                <?php if (empty($items)): ?>
                    <li class="px-5 py-3 text-sm text-slate-500">Belum ada item.</li>
                <?php else: foreach ($items as $r): ?>
                    <li class="px-5 py-3 flex items-center justify-between gap-3">
                        <span class="text-sm text-slate-700"><?= esc($r['item']) ?></span>
                        <div class="inline-flex gap-1 shrink-0">
                            <a href="<?= site_url('admin/information/req/edit/' . $r['id']) ?>" class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                            <form method="POST" action="<?= site_url('admin/information/req/delete/' . $r['id']) ?>" class="inline" onsubmit="return confirm('Hapus dokumen?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="px-2 py-1 rounded text-xs text-rose-700 hover:bg-rose-50">Hapus</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; endif; ?>
            </ul>
        <?php endforeach; ?>
    </div>

    <!-- Rights & Obligations -->
    <div class="bg-white rounded-xl border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Hak & Kewajiban Asesi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Hak yang diterima dan kewajiban yang harus dipenuhi.</p>
            </div>
            <a href="<?= site_url('admin/information/ro/create') ?>" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">+ Tambah</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 divide-x divide-slate-100">
            <?php foreach (['rights' => $rights, 'obligations' => $obligations] as $type => $items): ?>
                <div>
                    <div class="px-5 py-3 bg-slate-50/50 border-b border-slate-100">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500"><?= esc($roTypes[$type]) ?></p>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        <?php if (empty($items)): ?>
                            <li class="px-5 py-3 text-sm text-slate-500">Belum ada item.</li>
                        <?php else: foreach ($items as $r): ?>
                            <li class="px-5 py-3 flex items-start justify-between gap-3">
                                <span class="text-sm text-slate-700"><?= esc($r['item']) ?></span>
                                <div class="inline-flex gap-1 shrink-0">
                                    <a href="<?= site_url('admin/information/ro/edit/' . $r['id']) ?>" class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                    <form method="POST" action="<?= site_url('admin/information/ro/delete/' . $r['id']) ?>" class="inline" onsubmit="return confirm('Hapus item?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-2 py-1 rounded text-xs text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        <?php endforeach; endif; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
