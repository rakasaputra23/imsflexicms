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

// Peta dunia: slide negara + kartu yang bisa diklik, autoplay 6 detik, berhenti saat disorot/difokuskan.
document.querySelectorAll('[data-wm]').forEach(function (root) {
    var slides = [].slice.call(root.querySelectorAll('.wm-slide'));
    var cards = [].slice.call(root.querySelectorAll('.wm-card'));
    if (slides.length < 2) return;

    var current = 0, timer = null;
    var seconds = parseInt(root.getAttribute('data-autoplay') || '0', 10);
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function restartBar() {
        var c = cards[current];
        c.classList.remove('is-active');
        void c.offsetWidth; // paksa reflow agar animasi bar mulai dari awal
        c.classList.add('is-active');
    }
    function go(n, dir) {
        // Arah datang slide: kanan untuk "berikutnya", kiri untuk "sebelumnya".
        root.style.setProperty('--wm-from', (dir || 1) > 0 ? '80px' : '-80px');
        current = (n + slides.length) % slides.length;
        slides.forEach(function (s, i) { s.hidden = i !== current; });
        cards.forEach(function (c, i) {
            c.classList.toggle('is-active', i === current);
            c.setAttribute('aria-pressed', i === current ? 'true' : 'false');
        });
        restartBar();
    }
    function stop() {
        if (timer) { clearInterval(timer); timer = null; }
        root.classList.add('is-paused');
    }
    function start() {
        stop();
        if (seconds > 0 && !reduce) {
            root.classList.remove('is-paused');
            restartBar();
            timer = setInterval(function () { go(current + 1); }, seconds * 1000);
        }
    }

    var prev = root.querySelector('.wm-prev'), next = root.querySelector('.wm-next');
    if (prev) prev.addEventListener('click', function () { go(current - 1, -1); start(); });
    if (next) next.addEventListener('click', function () { go(current + 1); start(); });
    cards.forEach(function (c, i) { c.addEventListener('click', function () { go(i, i < current ? -1 : 1); start(); }); });

    // Geser dengan jari di layar sentuh.
    var area = root.querySelector('.wm-slides'), startX = null;
    area.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    area.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        startX = null;
        if (Math.abs(dx) < 50) return;
        var dir = dx < 0 ? 1 : -1;
        go(current + dir, dir);
        start();
    });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    start();
});

// Tab halaman Organisasi. Tanpa JavaScript semua panel tetap tampil berurutan.
document.querySelectorAll('[data-org]').forEach(function (root) {
    var tabs = [].slice.call(root.querySelectorAll('[role="tab"]'));
    var panels = [].slice.call(root.querySelectorAll('[role="tabpanel"]'));

    function show(n) {
        tabs.forEach(function (t, i) {
            t.setAttribute('aria-selected', i === n ? 'true' : 'false');
            t.tabIndex = i === n ? 0 : -1;
            panels[i].hidden = i !== n;
        });
    }

    tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { show(i); });
        t.addEventListener('keydown', function (e) {
            if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
            var n = (i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
            show(n);
            tabs[n].focus();
        });
    });

    root.classList.add('is-ready');
    show(0);
});

// Header: dropdown bahasa (sentuh/klik), Esc menutup menu, label berfungsi dengan keyboard.
(function () {
    var lang = document.querySelector('.lang');
    var btn = lang && lang.querySelector('.lang-btn');
    function closeLang() {
        if (!lang) return;
        lang.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
    }
    if (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = lang.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) { if (!lang.contains(e.target)) closeLang(); });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeLang();
            var nav = document.getElementById('nav-toggle');
            if (nav && nav.checked) { nav.checked = false; var b = document.querySelector('.nav-burger'); if (b) b.focus(); }
        }
    });
    document.querySelectorAll('.nav-burger, .nav-close, .sub-toggle').forEach(function (el) {
        el.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); el.click(); }
        });
    });
    // Di HP, mengetuk nama menu yang punya submenu membuka/menutup submenu (bukan hanya panahnya).
    var mobile = window.matchMedia('(max-width: 1110px)');
    document.querySelectorAll('.nav-list > li.has-sub > a').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var check = a.parentNode.querySelector('.sub-check');
            if (!mobile.matches || !check) return;
            e.preventDefault();
            check.checked = !check.checked;
        });
    });
    // Pindah ke tautan menu: tutup sidebar mobile.
    document.querySelectorAll('.nav-list a').forEach(function (a) {
        a.addEventListener('click', function (e) {
            if (e.defaultPrevented) return;
            var nav = document.getElementById('nav-toggle');
            if (nav) nav.checked = false;
        });
    });
})();

// Animasi masuk: section di bawah layar muncul pelan-pelan saat di-scroll. Dilewati bila reduced motion.
(function () {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce || !('IntersectionObserver' in window)) return;

    var sections = [].slice.call(document.querySelectorAll('main .sec')).slice(1);
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

    sections.forEach(function (sec) {
        // Yang sudah terlihat saat halaman dibuka tidak dianimasikan (hindari berkedip).
        if (sec.getBoundingClientRect().top < window.innerHeight * 0.92) return;
        sec.classList.add('rv');
        io.observe(sec);
    });
})();
