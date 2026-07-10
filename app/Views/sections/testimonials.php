<!-- Testimonials Section -->
<section id="testimonials" class="py-16 bg-gradient-to-b from-emerald-50 via-white to-emerald-50 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 left-0 w-full h-full pointer-events-none">
        <div class="absolute top-1/2 left-0 -translate-y-1/2 w-64 h-64 bg-emerald-200/40 rounded-full blur-[120px]"></div>
        <div class="absolute top-1/2 right-0 -translate-y-1/2 w-64 h-64 bg-emerald-100/60 rounded-full blur-[120px]"></div>
    </div>

    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto mb-10" data-aos="fade-up">
            <h2 class="text-xs lg:text-sm font-black uppercase tracking-[0.4em] text-emerald-600 mb-3">Testimoni Alumni</h2>
            <h3 class="text-2xl lg:text-4xl font-black text-slate-900 leading-tight mb-4 tracking-tighter">
                Apa Kata <span class="text-emerald-500 italic font-serif serif-italic">Profesional</span> Tentang Kami
            </h3>
        </div>

        <!-- Swiper Container -->
        <div class="swiper testimonialSwiper max-w-5xl mx-auto overflow-visible">
            <div class="swiper-wrapper">
                <?php foreach($testimonials as $testimonial): ?>
                <div class="swiper-slide h-auto">
                    <div class="p-6 rounded-2xl bg-gradient-to-br from-white to-emerald-50/40 border border-emerald-200/60 shadow-lg shadow-emerald-100 hover:shadow-xl hover:shadow-emerald-200/70 transition-shadow duration-500 h-full flex flex-col relative group overflow-hidden">
                        <!-- Quote Icon Decor -->
                        <div class="absolute top-5 right-5 text-emerald-100 group-hover:text-emerald-200 transition-colors duration-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-14 h-14" viewBox="0 0 24 24">
                                <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V12C14.017 12.5523 13.5693 13 13.017 13H12.017V4H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM2.01697 21L2.01697 18C2.01697 16.8954 2.9124 16 4.01697 16H7.01697C7.56925 16 8.01697 15.5523 8.01697 15V9C8.01697 8.44772 7.56925 8 7.01697 8H3.01697C2.46468 8 2.01697 8.44772 2.01697 9V12C2.01697 12.5523 1.56925 13 1.01697 13H0.0169678V4H10.017V15C10.017 18.3137 7.33066 21 4.01697 21H2.01697Z" />
                            </svg>
                        </div>

                        <!-- Content -->
                        <div class="relative z-10 flex flex-col h-full">
                            <p class="text-sm md:text-base text-slate-600 font-medium leading-relaxed mb-6 italic">
                                "<?= $testimonial['content'] ?>"
                            </p>

                            <div class="flex items-center gap-3 mt-auto pt-4 border-t border-emerald-50">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-600 text-sm font-black uppercase shrink-0">
                                    <?= substr($testimonial['name'], 0, 1) ?>
                                </div>
                                <div>
                                    <h4 class="text-slate-900 font-extrabold tracking-tight text-sm"><?= $testimonial['name'] ?></h4>
                                    <p class="text-emerald-600 text-[10px] font-black uppercase tracking-widest mt-0.5"><?= $testimonial['role'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination-testimoni flex justify-center gap-2 mt-16"></div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".testimonialSwiper", {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            grabCursor: true,
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination-testimoni",
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 1.5,
                    centeredSlides: true,
                    spaceBetween: 40,
                },
                1024: {
                    slidesPerView: 2,
                    centeredSlides: false,
                    spaceBetween: 40,
                }
            }
        });
    });
</script>

<style>
    .swiper-pagination-testimoni .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        background: #94a3b8 !important;
        opacity: 0.5;
        transition: all 0.3s ease;
        border-radius: 4px;
    }
    .swiper-pagination-testimoni .swiper-pagination-bullet-active {
        background: #10b981 !important;
        opacity: 1;
        width: 32px;
    }
    .serif-italic {
        font-family: 'Times New Roman', Times, serif;
    }
</style>