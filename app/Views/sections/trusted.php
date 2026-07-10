<!-- Trusted By Section -->
<?php
$partnersWithLogo = array_values(array_filter(
    $partners['items'] ?? [],
    fn ($p) => ! empty($p['logo'])
));

// Durasi marquee skala dengan jumlah logo agar kecepatan visual tetap konsisten
// (~4 detik per logo, minimum 20 detik supaya 1-2 logo tidak whoosh).
$marqueeDuration = max(20, count($partnersWithLogo) * 4);

$resolveLogoSrc = static function (string $logo): string {
    if (preg_match('#^https?://#i', $logo)) {
        return $logo;
    }
    return base_url(str_contains($logo, '/') ? $logo : 'assets/images/partners/' . $logo);
};
?>
<section id="trusted" class="relative py-14 lg:py-16 bg-white border-y border-slate-100">
    <div class="container mx-auto px-6 lg:px-12">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-12">

            <!-- Heading -->
            <div class="flex-none lg:w-1/4 text-center lg:text-left" data-aos="fade-right">
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 leading-tight tracking-tight">
                    Telah di Percaya
                    <span class="text-emerald-500"><?= $partners['label'] ?? '0+' ?></span>
                    <br class="hidden lg:block">
                    Mitra
                </h2>
            </div>

            <!-- Partner Logos -->
            <div class="flex-1 w-full min-w-0" data-aos="fade-left" data-aos-delay="150">
                <?php if (! empty($partnersWithLogo)) : ?>
                    <div class="trusted-marquee" style="--marquee-duration: <?= $marqueeDuration ?>s">
                        <div class="trusted-marquee__track">
                            <?php // Render dua kali. Copy-2 di-aria-hidden agar tidak diumumkan ulang oleh screen reader.
                            for ($pass = 0; $pass < 2; $pass++):
                                foreach ($partnersWithLogo as $partner):
                                    $logoSrc = $resolveLogoSrc((string) $partner['logo']);
                            ?>
                                <div class="trusted-marquee__item"
                                     title="<?= esc($partner['subtitle'] ?? $partner['name']) ?>"
                                     <?= $pass === 1 ? 'aria-hidden="true"' : '' ?>>
                                    <img src="<?= esc($logoSrc) ?>"
                                         alt="<?= esc($partner['name']) ?>"
                                         loading="lazy"
                                         class="max-h-full w-auto object-contain"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline-block';">
                                    <span class="text-base lg:text-lg font-black text-slate-700 tracking-tight whitespace-nowrap" style="display:none">
                                        <?= esc($partner['name']) ?>
                                    </span>
                                </div>
                            <?php endforeach; endfor; ?>
                        </div>
                    </div>
                <?php else : ?>
                    <p class="text-center text-sm text-slate-400 italic">
                        Logo mitra belum tersedia. Letakkan file logo di
                        <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">public/assets/images/partners/</code>
                        lalu hubungkan via <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">LspService::getTrustedPartners()</code>.
                    </p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<style>
    .trusted-marquee {
        overflow: hidden;
        /* Fade kedua sisi agar logo "muncul/menghilang" halus, bukan ke-cut. */
        -webkit-mask-image: linear-gradient(to right, transparent 0, #000 6%, #000 94%, transparent 100%);
                mask-image: linear-gradient(to right, transparent 0, #000 6%, #000 94%, transparent 100%);
    }
    .trusted-marquee__track {
        display: flex;
        width: max-content;
        animation: trusted-marquee var(--marquee-duration, 30s) linear infinite;
        will-change: transform;
    }
    .trusted-marquee:hover .trusted-marquee__track {
        animation-play-state: paused;
    }
    /* Spacing per-item via padding (bukan gap) supaya translate -50% mendarat
       persis di awal copy ke-2 → loop seamless tanpa "lompat". */
    .trusted-marquee__item {
        flex: 0 0 auto;
        width: 10rem;
        height: 3.5rem;
        padding: 0 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0.85;
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    .trusted-marquee__item:hover {
        opacity: 1;
        transform: scale(1.05);
    }
    @media (min-width: 1024px) {
        .trusted-marquee__item { width: 12rem; height: 4rem; padding: 0 1.5rem; }
    }
    @keyframes trusted-marquee {
        from { transform: translate3d(0, 0, 0); }
        to   { transform: translate3d(-50%, 0, 0); }
    }
    /* Hormati user yang mematikan animasi di OS settings. */
    @media (prefers-reduced-motion: reduce) {
        .trusted-marquee__track { animation: none; }
    }
</style>
