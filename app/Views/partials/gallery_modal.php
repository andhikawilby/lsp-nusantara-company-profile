<!-- Gallery Lightbox Modal — bind via data-gallery-trigger -->
<div id="galleryModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/90 backdrop-blur-sm p-4 lg:p-8" role="dialog" aria-modal="true" aria-labelledby="galleryModalTitle">
    <!-- Close button -->
    <button id="galleryClose" type="button" aria-label="Tutup galeri"
            class="absolute top-4 right-4 lg:top-6 lg:right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white flex items-center justify-center transition-all backdrop-blur">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <!-- Prev -->
    <button id="galleryPrev" type="button" aria-label="Foto sebelumnya"
            class="absolute left-3 lg:left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white flex items-center justify-center transition-all backdrop-blur">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
        </svg>
    </button>

    <!-- Next -->
    <button id="galleryNext" type="button" aria-label="Foto berikutnya"
            class="absolute right-3 lg:right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white flex items-center justify-center transition-all backdrop-blur">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
        </svg>
    </button>

    <!-- Content -->
    <figure class="relative max-w-5xl w-full mx-auto flex flex-col items-center">
        <div class="w-full bg-slate-900 rounded-2xl overflow-hidden border border-white/10 shadow-2xl">
            <img id="galleryImage" src="" alt=""
                 class="w-full h-auto max-h-[75vh] object-contain"
                 decoding="async">
        </div>
        <figcaption class="text-center mt-5 max-w-2xl">
            <h3 id="galleryModalTitle" class="text-white font-bold text-base lg:text-lg leading-tight"></h3>
            <p id="galleryModalDesc" class="text-slate-300 text-xs lg:text-sm mt-1.5 leading-relaxed"></p>
            <p id="galleryModalCount" class="text-slate-400 text-[10px] uppercase tracking-[0.3em] mt-3 font-semibold"></p>
        </figcaption>
    </figure>
</div>

<script>
(function () {
    const modal     = document.getElementById('galleryModal');
    if (!modal) return;
    const imgEl     = document.getElementById('galleryImage');
    const titleEl   = document.getElementById('galleryModalTitle');
    const descEl    = document.getElementById('galleryModalDesc');
    const countEl   = document.getElementById('galleryModalCount');
    const closeBtn  = document.getElementById('galleryClose');
    const prevBtn   = document.getElementById('galleryPrev');
    const nextBtn   = document.getElementById('galleryNext');

    let triggers = [];
    let current  = 0;

    function refreshTriggers() {
        triggers = Array.from(document.querySelectorAll('[data-gallery-trigger]'));
    }

    function open(index) {
        if (!triggers.length) refreshTriggers();
        if (!triggers.length) return;
        current = (index + triggers.length) % triggers.length;
        const el = triggers[current];
        imgEl.src   = el.dataset.image;
        imgEl.alt   = el.dataset.desc || el.dataset.title || '';
        titleEl.textContent = el.dataset.title || '';
        descEl.textContent  = el.dataset.desc  || '';
        countEl.textContent = `Foto ${current + 1} dari ${triggers.length}`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function close() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        imgEl.src = '';
    }

    function next() { open(current + 1); }
    function prev() { open(current - 1); }

    // Bind triggers (event delegation — works for items added later too)
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-gallery-trigger]');
        if (!trigger) return;
        e.preventDefault();
        refreshTriggers();
        const idx = triggers.indexOf(trigger);
        if (idx >= 0) open(idx);
    });

    closeBtn.addEventListener('click', close);
    nextBtn.addEventListener('click', next);
    prevBtn.addEventListener('click', prev);

    // Backdrop click
    modal.addEventListener('click', function (e) {
        if (e.target === modal) close();
    });

    // Keyboard
    document.addEventListener('keydown', function (e) {
        if (modal.classList.contains('hidden')) return;
        if (e.key === 'Escape')      close();
        if (e.key === 'ArrowRight')  next();
        if (e.key === 'ArrowLeft')   prev();
    });
})();
</script>
