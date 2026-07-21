<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — LSP Energi Nusantara</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/favicon-32.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.min.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <style>
        html, body { height: 100%; margin: 0; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; background: #f8fafc; }

        .login-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
        }
        @media (min-width: 1024px) {
            .login-shell { grid-template-columns: 1fr 1fr; }
        }
        .login-aside { position: relative; overflow: hidden; color: #fff; }

        .login-main {
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            padding: 2rem 2rem;           /* mobile: jarak tepi 2rem */
        }
        @media (min-width: 640px) {
            .login-main { padding: 2.5rem 3.5rem; } /* tablet: horizontal 3.5rem */
        }
        @media (min-width: 1024px) {
            .login-main { padding: 3rem 5rem; }     /* desktop: horizontal 5rem ← jarak utama */
        }

        .login-card {
            width: 100%;
            max-width: 24rem;
            margin-inline: auto;
            box-sizing: border-box;
        }

        .field-wrap { position: relative; }
        .field-icon {
            position: absolute;
            top: 0; bottom: 0; left: 0;
            display: flex; align-items: center;
            padding-left: 0.875rem;
            pointer-events: none;
        }
        .field-toggle {
            position: absolute;
            top: 0; bottom: 0; right: 0;
            display: flex; align-items: center;
            padding-right: 0.875rem;
        }
        .field-input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            background: #fff;
            outline: none;
            font-size: 0.875rem;
            transition: border-color .15s, box-shadow .15s;
        }
        .field-input.with-toggle { padding-right: 3rem; }
        .field-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .field-input:-webkit-autofill,
        .field-input:-webkit-autofill:hover,
        .field-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #fff inset;
            box-shadow: 0 0 0 1000px #fff inset;
            -webkit-text-fill-color: #0f172a;
            caret-color: #0f172a;
            transition: background-color 99999s ease-out;
        }

        /* Animated mesh gradient background for left panel */
        .mesh-bg {
            background:
                radial-gradient(ellipse at 20% 20%, rgba(16, 185, 129, 0.55) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 30%, rgba(20, 184, 166, 0.45) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(5, 150, 105, 0.5) 0%, transparent 50%),
                #064e3b;
        }

        /* Subtle floating animation for blobs */
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%      { transform: translate(20px, -15px) scale(1.05); }
            66%      { transform: translate(-15px, 20px) scale(0.95); }
        }
        .blob { animation: float 14s ease-in-out infinite; }
        .blob-2 { animation-delay: -7s; }

        /* Caps-lock indicator */
        .caps-on .caps-warn { display: inline-flex !important; }

        /* Simple grid pattern overlay */
        .grid-pattern {
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>
<body class="min-h-full bg-slate-50">

<div class="login-shell min-h-screen grid lg:grid-cols-2">

    <aside class="login-aside hidden lg:flex relative mesh-bg text-white overflow-hidden">
        <div class="absolute inset-0 grid-pattern opacity-60"></div>

        <!-- Decorative blobs -->
        <div class="blob absolute -top-32 -left-24 w-80 h-80 rounded-full bg-emerald-400/20 blur-3xl"></div>
        <div class="blob blob-2 absolute -bottom-32 -right-20 w-96 h-96 rounded-full bg-teal-400/20 blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between p-12 w-full">
            <!-- Top: Logo + brand -->
            <div>
                <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-white/10 ring-1 ring-white/20 backdrop-blur flex items-center justify-center group-hover:bg-white/15 transition">
                        <span class="text-white font-extrabold text-lg">L</span>
                    </div>
                    <div class="leading-tight">
                        <p class="font-semibold text-white">LSP Energi Nusantara</p>
                        <p class="text-xs text-emerald-200/80">Admin Panel</p>
                    </div>
                </a>
            </div>

            <!-- Middle: Headline + features -->
            <div class="space-y-8 my-12">
                <div>
                    <h2 class="text-4xl font-extrabold leading-tight">
                        Kelola sertifikasi <br>
                        <span class="bg-gradient-to-r from-emerald-200 to-teal-100 text-transparent bg-clip-text">profesional energi.</span>
                    </h2>
                    <p class="text-emerald-100/80 mt-4 text-sm leading-relaxed max-w-md">
                        Panel administrasi terpadu untuk mengelola data skema, asesi, asesor, TUK, mitra, dan publikasi LSP Energi Nusantara.
                    </p>
                </div>

                <ul class="space-y-3 max-w-md">
                    <?php foreach ([
                        ['Manajemen Skema & Sertifikat',  'Kelola 5+ skema BNSP beserta unit kompetensi dan persyaratan asesi.'],
                        ['Tracking Sertifikat Asesi',     'Pantau masa berlaku sertifikat dan dapatkan alert untuk yang akan expired.'],
                        ['Konten & Publikasi',            'Update berita, galeri, dan testimoni publik secara real-time.'],
                    ] as $f): ?>
                        <li class="flex gap-3">
                            <div class="shrink-0 w-6 h-6 rounded-full bg-emerald-400/20 ring-1 ring-emerald-300/40 flex items-center justify-center mt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white"><?= esc($f[0]) ?></p>
                                <p class="text-xs text-emerald-100/70 mt-0.5"><?= esc($f[1]) ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Bottom: Footer -->
            <div class="flex items-center justify-between text-xs text-emerald-100/60">
                <p>&copy; <?= date('Y') ?> LSP Energi Nusantara</p>
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                        Lisensi BNSP aktif
                    </span>
                </div>
            </div>
        </div>
    </aside>

    <!-- ─── RIGHT: Form Panel ───────────────────────────────────────── -->
    <main class="login-main flex items-center justify-center">
        <div class="login-card">

            <!-- Mobile branding (only shown on small screens) -->
            <div class="lg:hidden text-center mb-8">
                <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-600/30">
                        <span class="text-white font-extrabold">L</span>
                    </div>
                    <span class="font-semibold text-slate-900">LSP Energi Nusantara</span>
                </a>
                <p class="text-xs uppercase tracking-widest text-emerald-700 font-semibold">Admin Panel</p>
            </div>

            <!-- Title -->
            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Selamat datang kembali</h1>
                <p class="text-sm text-slate-500 mt-2">Masuk ke dashboard untuk melanjutkan.</p>
            </div>

            <!-- Flash messages -->
            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="mb-5 flex items-start gap-3 p-3.5 rounded-xl bg-rose-50 border border-rose-200">
                    <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-rose-800 leading-snug"><?= esc(session()->getFlashdata('error')) ?></p>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div role="alert" class="mb-5 flex items-start gap-3 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-emerald-800 leading-snug"><?= esc(session()->getFlashdata('success')) ?></p>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" action="<?= site_url('admin/login') ?>" class="space-y-5" id="loginForm">
                <?= csrf_field() ?>

                <div>
                    <label for="login" class="block text-sm font-medium text-slate-700 mb-2">Username atau Email</label>
                    <div class="field-wrap relative">
                        <span class="field-icon absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input type="text" id="login" name="login"
                            value="<?= esc(old('login')) ?>"
                            autocomplete="username" autofocus required
                            placeholder="superadmin"
                            class="field-input w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition text-sm placeholder-slate-400">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                        <span class="caps-warn hidden items-center gap-1 text-xs text-amber-600 font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5 19h14a2 2 0 001.84-2.75L13.74 4a2 2 0 00-3.5 0L3.16 16.25A2 2 0 005 19z"/></svg>
                            Caps Lock aktif
                        </span>
                    </div>
                    <div class="field-wrap relative">
                        <span class="field-icon absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input type="password" id="password" name="password"
                            autocomplete="current-password" required
                            placeholder="••••••••"
                            class="field-input with-toggle w-full pl-11 pr-12 py-3 rounded-xl border border-slate-200 bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition text-sm placeholder-slate-400">
                        <button type="button" id="togglePassword"
                            class="field-toggle absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition"
                            aria-label="Tampilkan password">
                            <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" id="submitBtn"
                    class="group w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold text-sm shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/40 transition disabled:opacity-60 disabled:cursor-not-allowed">
                    <svg id="btnSpinner" class="hidden animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                    </svg>
                    <span id="btnText">Masuk ke Dashboard</span>
                    <svg class="w-4 h-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </button>
            </form>

            <!-- Footer link -->
            <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-1 text-slate-500 hover:text-emerald-600 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke situs publik
                </a>
                <p class="text-slate-400">v1.0</p>
            </div>
        </div>
    </main>
</div>

<script>
(function () {
    const passwordInput  = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeOpen        = document.getElementById('eyeOpen');
    const eyeClosed      = document.getElementById('eyeClosed');
    const form           = document.getElementById('loginForm');
    const submitBtn      = document.getElementById('submitBtn');
    const btnText        = document.getElementById('btnText');
    const btnSpinner     = document.getElementById('btnSpinner');
    const body           = document.body;

    // Password show/hide
    togglePassword.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        eyeOpen.classList.toggle('hidden', isPassword);
        eyeClosed.classList.toggle('hidden', !isPassword);
        togglePassword.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
    });

    // Caps Lock detection on password field
    const checkCaps = (e) => {
        const on = e.getModifierState && e.getModifierState('CapsLock');
        body.classList.toggle('caps-on', !!on);
    };
    passwordInput.addEventListener('keydown', checkCaps);
    passwordInput.addEventListener('keyup',   checkCaps);
    passwordInput.addEventListener('focus',   checkCaps);
    passwordInput.addEventListener('blur', () => body.classList.remove('caps-on'));

    let submitted = false;
    let watchdog  = null;

    const setLoading = (on) => {
        submitBtn.disabled  = on;
        btnText.textContent = on ? 'Memproses...' : 'Masuk ke Dashboard';
        btnSpinner.classList.toggle('hidden', !on);
    };

    form.addEventListener('submit', (e) => {
        if (submitted) {
            e.preventDefault();
            return;
        }
        submitted = true;

        setTimeout(() => setLoading(true), 0);

        watchdog = setTimeout(() => {
            submitted = false;
            setLoading(false);
        }, 15000);
    });

    window.addEventListener('pageshow', (e) => {
        if (e.persisted || submitted) {
            if (watchdog) clearTimeout(watchdog);
            submitted = false;
            setLoading(false);
        }
    });
})();
</script>

</body>
</html>
