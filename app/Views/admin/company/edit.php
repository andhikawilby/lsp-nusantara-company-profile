<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $val = function ($field, $default = '') use ($item) {
        return old($field, $item[$field] ?? $default);
    };
    $sectors = json_decode($item['sectors'] ?? '[]', true) ?: [];
    $misi    = json_decode($item['misi']    ?? '[]', true) ?: [];
    $images  = json_decode($item['images']  ?? '{}', true) ?: [];
    $imageKeys = ['hero_bg','hero_pic','og','detail_bg','detail_pic1','detail_pic2','detail_pic3'];
?>

<div class="space-y-6">
    <form method="POST" action="<?= site_url('admin/company/edit') ?>" enctype="multipart/form-data" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Identitas -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
            <h3 class="text-sm font-semibold text-slate-900">Identitas</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama LSP <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" value="<?= esc($val('name')) ?>" required
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">No. Lisensi BNSP</label>
                    <input type="text" name="license_number" value="<?= esc($val('license_number')) ?>"
                        class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">No. SK</label>
                    <input type="text" name="sk_number" value="<?= esc($val('sk_number')) ?>"
                        class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe LSP</label>
                    <input type="text" name="type" value="<?= esc($val('type')) ?>"
                        placeholder="LSP Pihak Ketiga (LSP-P3)"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tahun Berdiri</label>
                    <input type="text" name="established" value="<?= esc($val('established')) ?>" maxlength="10"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat</label>
                    <textarea name="address" rows="2"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc($val('address')) ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="<?= esc($val('email')) ?>"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Telp Utama</label>
                        <input type="text" name="phone_primary" value="<?= esc($val('phone_primary')) ?>"
                            class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Telp Cadangan</label>
                        <input type="text" name="phone_secondary" value="<?= esc($val('phone_secondary')) ?>"
                            class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Sektor (pisahkan dengan koma)</label>
                    <input type="text" name="sectors" value="<?= esc(implode(', ', $sectors)) ?>"
                        placeholder="Energi, Audit Energi, Ketenagalistrikan"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>
            </div>
        </div>

        <!-- Hero & Brand -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
            <h3 class="text-sm font-semibold text-slate-900">Hero & Brand (Halaman Publik)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Tagline</label>
                    <input type="text" name="tagline" value="<?= esc($val('tagline')) ?>"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Hero Title</label>
                    <input type="text" name="hero_title" value="<?= esc($val('hero_title')) ?>"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="3"
                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc($val('hero_subtitle')) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Visi Misi -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
            <h3 class="text-sm font-semibold text-slate-900">Visi & Misi</h3>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Visi</label>
                <textarea name="visi" rows="3"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc($val('visi')) ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Misi (satu poin per baris)</label>
                <textarea name="misi" rows="6"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:border-emerald-500 outline-none"><?= esc(implode("\n", $misi)) ?></textarea>
                <p class="text-xs text-slate-500 mt-1">Tekan Enter untuk poin baru.</p>
            </div>
        </div>

        <!-- Images -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
            <h3 class="text-sm font-semibold text-slate-900">Gambar Hero & Detail</h3>
            <p class="text-xs text-slate-500 -mt-3">Upload gambar untuk masing-masing slot, atau biarkan kosong untuk pakai gambar yang sudah ada.</p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <?php foreach ($imageKeys as $k): ?>
                    <div class="p-4 rounded-lg border border-slate-200 space-y-2">
                        <p class="text-sm font-semibold text-slate-700"><?= esc($k) ?></p>

                        <?php if (! empty($images[$k])): ?>
                            <div class="flex items-center gap-2 p-2 rounded bg-slate-50">
                                <img src="<?= preg_match('/^https?:\/\//', $images[$k]) ? esc($images[$k]) : base_url(esc($images[$k])) ?>"
                                     class="w-12 h-12 object-cover rounded border border-slate-200 bg-white"
                                     onerror="this.style.display='none'">
                                <p class="text-xs font-mono text-slate-700 truncate flex-1"><?= esc($images[$k]) ?></p>
                            </div>
                        <?php endif; ?>

                        <input type="file" name="images_file[<?= esc($k) ?>]" accept="image/*"
                            class="w-full text-xs text-slate-700 file:mr-2 file:py-1.5 file:px-2.5 file:rounded file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-medium hover:file:bg-emerald-100 cursor-pointer">

                        <details class="text-xs">
                            <summary class="cursor-pointer text-slate-500 hover:text-slate-700">Path manual</summary>
                            <input type="text" name="images[<?= esc($k) ?>]"
                                value="<?= esc($images[$k] ?? '') ?>"
                                placeholder="assets/images/hero/hero-bg.jpg"
                                class="mt-1 w-full px-2 py-1.5 text-xs font-mono rounded border border-slate-300 focus:border-emerald-500 outline-none">
                        </details>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="<?= site_url('admin') ?>" class="text-sm text-slate-600 hover:text-slate-900">← Kembali</a>
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm transition">
                Simpan Perubahan
            </button>
        </div>
    </form>

    <!-- Legalitas -->
    <div class="bg-white rounded-xl border border-slate-200">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-slate-900">Legalitas</h3>
                <p class="text-xs text-slate-500 mt-0.5">Sertifikat lisensi, SK, NPWP, AHU dll.</p>
            </div>
            <a href="<?= site_url('admin/company/legalitas/create') ?>"
               class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium shadow-sm">+ Tambah</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold">Judul</th>
                        <th class="text-left px-5 py-3 font-semibold">Label / Nilai</th>
                        <th class="text-left px-5 py-3 font-semibold">Penerbit</th>
                        <th class="text-right px-5 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($legalitas)): ?>
                        <tr><td colspan="4" class="text-center py-10 text-slate-500">Belum ada legalitas.</td></tr>
                    <?php else: foreach ($legalitas as $l): ?>
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-5 py-3 font-medium text-slate-900"><?= esc($l['title']) ?></td>
                            <td class="px-5 py-3">
                                <span class="text-xs text-slate-500"><?= esc($l['label']) ?>:</span>
                                <span class="font-mono text-xs text-slate-700"><?= esc($l['value']) ?></span>
                            </td>
                            <td class="px-5 py-3 text-slate-600"><?= esc($l['issuer']) ?></td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex gap-1">
                                    <a href="<?= site_url('admin/company/legalitas/edit/' . $l['id']) ?>" class="px-2 py-1 rounded text-xs text-emerald-700 hover:bg-emerald-50">Edit</a>
                                    <form method="POST" action="<?= site_url('admin/company/legalitas/delete/' . $l['id']) ?>" class="inline" onsubmit="return confirm('Hapus legalitas ini?');">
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
</div>

<?= $this->endSection() ?>
