/**
 * Ananta Motors — 360° Spin Viewer
 * Drag/swipe to rotate through image sequence on canvas.
 */

(function () {
    'use strict';

    const viewer = document.getElementById('ananta360Viewer');
    if (!viewer) return;

    const canvas = document.getElementById('ananta360Canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const urls = JSON.parse(viewer.dataset.images || '[]');
    if (!urls.length) return;

    const images = [];
    let loaded = 0;
    let current = 0;
    let dragging = false;
    let lastX = 0;
    let autoRotate = true;
    let autoTimer = null;
    const hint = viewer.querySelector('.ananta-360-viewer__hint');

    function resize() {
        const rect = viewer.getBoundingClientRect();
        canvas.width = rect.width;
        canvas.height = rect.width * 0.625; // 1600:1000 ratio
    }

    function draw(idx) {
        if (!images[idx]) return;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        const img = images[idx];
        const scale = Math.min(canvas.width / img.width, canvas.height / img.height);
        const w = img.width * scale;
        const h = img.height * scale;
        const x = (canvas.width - w) / 2;
        const y = (canvas.height - h) / 2;
        ctx.drawImage(img, x, y, w, h);
    }

    function preload() {
        urls.forEach(function (url, i) {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function () {
                loaded++;
                images[i] = img;
                if (loaded === 1) {
                    resize();
                    draw(0);
                }
                if (loaded === urls.length) {
                    startAutoRotate();
                }
            };
            img.src = url;
        });
    }

    function startAutoRotate() {
        if (!autoRotate) return;
        stopAutoRotate();
        autoTimer = setInterval(function () {
            current = (current + 1) % urls.length;
            draw(current);
        }, 100);
    }

    function stopAutoRotate() {
        autoRotate = false;
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
        }
    }

    function onStart(x) {
        dragging = true;
        lastX = x;
        stopAutoRotate();
        if (hint) hint.style.display = 'none';
    }

    function onMove(x) {
        if (!dragging) return;
        var delta = x - lastX;
        var threshold = canvas.width / urls.length;
        if (Math.abs(delta) > threshold) {
            if (delta > 0) {
                current = (current + 1) % urls.length;
            } else {
                current = (current - 1 + urls.length) % urls.length;
            }
            draw(current);
            lastX = x;
        }
    }

    function onEnd() {
        dragging = false;
    }

    // Mouse events
    canvas.addEventListener('mousedown', function (e) { e.preventDefault(); onStart(e.clientX); });
    canvas.addEventListener('mousemove', function (e) { e.preventDefault(); onMove(e.clientX); });
    canvas.addEventListener('mouseup', onEnd);
    canvas.addEventListener('mouseleave', onEnd);

    // Touch events
    canvas.addEventListener('touchstart', function (e) { onStart(e.touches[0].clientX); }, { passive: true });
    canvas.addEventListener('touchmove', function (e) { e.preventDefault(); onMove(e.touches[0].clientX); }, { passive: false });
    canvas.addEventListener('touchend', onEnd);

    // Tab switching
    var tabs = document.querySelectorAll('.ananta-sc__tab');
    var photosPanel = document.getElementById('anantaPhotos');
    var viewerPanel = document.getElementById('ananta360View');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = this.dataset.tab;
            tabs.forEach(function (t) { t.classList.remove('active'); });
            this.classList.add('active');

            if (target === '360view') {
                photosPanel.style.display = 'none';
                viewerPanel.style.display = 'block';
                resize();
                draw(current);
            } else {
                photosPanel.style.display = 'block';
                viewerPanel.style.display = 'none';
            }
        });
    });

    window.addEventListener('resize', function () {
        resize();
        draw(current);
    });

    preload();
})();
