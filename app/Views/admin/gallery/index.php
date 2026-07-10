<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="bg-white rounded-xl border border-slate-200">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="font-semibold text-slate-900">Galeri</h2>
            <p class="text-xs text-slate-500 mt-0.5">Foto kegiatan, fasilitas, dan dokumentasi.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" class="flex">
                <input type="text" name="q" value="<?= esc($q) ?>"
                    placeholder="Cari judul..."
                    class="px-3 py-2 text-sm rounded-l-lg border border-slate-300 focus:border-emerald-500 outline-none w-56">
                <button type="submit" class="px-3 py-2 text-sm rounded-r-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-l-0 border-slate-300">Cari</button>
            </form>
            <a href="<?= site_url('admin/gallery/create') ?>"
               class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">+ Tambah</a>
        </div>
    </div>

    <div class="p-5">
        <?php if (empty($list)): ?>
            <p class="text-center py-12 text-slate-500">Belum ada foto.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php foreach ($list as $g): ?>
                    <div class="group relative rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition">
                        <div class="aspect-video bg-slate-100 overflow-hidden">
                            <img src="<?= base_url(esc($g['image'])) ?>" alt="<?= esc($g['title']) ?>"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
                                class="w-full h-full object-cover">
                            <div class="hidden w-full h-full items-center justify-center text-slate-400 text-xs font-mono">
                                Image not found
                            </div>
                        </div>
                        <div class="p-3">
                            <p class="font-medium text-sm text-slate-900 line-clamp-1"><?= esc($g['title']) ?></p>
                            <?php if (! empty($g['description'])): ?>
                                <p class="text-xs text-slate-500 line-clamp-2 mt-0.5"><?= esc($g['description']) ?></p>
                            <?php endif; ?>
                            <div class="flex items-center justify-between mt-2">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] <?= $g['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                    <?= $g['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                                <div class="inline-flex gap-1">
                                    <a href="<?= site_url('admin/gallery/edit/' . $g['id']) ?>" class="px-2 py-0.5 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                    <form method="POST" action="<?= site_url('admin/gallery/delete/' . $g['id']) ?>" class="inline" onsubmit="return confirm('Hapus foto?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-2 py-0.5 rounded text-xs text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($pager): ?>
        <div class="px-5 py-4 border-t border-slate-100">
            <?= $pager->links('gallery', 'admin_pager') ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
