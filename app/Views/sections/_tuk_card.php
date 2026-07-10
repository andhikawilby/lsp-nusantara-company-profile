<div class="group relative bg-gradient-to-br from-white to-emerald-50/40 border border-emerald-200/60 rounded-2xl p-5 shadow-lg shadow-emerald-100 hover:shadow-xl hover:shadow-emerald-200/70 hover:border-emerald-300 transition-all duration-300 flex flex-col h-full" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">

    <!-- Top Row: Kode & Badge Jenis -->
    <div class="flex items-center justify-between mb-4">
        <span class="text-[10px] font-black uppercase tracking-[0.15em] text-emerald-500 bg-emerald-50 border border-emerald-100 px-2.5 py-1 rounded-full">
            <?= $tuk['code'] ?>
        </span>
        <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-full
            <?= $tuk['type'] === 'Mandiri'
                ? 'bg-lime-50 text-lime-600 border border-lime-100'
                : 'bg-amber-50 text-amber-600 border border-amber-100' ?>">
            <?= $tuk['type'] ?>
        </span>
    </div>

    <!-- Nomor Urut dekoratif -->
    <div class="text-5xl font-black text-emerald-100 group-hover:text-emerald-200 transition-colors leading-none mb-3 select-none">
        <?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?>
    </div>

    <!-- Nama TUK (fixed 2-line height) -->
    <h4 class="text-slate-900 font-extrabold text-sm leading-snug mb-3 group-hover:text-emerald-700 transition-colors tracking-tight line-clamp-2 min-h-[2.625rem]">
        <?= $tuk['name'] ?>
    </h4>

    <!-- Alamat (selalu menempel ke bawah) -->
    <div class="flex gap-3 mt-auto pt-3 border-t border-emerald-50">
        <div class="shrink-0 mt-0.5 w-7 h-7 rounded-lg bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white group-hover:border-emerald-500 transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-slate-600 text-xs font-semibold leading-relaxed line-clamp-2 min-h-[2.25rem]"><?= $tuk['address'] ?></p>
            <p class="text-emerald-500 text-[10px] font-black uppercase tracking-widest mt-1 truncate"><?= $tuk['city'] ?></p>
        </div>
    </div>

</div>
