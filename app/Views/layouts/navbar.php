<!-- Navbar -->
<nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-500 py-4 px-6 md:px-12">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <!-- Logo -->
        <a href="<?= base_url() ?>" class="flex items-center gap-3 group">
            <img src="<?= base_url('assets/images/logo.png') ?>"
                 alt="Logo <?= esc($lsp['name']) ?>"
                 width="1184" height="424"
                 class="h-12 lg:h-14 w-auto object-contain group-hover:scale-105 transition-transform duration-300"
                 decoding="async">
            <!-- <div class="flex flex-col">
                <span class="text-slate-800 font-bold text-lg leading-none tracking-tight group-hover:text-emerald-600 transition-colors"><?= $lsp['name'] ?></span>
                <span class="text-slate-500 text-[10px] uppercase tracking-[0.2em] font-semibold">Sertifikasi Energi</span>
            </div> -->
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden lg:flex items-center gap-8">
            <div class="flex items-center gap-6">
                <a href="<?= base_url() ?>#hero" class="nav-link text-slate-600 hover:text-emerald-600 text-sm font-semibold transition-all relative py-2">Beranda</a>
                <a href="<?= base_url('profil') ?>" class="nav-link text-slate-600 hover:text-emerald-600 text-sm font-semibold transition-all relative py-2">Profil</a>
                <a href="<?= base_url() ?>#schemes" class="nav-link text-slate-600 hover:text-emerald-600 text-sm font-semibold transition-all relative py-2">Skema</a>
                <a href="<?= base_url() ?>#tuk" class="nav-link text-slate-600 hover:text-emerald-600 text-sm font-semibold transition-all relative py-2">TUK</a>
                <a href="<?= base_url('asesor') ?>" class="nav-link text-slate-600 hover:text-emerald-600 text-sm font-semibold transition-all relative py-2">Asesor</a>
                <a href="<?= base_url('informasi') ?>" class="nav-link text-slate-600 hover:text-emerald-600 text-sm font-semibold transition-all relative py-2">Informasi</a>
                <a href="#contact" class="nav-link text-slate-600 hover:text-emerald-600 text-sm font-semibold transition-all relative py-2">Kontak</a>
            </div>

            <div class="h-6 w-[1px] bg-slate-200 mx-2"></div>

            <a href="<?= base_url('asesi') ?>" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-full text-sm font-bold transition-all shadow-lg shadow-emerald-200 hover:shadow-emerald-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4 text-amber-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Cek Sertifikat
            </a>
        </div>

        <!-- Mobile Toggle -->
        <button id="mobile-menu-toggle" class="lg:hidden w-10 h-10 flex flex-col items-center justify-center gap-1.5 focus:outline-none group">
            <span class="w-6 h-0.5 bg-slate-700 transition-all duration-300 group-[.active]:rotate-45 group-[.active]:translate-y-2"></span>
            <span class="w-6 h-0.5 bg-slate-700 transition-all duration-300 group-[.active]:opacity-0"></span>
            <span class="w-6 h-0.5 bg-slate-700 transition-all duration-300 group-[.active]:-rotate-45 group-[.active]:-translate-y-2"></span>
        </button>
    </div>
</nav>

<!-- Mobile Menu Overlay -->
<div id="mobile-menu" class="fixed inset-0 bg-white/98 z-40 backdrop-blur-xl translate-x-full transition-transform duration-500 lg:hidden flex flex-col items-center justify-center gap-8 p-12">
    <a href="#hero"    class="mobile-nav-link text-2xl font-bold text-slate-800 hover:text-emerald-600 transition-colors">Beranda</a>
    <a href="<?= base_url('profil') ?>" class="mobile-nav-link text-2xl font-bold text-slate-800 hover:text-emerald-600 transition-colors">Profil</a>
    <a href="#schemes" class="mobile-nav-link text-2xl font-bold text-slate-800 hover:text-emerald-600 transition-colors">Skema</a>
    <a href="#tuk"     class="mobile-nav-link text-2xl font-bold text-slate-800 hover:text-emerald-600 transition-colors">TUK</a>
    <a href="<?= base_url('asesor') ?>" class="mobile-nav-link text-2xl font-bold text-slate-800 hover:text-emerald-600 transition-colors">Asesor</a>
    <a href="<?= base_url('informasi') ?>" class="mobile-nav-link text-2xl font-bold text-slate-800 hover:text-emerald-600 transition-colors">Informasi</a>
    <a href="#contact" class="mobile-nav-link text-2xl font-bold text-slate-800 hover:text-emerald-600 transition-colors">Kontak</a>

    <div class="w-full h-[1px] bg-emerald-100 my-4"></div>

    <a href="<?= base_url('asesi') ?>" class="mobile-nav-link w-full text-center bg-emerald-600 text-white py-4 rounded-2xl font-bold text-lg shadow-xl shadow-emerald-200 inline-flex items-center justify-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-5 h-5 text-amber-300">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Cek Sertifikat
    </a>
</div>

<style>
    /* Light glass effect for navbar on scroll */
    #navbar.glass {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(16, 185, 129, 0.15);
        box-shadow: 0 4px 24px rgba(16, 185, 129, 0.08);
    }

    /* Underline accent for nav links */
    .nav-link::after {
        background: #10b981;
    }
</style>