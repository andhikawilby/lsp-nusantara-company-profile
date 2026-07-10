<?php
/**
 * Reusable image upload field with preview + manual path fallback.
 *
 * IMPORTANT: panggil via view() helper, BUKAN $this->include().
 *   $this->include() di CI4 punya argumen ke-2 yang reserved untuk 3rd-party
 *   template engine — data TIDAK ter-extract ke scope partial. view() helper
 *   memanggil setData() sebelum render, sehingga variabel benar-benar masuk.
 *
 * Pemakaian:
 *   <?= view('admin/partials/image_upload', [
 *       'field'   => 'logo',
 *       'label'   => 'Logo',
 *       'current' => $val('logo'),
 *   ], ['saveData' => false]) ?>
 *
 * Required vars:
 *   - field   (string)  — the DB field name (e.g. 'image' or 'logo')
 *   - label   (string)  — display label
 *   - current (string|null) — currently saved value (path or bare filename)
 *
 * Optional:
 *   - hint        (string)  — additional helper text (HTML allowed)
 *   - required    (bool)    — mark as required
 *   - path_prefix (string)  — folder prefix prepended to bare-filename values
 *                             when resolving preview URL (e.g. 'assets/images/partners/').
 *   - placeholder (string)  — placeholder for the manual-path input
 */
$field       = $field       ?? 'image';
$label       = $label       ?? 'Gambar';
$current     = $current     ?? null;
$hint        = $hint        ?? '';
$required    = $required    ?? false;
$pathPrefix  = $pathPrefix  ?? '';
$placeholder = $placeholder ?? 'assets/uploads/news/foo.jpg';

$resolvePreview = static function (string $val) use ($pathPrefix): string {
    if (preg_match('#^https?://#i', $val)) {
        return $val;
    }
    // Bare filename (no slash) → prepend the consumer's folder; otherwise treat as repo-relative.
    return base_url(str_contains($val, '/') ? $val : $pathPrefix . $val);
};
?>

<div class="space-y-2">
    <label class="block text-sm font-medium text-slate-700"><?= esc($label) ?><?= $required ? ' <span class="text-rose-600">*</span>' : '' ?></label>

    <?php if (! empty($current)): ?>
        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 border border-slate-200">
            <img src="<?= esc($resolvePreview($current)) ?>"
                 alt="preview" class="w-16 h-16 object-cover rounded-md bg-white border border-slate-200"
                 onerror="this.style.display='none';this.nextElementSibling.classList.remove('hidden')">
            <div class="hidden w-16 h-16 rounded-md bg-slate-100 items-center justify-center text-[10px] text-slate-400">Not found</div>
            <div class="min-w-0 flex-1">
                <p class="text-xs text-slate-500">Tersimpan saat ini:</p>
                <p class="text-xs font-mono text-slate-700 truncate"><?= esc($current) ?></p>
            </div>
        </div>
    <?php endif; ?>

    <div>
        <input type="file" name="<?= esc($field) ?>_file" accept="image/jpeg,image/png,image/webp,image/gif"
            class="w-full text-sm text-slate-700 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-medium hover:file:bg-emerald-100 cursor-pointer">
        <p class="text-xs text-slate-500 mt-1">Upload gambar baru (max 5 MB). Format: JPG, PNG, WEBP, GIF.</p>
    </div>

    <details class="text-xs">
        <summary class="cursor-pointer text-slate-500 hover:text-slate-700">Atau isi path manual...</summary>
        <input type="text" name="<?= esc($field) ?>" value="<?= esc(old($field, $current ?? '')) ?>"
            placeholder="<?= esc($placeholder) ?>"
            class="mt-2 w-full px-3 py-2 text-sm font-mono rounded-lg border border-slate-300 focus:border-emerald-500 outline-none">
        <?php if ($hint !== ''): ?><p class="text-xs text-slate-500 mt-1"><?= $hint ?></p><?php endif; ?>
    </details>
</div>
