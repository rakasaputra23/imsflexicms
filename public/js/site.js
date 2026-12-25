// Slider hero: panah prev/next + autoplay (dimatikan jika pengguna memilih reduced motion).
(function () {
    document.querySelectorAll('.hero-slider').forEach(function (root) {
        var slides = root.querySelectorAll('.hs-slide');
        if (slides.length < 2) return;

        var current = 0;
        var timer = null;
        var seconds = parseInt(root.getAttribute('data-autoplay') || '0', 10);
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function go(n) {
            slides[current].classList.remove('is-active');
            current = (n + slides.length) % slides.length;
            slides[current].classList.add('is-active');
        }

        function start() {
            stop();
            if (seconds > 0 && !reduce) timer = setInterval(function () { go(current + 1); }, seconds * 1000);
        }

        function stop() {
            if (timer) { clearInterval(timer); timer = null; }
        }

        var prev = root.querySelector('.hs-prev');
        var next = root.querySelector('.hs-next');
        if (prev) prev.addEventListener('click', function () { go(current - 1); start(); });
        if (next) next.addEventListener('click', function () { go(current + 1); start(); });

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        start();
    });
})();

// Carousel produk: tombol menggeser satu kartu.
document.querySelectorAll('.ps-panel').forEach(function (root) {
    var track = root.querySelector('.ps-track');
    root.querySelectorAll('.ps-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var card = track.querySelector('.ps-card');
            if (card) track.scrollBy({ left: Number(btn.dataset.dir) * (card.offsetWidth + 24), behavior: 'smooth' });
        });
    });
});
