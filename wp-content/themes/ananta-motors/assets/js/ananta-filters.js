/**
 * Ananta Motors — AJAX Car Filters & Sorting
 */

(function () {
    'use strict';

    var grid = document.getElementById('anantaCarGrid');
    var countEl = document.getElementById('anantaResultCount');
    var paginationEl = document.getElementById('anantaPagination');
    var sortSelect = document.getElementById('anantaSortBy');
    var resetBtn = document.getElementById('anantaResetFilters');
    var applyBtn = document.getElementById('anantaApplyFilters');
    var filterToggle = document.getElementById('anantaFilterToggle');
    var filtersPanel = document.getElementById('anantaFilters');

    if (!grid || typeof anantaData === 'undefined') return;

    var currentPage = 1;
    var loading = false;

    function getFilters() {
        var filters = {};
        document.querySelectorAll('[data-filter]').forEach(function (el) {
            var key = el.dataset.filter;
            var val = el.value.trim();
            if (val) filters[key] = val;
        });
        return filters;
    }

    function showLoader() {
        grid.classList.add('ananta-listing__grid--loading');
    }

    function hideLoader() {
        grid.classList.remove('ananta-listing__grid--loading');
    }

    function fetchCars(page) {
        if (loading) return;
        loading = true;
        currentPage = page || 1;
        showLoader();

        var filters = getFilters();
        filters.action = 'ananta_filter_cars';
        filters.nonce = anantaData.nonce;
        filters.paged = currentPage;
        filters.sort = sortSelect ? sortSelect.value : 'date';

        var formData = new FormData();
        Object.keys(filters).forEach(function (k) {
            formData.append(k, filters[k]);
        });

        fetch(anantaData.ajaxUrl, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                loading = false;
                hideLoader();

                if (data.success) {
                    grid.innerHTML = data.data.html;
                    var found = data.data.found;
                    if (countEl) {
                        countEl.textContent = found + ' car' + (found !== 1 ? 's' : '') + ' found';
                    }
                    buildPagination(currentPage, data.data.max_pages);
                    initCardAnimations();
                }
            })
            .catch(function () {
                loading = false;
                hideLoader();
            });
    }

    function buildPagination(current, max) {
        if (!paginationEl) return;
        if (max <= 1) {
            paginationEl.innerHTML = '';
            return;
        }

        var html = '<ul class="page-numbers">';
        if (current > 1) {
            html += '<li><a class="page-numbers prev" data-page="' + (current - 1) + '">&larr; Previous</a></li>';
        }
        for (var i = 1; i <= max; i++) {
            if (i === current) {
                html += '<li><span class="page-numbers current">' + i + '</span></li>';
            } else {
                html += '<li><a class="page-numbers" data-page="' + i + '">' + i + '</a></li>';
            }
        }
        if (current < max) {
            html += '<li><a class="page-numbers next" data-page="' + (current + 1) + '">Next &rarr;</a></li>';
        }
        html += '</ul>';
        paginationEl.innerHTML = html;

        paginationEl.querySelectorAll('[data-page]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                fetchCars(parseInt(this.dataset.page));
                window.scrollTo({ top: grid.offsetTop - 100, behavior: 'smooth' });
            });
        });
    }

    function initCardAnimations() {
        if (typeof gsap === 'undefined') return;
        gsap.utils.toArray('.ananta-car-card').forEach(function (card, i) {
            gsap.fromTo(card,
                { opacity: 0, y: 30 },
                { opacity: 1, y: 0, duration: 0.5, delay: i * 0.08, ease: 'power2.out' }
            );
        });
    }

    // Event bindings
    if (applyBtn) {
        applyBtn.addEventListener('click', function () {
            fetchCars(1);
            if (window.innerWidth < 992 && filtersPanel) {
                filtersPanel.classList.remove('ananta-filters--open');
            }
        });
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            fetchCars(1);
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            document.querySelectorAll('[data-filter]').forEach(function (el) {
                el.value = '';
            });
            fetchCars(1);
        });
    }

    // Mobile filter toggle
    if (filterToggle && filtersPanel) {
        filterToggle.addEventListener('click', function () {
            filtersPanel.classList.toggle('ananta-filters--open');
        });
    }

    // Enter key in number inputs triggers filter
    document.querySelectorAll('.ananta-filter-input').forEach(function (input) {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                fetchCars(1);
            }
        });
    });
})();
