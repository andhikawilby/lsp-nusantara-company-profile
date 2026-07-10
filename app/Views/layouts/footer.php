<!-- Footer Section -->
<footer id="contact" class="bg-slate-900 pt-14 pb-8 relative overflow-hidden border-t border-emerald-800/30">
    <!-- Background Decor -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-emerald-500/5 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-600/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">

            <!-- Column 1: Brand & About -->
            <div class="space-y-8">
                <a href="<?= base_url() ?>" class="inline-flex items-center group">
                    <div class="bg-white rounded-xl p-2.5 shadow-lg shadow-emerald-900/40 transition-transform duration-300 group-hover:scale-105">
                        <img src="<?= base_url('assets/images/logo.png') ?>"
                             alt="Logo <?= esc($lsp['name']) ?>"
                             width="1184" height="424"
                             class="h-12 w-auto object-contain"
                             loading="lazy" decoding="async">
                    </div>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed font-medium">
                    Lembaga Sertifikasi Profesi Pihak Ketiga (LSP-P3) terlisensi BNSP yang berdedikasi untuk menciptakan tenaga kerja kompeten dan berdaya saing di industri energi nasional.
                </p>
                <div class="flex items-center gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-slate-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-slate-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.85-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Column 2: Navigation -->
            <div>
                <h4 class="text-white font-extrabold mb-5 tracking-tight">Navigasi</h4>
                <ul class="space-y-3">
                    <li><a href="#hero"    class="text-slate-400 hover:text-emerald-400 transition-colors text-sm font-medium">Beranda</a></li>
                    <li><a href="#about"   class="text-slate-400 hover:text-emerald-400 transition-colors text-sm font-medium">Profil Lembaga</a></li>
                    <li><a href="#schemes" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm font-medium">Skema Sertifikasi</a></li>
                    <li><a href="#tuk"     class="text-slate-400 hover:text-emerald-400 transition-colors text-sm font-medium">Tempat Uji Kompetensi</a></li>
                    <li><a href="#contact" class="text-slate-400 hover:text-emerald-400 transition-colors text-sm font-medium">Kontak Kami</a></li>
                </ul>
            </div>

            <!-- Column 3: Contacts -->
            <div>
                <h4 class="text-white font-extrabold mb-5 tracking-tight">Hubungi Kami</h4>
                <ul class="space-y-4">
                    <li class="flex gap-4">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                        </div>
                        <p class="text-slate-400 text-sm leading-relaxed font-medium"><?= $lsp['address'] ?></p>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <p class="text-slate-400 text-sm font-medium"><?= $lsp['email'] ?></p>
                    </li>
                    <li class="flex gap-4">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                        </div>
                        <p class="text-slate-400 text-sm font-medium"><?= $lsp['phone']['primary'] ?></p>
                    </li>
                </ul>
            </div>

            <!-- Column 4: Certification Info -->
            <div class="space-y-6">
                <h4 class="text-white font-extrabold tracking-tight mb-4">Status Lisensi</h4>
                <div class="relative p-4 rounded-xl bg-gradient-to-br from-lime-500/10 to-white/5 border border-lime-500/20 space-y-3 overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-lime-500/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="relative">
                        <p class="text-[10px] text-lime-300/70 uppercase font-black tracking-widest mb-1">Lisensi BNSP</p>
                        <p class="text-lime-300 text-xs font-bold"><?= $lsp['license_number'] ?></p>
                    </div>
                    <div class="relative pt-3 border-t border-white/10">
                        <p class="text-[10px] text-lime-300/70 uppercase font-black tracking-widest mb-1">Nomor SK</p>
                        <p class="text-lime-300 text-xs font-bold leading-tight"><?= $lsp['sk_number'] ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-lime-400 animate-pulse shadow-[0_0_8px_rgba(52,211,153,0.6)]"></div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">Terakreditasi BNSP</span>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright -->
        <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-6">
            <p class="text-slate-500 text-[11px] font-medium tracking-wide">
                &copy; <?= date('Y') ?> <span class="text-slate-300 font-bold"><?= $lsp['name'] ?></span>. All Rights Reserved.
            </p>
            <div class="flex items-center gap-6 text-[11px] font-medium text-slate-500 tracking-wide">
                <a href="#" class="hover:text-emerald-400 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-emerald-400 transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
