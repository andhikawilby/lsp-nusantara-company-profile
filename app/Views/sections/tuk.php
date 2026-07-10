<!-- TUK Section -->
<section id="tuk" class="py-16 bg-gradient-to-b from-emerald-50 via-white to-emerald-50 relative overflow-hidden">
    <!-- Subtle glow -->
    <div class="absolute top-0 right-0 w-80 h-80 bg-emerald-100/50 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-50/80 rounded-full blur-[80px] pointer-events-none"></div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">

        <!-- Header -->
        <div class="max-w-3xl mb-10" data-aos="fade-up">
            <h2 class="text-xs lg:text-sm font-black uppercase tracking-[0.4em] text-emerald-600 mb-3">Lokasi Uji Kompetensi</h2>
            <h3 class="text-2xl lg:text-4xl font-black text-slate-900 leading-tight mb-4 tracking-tighter">
                Tempat Uji <span class="text-emerald-500 italic font-serif serif-italic">Kompetensi</span>
            </h3>
            <p class="text-slate-700 text-base font-medium leading-relaxed">
                LSP Energi Nusantara memiliki <?= count($tuks) ?> Tempat Uji Kompetensi (TUK) yang tersebar di wilayah Jabodetabek untuk memudahkan pelaksanaan asesmen kompetensi.
            </p>
        </div>

        <?php $useSwiperDesktop = count($tuks) > 3; ?>

        <!-- TUK Cards -->
        <?php if($useSwiperDesktop): ?>
        <!-- Swiper mode (> 3 TUK) -->
        <div class="swiper tukSwiper overflow-visible">
            <div class="swiper-wrapper">
                <?php foreach($tuks as $i => $tuk): ?>
                <div class="swiper-slide h-auto">
                    <?= view('sections/_tuk_card', ['tuk' => $tuk, 'i' => $i]) ?>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination-tuk flex justify-center gap-2 mt-10"></div>
        </div>

        <?php else: ?>
        <!-- Grid mode (≤ 3 TUK) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach($tuks as $i => $tuk): ?>
            <?= view('sections/_tuk_card', ['tuk' => $tuk, 'i' => $i]) ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php if($useSwiperDesktop): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".tukSwiper", {
            slidesPerView: 1.15,
            spaceBetween: 16,
            grabCursor: true,
            pagination: {
                el: ".swiper-pagination-tuk",
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                }
            }
        });
    });
</script>
<?php endif; ?>

<style>
    .swiper-pagination-tuk .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        background: #94a3b8 !important;
        opacity: 0.5;
        border-radius: 4px;
        transition: all 0.3s ease;
    }
    .swiper-pagination-tuk .swiper-pagination-bullet-active {
        background: #10b981 !important;
        opacity: 1;
        width: 24px;
    }
    .serif-italic {
        font-family: 'Times New Roman', Times, serif;
    }
</style>
