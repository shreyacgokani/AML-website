/**
 * Ananta Motors — Main JavaScript
 * Scroll reveals via IntersectionObserver, GSAP for hero + counters,
 * custom cursor, micro-interactions
 */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', init);

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function init() {
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
        }
        initPageLoader();
        initMobileMenu();
        initScrollReveal();
        initCustomCursor();
        initMagneticButtons();
        initSmoothNavbar();
        initCounterAnimation();
        initGallery();
        initGalleryTabs();
        initHeroGlow();
    }

    // ─── Hero Cursor Glow (green sun with lag) ──────────────────────
    function initHeroGlow() {
        var hero = document.querySelector('.ananta-hero');
        var glow = document.getElementById('anantaHeroGlow');
        if (!hero || !glow || reducedMotion) return;

        var targetX = 0, targetY = 0, curX = 0, curY = 0;
        var started = false, rafId = null;
        var ease = 0.05; // lower = more lag (~0.5-0.6s trail)

        function render() {
            curX += (targetX - curX) * ease;
            curY += (targetY - curY) * ease;
            glow.style.transform = 'translate3d(' + curX + 'px,' + curY + 'px,0) translate(-50%,-50%)';
            if (Math.abs(targetX - curX) > 0.5 || Math.abs(targetY - curY) > 0.5) {
                rafId = requestAnimationFrame(render);
            } else {
                rafId = null;
            }
        }

        hero.addEventListener('mousemove', function (e) {
            var rect = hero.getBoundingClientRect();
            targetX = e.clientX - rect.left;
            targetY = e.clientY - rect.top;
            if (!started) {
                started = true;
                curX = targetX;
                curY = targetY;
            }
            hero.classList.add('glow-active');
            if (!rafId) rafId = requestAnimationFrame(render);
        }, { passive: true });

        hero.addEventListener('mouseleave', function () {
            hero.classList.remove('glow-active');
        });
    }

    // ─── Mobile Menu Toggle ─────────────────────────────────────────
    function initMobileMenu() {
        var burger = document.getElementById('anantaBurger');
        var nav = document.getElementById('anantaNav');
        if (!burger || !nav) return;

        burger.addEventListener('click', function () {
            burger.classList.toggle('active');
            nav.classList.toggle('active');
            document.body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                burger.classList.remove('active');
                nav.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // ─── Page Loader ────────────────────────────────────────────────
    function initPageLoader() {
        var loader = document.querySelector('.ananta-loader');
        if (!loader) return;

        function hideLoader() {
            if (loader.classList.contains('loaded')) return;
            loader.classList.add('loaded');
            setTimeout(function () {
                loader.style.display = 'none';
                document.body.style.overflow = '';
                animateHero();
            }, 500);
        }

        if (document.readyState === 'complete') {
            hideLoader();
        } else {
            window.addEventListener('load', hideLoader);
        }
        setTimeout(hideLoader, 3000);
    }

    // ─── Hero Entrance Animation ────────────────────────────────────
    function animateHero() {
        var hero = document.querySelector('.ananta-hero');
        if (!hero) return;

        if (typeof gsap !== 'undefined') {
            var tl = gsap.timeline({ defaults: { ease: 'power3.out', clearProps: 'all' } });
            tl.fromTo('.ananta-hero__label',  { y: 30,  opacity: 0 }, { y: 0, opacity: 1, duration: 0.6 })
              .fromTo('.ananta-hero__title',   { y: 60,  opacity: 0 }, { y: 0, opacity: 1, duration: 0.8 }, '-=0.3')
              .fromTo('.ananta-hero__subtitle',{ y: 40,  opacity: 0 }, { y: 0, opacity: 1, duration: 0.6 }, '-=0.4')
              .fromTo('.ananta-hero__cta',     { y: 30,  opacity: 0 }, { y: 0, opacity: 1, duration: 0.5 }, '-=0.3')
              .fromTo('.ananta-hero__image',   { x: 60,  opacity: 0 }, { x: 0, opacity: 1, duration: 0.8 }, '-=0.5')
              .fromTo('.ananta-hero__search',  { y: 40,  opacity: 0 }, { y: 0, opacity: 1, duration: 0.7 }, '-=0.4');
        }
    }

    // ─── Scroll Reveal — IntersectionObserver (bulletproof) ─────────
    function initScrollReveal() {
        var elements = document.querySelectorAll('[data-animate]');
        if (!elements.length) return;

        if (!('IntersectionObserver' in window)) {
            elements.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        elements.forEach(function (el) {
            observer.observe(el);
        });

        document.querySelectorAll('.ananta-line').forEach(function (line) {
            var lineObs = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        lineObs.unobserve(e.target);
                    }
                });
            }, { threshold: 0.1 });
            lineObs.observe(line);
        });
    }

    // ─── Custom Cursor ──────────────────────────────────────────────
    function initCustomCursor() {
        if (window.innerWidth < 1024) return;

        var cursor = document.createElement('div');
        cursor.className = 'ananta-cursor';
        document.body.appendChild(cursor);

        var mx = 0, my = 0, cx = 0, cy = 0;

        document.addEventListener('mousemove', function (e) {
            mx = e.clientX;
            my = e.clientY;
        });

        function render() {
            cx += (mx - cx) * 0.15;
            cy += (my - cy) * 0.15;
            cursor.style.left = cx - 10 + 'px';
            cursor.style.top = cy - 10 + 'px';
            requestAnimationFrame(render);
        }
        render();

        document.querySelectorAll('a, button, .ananta-btn, input, select, .ananta-tilt').forEach(function (el) {
            el.addEventListener('mouseenter', function () { cursor.classList.add('ananta-cursor--hover'); });
            el.addEventListener('mouseleave', function () { cursor.classList.remove('ananta-cursor--hover'); });
        });
    }

    // ─── Magnetic Buttons ───────────────────────────────────────────
    function initMagneticButtons() {
        if (window.innerWidth < 1024) return;

        document.querySelectorAll('.ananta-magnetic').forEach(function (btn) {
            btn.addEventListener('mousemove', function (e) {
                var rect = btn.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;
                btn.style.transform = 'translate(' + (x * 0.3) + 'px, ' + (y * 0.3) + 'px)';
            });
            btn.addEventListener('mouseleave', function () {
                btn.style.transform = 'translate(0, 0)';
            });
        });
    }

    // ─── Navbar: Fixed on scroll with subtle shadow ─────────────────
    function initSmoothNavbar() {
        var header = document.querySelector('.ananta-header');
        if (!header) return;

        window.addEventListener('scroll', function () {
            if (window.pageYOffset > 20) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        }, { passive: true });
    }

    // ─── Product Gallery (Swiper) ──────────────────────────────────
    function initGallery() {
        var mainEl = document.getElementById('anantaGalleryMain');
        var thumbsEl = document.getElementById('anantaGalleryThumbs');
        if (!mainEl || typeof Swiper === 'undefined') return;

        var thumbsSwiper = null;
        if (thumbsEl) {
            thumbsSwiper = new Swiper(thumbsEl, {
                spaceBetween: 8,
                slidesPerView: 5,
                freeMode: true,
                watchSlidesProgress: true,
                breakpoints: { 0: { slidesPerView: 4 }, 768: { slidesPerView: 5 } },
            });
        }

        new Swiper(mainEl, {
            spaceBetween: 0,
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            thumbs: thumbsSwiper ? { swiper: thumbsSwiper } : undefined,
            keyboard: { enabled: true },
        });
    }

    // ─── Gallery / 360° Tab Switching ───────────────────────────────
    function initGalleryTabs() {
        var tabs = document.querySelectorAll('.ananta-sc__tab');
        if (!tabs.length) return;

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.getAttribute('data-tab');
                tabs.forEach(function (t) { t.classList.remove('active'); });
                tab.classList.add('active');

                var photos = document.getElementById('anantaPhotos');
                var viewer = document.getElementById('ananta360View');
                if (target === '360view' && viewer) {
                    if (photos) photos.style.display = 'none';
                    viewer.style.display = 'block';
                } else {
                    if (photos) photos.style.display = 'block';
                    if (viewer) viewer.style.display = 'none';
                }
            });
        });
    }

    // ─── Counter Animation ──────────────────────────────────────────
    function initCounterAnimation() {
        var counters = document.querySelectorAll('.ananta-counter');
        if (!counters.length) return;

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var counter = entry.target;
                observer.unobserve(counter);

                var target = parseInt(counter.getAttribute('data-target'), 10);
                var suffix = counter.getAttribute('data-suffix') || '';
                if (isNaN(target)) return;

                if (typeof gsap !== 'undefined') {
                    gsap.to({ val: 0 }, {
                        val: target, duration: 2, ease: 'power2.out',
                        onUpdate: function () {
                            counter.textContent = Math.round(this.targets()[0].val).toLocaleString() + suffix;
                        }
                    });
                } else {
                    var start = 0;
                    var step = Math.ceil(target / 60);
                    var timer = setInterval(function () {
                        start += step;
                        if (start >= target) { start = target; clearInterval(timer); }
                        counter.textContent = start.toLocaleString() + suffix;
                    }, 30);
                }
            });
        }, { threshold: 0.3 });

        counters.forEach(function (c) { observer.observe(c); });
    }

})();
