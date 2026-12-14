/**
 * CineFlow — Основной JavaScript
 * Подключается на всех страницах через layouts/app.blade.php
 */

document.addEventListener('DOMContentLoaded', function () {
    initHeroCarousel();
    initPortfolioFilter();
    initFavoriteButtons();
    initSearchForm();
    initRoleSelector();
    initSmoothScroll();
});

/* ============================================================
   МОДУЛЬ 1: КАРУСЕЛЬ В HERO
   ============================================================ */
function initHeroCarousel() {
    const slides = document.querySelectorAll('.hero-slide');
    if (slides.length === 0) return;

    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    const counter = document.getElementById('currentSlide');
    const progressBar = document.getElementById('progressBar');
    const total = slides.length;
    let current = 0;
    let autoPlayTimer;

    function showSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        slides[index].classList.add('active');
        if (counter) counter.textContent = String(index + 1).padStart(2, '0');
        if (progressBar) progressBar.style.width = ((index + 1) / total * 100) + '%';
    }

    function nextSlide() {
        current = (current + 1) % total;
        showSlide(current);
    }

    function prevSlide() {
        current = (current - 1 + total) % total;
        showSlide(current);
    }

    function startAutoPlay() {
        autoPlayTimer = setInterval(nextSlide, 5000);
    }

    function stopAutoPlay() {
        clearInterval(autoPlayTimer);
    }

    if (nextBtn) nextBtn.addEventListener('click', () => {
        stopAutoPlay(); nextSlide(); startAutoPlay();
    });

    if (prevBtn) prevBtn.addEventListener('click', () => {
        stopAutoPlay(); prevSlide(); startAutoPlay();
    });

    startAutoPlay();
}

/* ============================================================
   МОДУЛЬ 2: ФИЛЬТР ПОРТФОЛИО НА ПРОФИЛЕ АВТОРА
   ============================================================ */
function initPortfolioFilter() {
    const chips = document.querySelectorAll('[data-filter]');
    if (chips.length === 0) return;

    chips.forEach(chip => {
        chip.addEventListener('click', function () {
            chips.forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            const items = document.querySelectorAll('.portfolio-grid-item');

            items.forEach(item => {
                if (filter === 'all' || item.dataset.category === filter) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
}

/* ============================================================
   МОДУЛЬ 3: КНОПКИ "В ИЗБРАННОЕ"
   ============================================================ */
function initFavoriteButtons() {
    const buttons = document.querySelectorAll('.btn-favorite');
    if (buttons.length === 0) return;

    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const isAuth = document.querySelector('meta[name="user-auth"]')?.content === '1';

    buttons.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const authorId = this.dataset.authorId;
            const icon = this.querySelector('i');

            // Гость — на страницу входа
            if (!isAuth) {
                window.location.href = '/login';
                return;
            }

            // Оптимистично: переключили сразу
            const willBeActive = !this.classList.contains('active');
            this.classList.toggle('active', willBeActive);
            icon.className = willBeActive ? 'bi bi-heart-fill' : 'bi bi-heart';

            fetch(`/author/${authorId}/favorite`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                }
            })
            .then(r => {
                if (r.status === 401) {
                    window.location.href = '/login';
                    return Promise.reject('unauthorized');
                }
                if (!r.ok) {
                    return r.json().catch(() => ({})).then(err => Promise.reject(err.message || r.status));
                }
                return r.json();
            })
            .then(data => {
                const serverActive = data.status === 'added';
                this.classList.toggle('active', serverActive);
                icon.className = serverActive ? 'bi bi-heart-fill' : 'bi bi-heart';
            })
            .catch(() => {
                // Откат при ошибке
                this.classList.toggle('active', !willBeActive);
                icon.className = !willBeActive ? 'bi bi-heart-fill' : 'bi bi-heart';
            });
        });
    });
}

/* ============================================================
   МОДУЛЬ 4: ФОРМА ПОИСКА
   ============================================================ */
function initSearchForm() {
    const searchForm = document.querySelector('.cine-search-bar');
    if (!searchForm) return;

    const selects = searchForm.querySelectorAll('select');
    selects.forEach(select => {
        select.addEventListener('change', function () {
            // Опционально: авто-сабмит при смене фильтра
            // searchForm.submit();
        });
    });
}

/* ============================================================
   МОДУЛЬ 5: ВЫБОР РОЛИ НА РЕГИСТРАЦИИ
   ============================================================ */
function initRoleSelector() {
    const roleOptions = document.querySelectorAll('.role-option');
    if (roleOptions.length === 0) return;

    roleOptions.forEach(opt => {
        const radio = opt.querySelector('input[type="radio"]');
        if (!radio) return;

        // Клик по всей карточке — выбираем radio
        opt.addEventListener('click', function (e) {
            // Не даём двойного срабатывания, если кликнули прямо по radio
            if (e.target === radio) return;
            radio.checked = true;
            roleOptions.forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
        });

        // Change на radio — обновляем визуал
        radio.addEventListener('change', function () {
            if (this.checked) {
                roleOptions.forEach(o => o.classList.remove('selected'));
                opt.classList.add('selected');
            }
        });
    });
}

/* ============================================================
   МОДУЛЬ 6: ПЛАВНЫЙ СКРОЛЛ К ЯКОРЯМ
   ============================================================ */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#' || targetId.length < 2) return;

            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}