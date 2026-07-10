<?php $pager->setSurroundCount(2); ?>
<nav aria-label="Pagination" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <p class="text-xs text-slate-500">
        Halaman <?= $pager->getCurrentPageNumber() ?> dari <?= $pager->getPageCount() ?>
        · Total <?= $pager->getTotal() ?> entri
    </p>
    <ul class="inline-flex gap-1">
        <?php if ($pager->hasPrevious()): ?>
            <li>
                <a href="<?= esc($pager->getPrevious()) ?>"
                   class="px-3 py-1.5 rounded-lg text-xs border border-slate-200 text-slate-600 hover:bg-slate-100">‹ Prev</a>
            </li>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
            <li>
                <a href="<?= esc($link['uri']) ?>"
                   class="px-3 py-1.5 rounded-lg text-xs border <?= $link['active'] ? 'bg-emerald-600 text-white border-emerald-600' : 'border-slate-200 text-slate-600 hover:bg-slate-100' ?>">
                    <?= esc($link['title']) ?>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if ($pager->hasNext()): ?>
            <li>
                <a href="<?= esc($pager->getNext()) ?>"
                   class="px-3 py-1.5 rounded-lg text-xs border border-slate-200 text-slate-600 hover:bg-slate-100">Next ›</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
