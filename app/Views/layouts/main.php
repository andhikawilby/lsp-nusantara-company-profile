<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $seo            = $seo ?? [];
    $siteName       = $lsp['name'];
    $seoTitle       = $seo['title']       ?? ($siteName . ' — Sertifikasi Kompetensi Energi Berlisensi BNSP');
    $seoDescription = $seo['description'] ?? $lsp['hero_subtitle'];
    $seoKeywords    = $seo['keywords']    ?? 'LSP Energi Nusantara, sertifikasi kompetensi energi, BNSP, LSP-P3, auditor energi, manajer energi, ketenagalistrikan, ' . $lsp['license_number'];
    $seoCanonical   = $seo['canonical']   ?? base_url(uri_string());
    $seoOgImage     = $seo['og_image']    ?? base_url($lsp['images']['og'] ?? 'assets/images/hero/hero-bg.jpg');
    $seoOgType      = $seo['og_type']     ?? 'website';
    $phoneE164      = '+62' . ltrim(str_replace('-', '', $lsp['phone']['primary']), '0');
    $orgSchema      = [
        '@context'      => 'https://schema.org',
        '@type'         => 'Organization',
        'name'          => $lsp['name'],
        'alternateName' => 'LSPEN',
        'description'   => $lsp['hero_subtitle'],
        'url'           => base_url(),
        'logo'          => base_url('assets/images/logo.png'),
        'telephone'     => $phoneE164,
        'email'         => $lsp['email'],
        'foundingDate'  => $lsp['established'],
        'address'       => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Jl. Raya Parpostel Perum Sapta Pesona, Jl. Delima RW No.08 RT 06, Jatiluhur',
            'addressLocality' => 'Bekasi',
            'addressRegion'   => 'Jawa Barat',
            'postalCode'      => '17425',
            'addressCountry'  => 'ID',
        ],
        'contactPoint' => [[
            '@type'             => 'ContactPoint',
            'telephone'         => $phoneE164,
            'contactType'       => 'customer service',
            'availableLanguage' => 'Indonesian',
        ]],
    ];
    ?>

    <!-- Primary Meta -->
    <title><?= esc($seoTitle) ?></title>
    <meta name="title"       content="<?= esc($seoTitle) ?>">
    <meta name="description" content="<?= esc($seoDescription) ?>">
    <meta name="keywords"    content="<?= esc($seoKeywords) ?>">
    <meta name="robots"      content="index, follow">
    <meta name="language"    content="Indonesian">
    <meta name="author"      content="<?= esc($siteName) ?>">

    <!-- Canonical -->
    <link rel="canonical" href="<?= esc($seoCanonical) ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/images/favicon-32.png') ?>">
    <link rel="icon" type="image/png" sizes="256x256" href="<?= base_url('assets/images/favicon-256.png') ?>">
    <link rel="apple-touch-icon" sizes="256x256" href="<?= base_url('assets/images/favicon-256.png') ?>">

    <!-- Open Graph -->
    <meta property="og:type"        content="<?= esc($seoOgType) ?>">
    <meta property="og:url"         content="<?= esc($seoCanonical) ?>">
    <meta property="og:title"       content="<?= esc($seoTitle) ?>">
    <meta property="og:description" content="<?= esc($seoDescription) ?>">
    <meta property="og:image"       content="<?= esc($seoOgImage) ?>">
    <meta property="og:locale"      content="id_ID">
    <meta property="og:site_name"   content="<?= esc($siteName) ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:url"         content="<?= esc($seoCanonical) ?>">
    <meta name="twitter:title"       content="<?= esc($seoTitle) ?>">
    <meta name="twitter:description" content="<?= esc($seoDescription) ?>">
    <meta name="twitter:image"       content="<?= esc($seoOgImage) ?>">

    <!-- Geo -->
    <meta name="geo.region"   content="ID-JB">
    <meta name="geo.placename" content="Bekasi, Jawa Barat">
    <meta name="geo.position" content="-6.2297;106.9925">
    <meta name="ICBM"         content="-6.2297, 106.9925">

    <!-- JSON-LD: Organization -->
    <script type="application/ld+json">
    <?= json_encode($orgSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>

    <!-- Preload LCP hero background -->
    <link rel="preload" as="image" href="<?= base_url($lsp['images']['hero_bg'] ?? 'assets/images/hero/hero-bg.jpg') ?>" fetchpriority="high">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"></noscript>

    <!-- Tailwind (compiled, minified) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.min.css') ?>">

    <!-- Vendor CSS (self-hosted) -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/aos/aos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/swiper/swiper-bundle.min.css') ?>">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

    <style>
        [aos] {
            pointer-events: none;
        }
        .aos-animate {
            pointer-events: auto;
        }
    </style>
</head>
<body class="bg-white text-slate-900 font-sans overflow-x-hidden">

    <!-- Navbar -->
    <?= $this->include('layouts/navbar') ?>

    <!-- Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <?= $this->include('layouts/footer') ?>

    <!-- Vendor JS (self-hosted, deferred) -->
    <script defer src="<?= base_url('assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/aos/aos.js') ?>"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 0,
        });

        // Navbar Scroll Effect
        const navbar = document.getElementById('navbar');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.mobile-nav-link');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('glass', 'py-3', 'shadow-2xl');
                navbar.classList.remove('py-4');
            } else {
                navbar.classList.remove('glass', 'py-3', 'shadow-2xl');
                navbar.classList.add('py-4');
            }
        });

        // Mobile Menu Toggle
        mobileMenuToggle.addEventListener('click', () => {
            mobileMenuToggle.classList.toggle('active');
            mobileMenu.classList.toggle('translate-x-full');
            document.body.classList.toggle('overflow-hidden');
        });

        // Close Mobile Menu on Link Click
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenuToggle.classList.remove('active');
                mobileMenu.classList.add('translate-x-full');
                document.body.classList.remove('overflow-hidden');
            });
        });

        // Parallax Effect for Backgrounds — progress-based, clamped, no overshoot
        const heroBg    = document.getElementById('hero-bg');
        const detailsBg = document.getElementById('details-bg');

        // Returns -1..1 representing how the section is traversed across the viewport.
        // -1 = section just entered viewport (from below), 0 = centered, 1 = just left (to top)
        function sectionProgress(section) {
            const rect = section.getBoundingClientRect();
            const vh   = window.innerHeight;
            const total = rect.height + vh;
            const traveled = vh - rect.top;
            const p = (traveled / total) * 2 - 1;
            return Math.max(-1, Math.min(1, p));
        }

        // Max pixel offset for parallax. Must be <= scale buffer.
        // scale(1.3) -> 15% buffer per side. For ~600px section that's ~90px headroom.
        const PARALLAX_MAX = 90;

        function updateParallax() {
            if (heroBg) {
                const p = sectionProgress(heroBg.closest('section'));
                heroBg.style.transform = `translate3d(0, ${p * PARALLAX_MAX}px, 0) scale(1.3)`;
            }
            if (detailsBg) {
                const p = sectionProgress(detailsBg.parentElement);
                detailsBg.style.transform = `translate3d(0, ${p * PARALLAX_MAX}px, 0) scale(1.3)`;
            }
        }

        let parallaxTicking = false;
        window.addEventListener('scroll', () => {
            if (!parallaxTicking) {
                requestAnimationFrame(() => {
                    updateParallax();
                    parallaxTicking = false;
                });
                parallaxTicking = true;
            }
        }, { passive: true });

        // Initial paint
        updateParallax();
    </script>
</body>
</html>
