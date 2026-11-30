/* WYD — interações do tema default (sem dependências) */
(function () {
    'use strict';

    var doc = document.documentElement;
    doc.classList.remove('no-js');

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function $all(sel, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(sel));
    }

    /* ---------- Header: sombra ao rolar ---------- */
    var header = document.querySelector('[data-wyd-header]');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ---------- Drawer mobile ---------- */
    var drawer = document.querySelector('[data-wyd-drawer]');
    function setDrawer(open) {
        if (!drawer) return;
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.style.overflow = open ? 'hidden' : '';
    }
    $all('[data-wyd-drawer-open]').forEach(function (b) {
        b.addEventListener('click', function () { setDrawer(true); });
    });
    $all('[data-wyd-drawer-close]').forEach(function (b) {
        b.addEventListener('click', function () { setDrawer(false); });
    });

    /* ---------- Dropdown do usuário ---------- */
    $all('[data-wyd-dropdown]').forEach(function (box) {
        var btn = box.querySelector('[data-wyd-dropdown-toggle]');
        if (!btn) return;
        btn.addEventListener('click', function (ev) {
            ev.stopPropagation();
            var open = !box.classList.contains('is-open');
            box.classList.toggle('is-open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function (ev) {
            if (!box.contains(ev.target)) {
                box.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    });

    document.addEventListener('keydown', function (ev) {
        if (ev.key !== 'Escape') return;
        setDrawer(false);
        $all('[data-wyd-dropdown].is-open').forEach(function (b) { b.classList.remove('is-open'); });
        $all('[data-wyd-modal]').forEach(closeModal);
    });

    /* ---------- Toasts ---------- */
    $all('[data-wyd-toast]').forEach(function (t) {
        var kill = function () {
            t.classList.add('is-leaving');
            setTimeout(function () { t.remove(); }, 320);
        };
        var btn = t.querySelector('[data-wyd-toast-close]');
        if (btn) btn.addEventListener('click', kill);
        setTimeout(kill, 6500);
    });

    /* ---------- Rotator genérico (hero, notícias, slider) ----------
       <div data-wyd-rotator data-interval="6000">
         <div data-slide>...</div>
         <button data-dot="0"></button>
         <button data-prev></button> <button data-next></button>
         <div data-caption="0">...</div>
       </div>
    */
    function Rotator(root) {
        var slides = $all('[data-slide]', root);
        if (!slides.length) return;
        var dots = $all('[data-dot]', root);
        var caps = $all('[data-caption]', root);
        var interval = parseInt(root.getAttribute('data-interval') || '6500', 10);
        var index = 0;
        var timer = null;

        function go(i) {
            index = (i + slides.length) % slides.length;
            slides.forEach(function (s, n) {
                var on = n === index;
                s.classList.toggle('is-active', on);
                s.setAttribute('aria-hidden', on ? 'false' : 'true');
            });
            dots.forEach(function (d, n) {
                d.classList.toggle('is-active', n === index);
                d.setAttribute('aria-current', n === index ? 'true' : 'false');
            });
            caps.forEach(function (c) {
                c.classList.toggle('is-visible', parseInt(c.getAttribute('data-caption'), 10) === index);
            });
        }
        function play() {
            stop();
            if (slides.length > 1 && !reduce) {
                timer = setInterval(function () { go(index + 1); }, interval);
            }
        }
        function stop() {
            if (timer) clearInterval(timer);
            timer = null;
        }

        dots.forEach(function (d) {
            d.addEventListener('click', function () {
                go(parseInt(d.getAttribute('data-dot'), 10));
                play();
            });
        });
        $all('[data-prev]', root).forEach(function (b) {
            b.addEventListener('click', function () { go(index - 1); play(); });
        });
        $all('[data-next]', root).forEach(function (b) {
            b.addEventListener('click', function () { go(index + 1); play(); });
        });
        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', play);

        // swipe
        var x0 = null;
        root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
        root.addEventListener('touchend', function (e) {
            if (x0 === null) return;
            var dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 40) { go(index + (dx < 0 ? 1 : -1)); play(); }
            x0 = null;
        });

        go(0);
        play();
    }
    $all('[data-wyd-rotator]').forEach(Rotator);

    /* ---------- Modal (slider modal) ---------- */
    function closeModal(m) {
        if (!m || m.hidden) return;
        m.hidden = true;
        try { sessionStorage.setItem('wyd-modal-' + (m.getAttribute('data-key') || ''), '1'); } catch (e) {}
    }
    $all('[data-wyd-modal]').forEach(function (m) {
        var key = 'wyd-modal-' + (m.getAttribute('data-key') || '');
        var seen = false;
        try { seen = sessionStorage.getItem(key) === '1'; } catch (e) {}
        if (!seen) {
            setTimeout(function () { m.hidden = false; }, 700);
        }
        $all('[data-wyd-modal-close]', m).forEach(function (b) {
            b.addEventListener('click', function () { closeModal(m); });
        });
        m.addEventListener('click', function (ev) {
            if (ev.target === m) closeModal(m);
        });
    });

    /* ---------- Reveal ao rolar ---------- */
    var reveals = $all('.wyd-reveal');
    if (reveals.length && 'IntersectionObserver' in window && !reduce) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('is-in');
                    io.unobserve(en.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        reveals.forEach(function (el) { io.observe(el); });
    } else {
        reveals.forEach(function (el) { el.classList.add('is-in'); });
    }

    /* ---------- Contadores ---------- */
    var counters = $all('[data-count]');
    if (counters.length && 'IntersectionObserver' in window && !reduce) {
        var fmt = function (n) { return n.toLocaleString('pt-BR'); };
        var co = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                var el = en.target;
                co.unobserve(el);
                var target = parseInt(el.getAttribute('data-count'), 10) || 0;
                var suffix = el.getAttribute('data-suffix') || '';
                var t0 = null;
                var dur = 1200;
                var step = function (ts) {
                    if (!t0) t0 = ts;
                    var p = Math.min(1, (ts - t0) / dur);
                    var eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = fmt(Math.round(target * eased)) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) { co.observe(el); });
    }
})();
