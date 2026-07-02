/**
 * main.js — СНТ CMS (новый дизайн)
 * Анимации, мобильное меню, аккордеон, слайдер отзывов, AJAX-форма,
 * динамическая смена фона при прокрутке.
 */
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- 1. АНИМАЦИИ ПРИ СКРОЛЛЕ ----------
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
        animateElements.forEach(el => observer.observe(el));
    } else {
        animateElements.forEach(el => el.classList.add('visible'));
    }

    // ---------- 2. МОБИЛЬНОЕ МЕНЮ ----------
    const menuToggle = document.querySelector('.menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    const mobileOverlay = document.querySelector('.mobile-overlay');

    function toggleMenu(open) {
        if (open === undefined) {
            open = !mobileNav.classList.contains('open');
        }
        if (open) {
            mobileNav.classList.add('open');
            mobileOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        } else {
            mobileNav.classList.remove('open');
            mobileOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }
    }

    if (menuToggle && mobileNav && mobileOverlay) {
        menuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleMenu();
        });
        mobileOverlay.addEventListener('click', () => toggleMenu(false));
        document.querySelectorAll('.mobile-nav__link').forEach(link => {
            link.addEventListener('click', () => toggleMenu(false));
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && mobileNav.classList.contains('open')) {
                toggleMenu(false);
            }
        });
    }

    // ---------- 3. АККОРДЕОН FAQ ----------
    document.querySelectorAll('.faq-item__trigger').forEach(trigger => {
        trigger.addEventListener('click', function() {
            const parent = this.closest('.faq-item');
            if (!parent) return;
            parent.classList.toggle('open');
        });
    });

    // ---------- 4. СЛАЙДЕР ОТЗЫВОВ ----------
    const track = document.querySelector('.reviews__track');
    const prevBtn = document.querySelector('.reviews__btn--prev');
    const nextBtn = document.querySelector('.reviews__btn--next');

    if (track && prevBtn && nextBtn) {
        let currentIndex = 0;
        function getVisibleCount() {
            if (window.innerWidth >= 1024) return 3;
            if (window.innerWidth >= 640) return 2;
            return 1;
        }
        let visibleCount = getVisibleCount();
        const cards = track.querySelectorAll('.review-card');
        const totalCards = cards.length;

        function updateSlider(animate = true) {
            const cardWidth = cards[0]?.offsetWidth || 300;
            const gap = 30;
            const offset = currentIndex * (cardWidth + gap);
            track.style.transition = animate ? 'transform 0.4s ease' : 'none';
            track.style.transform = `translateX(-${offset}px)`;
        }

        function goTo(index) {
            const maxIndex = Math.max(0, totalCards - visibleCount);
            if (index < 0) index = 0;
            if (index > maxIndex) index = maxIndex;
            currentIndex = index;
            updateSlider(true);
        }

        prevBtn.addEventListener('click', () => goTo(currentIndex - 1));
        nextBtn.addEventListener('click', () => goTo(currentIndex + 1));

        window.addEventListener('resize', () => {
            const newVisible = getVisibleCount();
            if (newVisible !== visibleCount) {
                visibleCount = newVisible;
                goTo(currentIndex);
            } else {
                updateSlider(false);
            }
        });

        setTimeout(() => {
            visibleCount = getVisibleCount();
            goTo(0);
        }, 300);
    }

    // ---------- 5. AJAX-ОТПРАВКА ФОРМЫ ----------
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(contactForm);
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Отправка...';
            }
            fetch('/contacts', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const alert = doc.querySelector('.alert');
                const oldAlert = document.querySelector('.alert');
                if (oldAlert) oldAlert.remove();
                if (alert) {
                    contactForm.insertAdjacentHTML('beforebegin', alert.outerHTML);
                    if (alert.classList.contains('alert-success')) {
                        contactForm.reset();
                    }
                }
            })
            .catch(() => alert('Ошибка отправки. Попробуйте позже.'))
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Отправить';
                }
            });
        });
    }

    // ---------- 6. ДИНАМИЧЕСКАЯ СМЕНА ФОНА ----------
    let currentSection = 'hero';
    const sections = document.querySelectorAll('section[id]');
    const body = document.body;

    function updateBackground() {
        let newSection = 'hero';
        sections.forEach(section => {
            const rect = section.getBoundingClientRect();
            if (rect.top <= window.innerHeight / 3 && rect.bottom >= window.innerHeight / 3) {
                newSection = section.id;
            }
        });
        if (newSection === currentSection) return; // не меняем, если секция та же

        // Удаляем все классы section-*
        body.className = body.className.replace(/\bsection-\w+\b/g, '').trim();
        // Добавляем класс для текущей секции
        if (newSection) {
            body.classList.add('section-' + newSection);
        }
        currentSection = newSection;
    }

    window.addEventListener('scroll', () => {
        requestAnimationFrame(updateBackground);
    });
    updateBackground();
    // ---------- 7. МОДАЛЬНОЕ ОКНО ЗАЯВКИ ----------
    const modal = document.getElementById('leadModal');
    const modalClose = document.getElementById('modalClose');
    const leadForm = document.getElementById('leadForm');
    const modalError = document.getElementById('modalError');

    function openModal() {
        if (modal) {
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
            // Обновляем timestamp при каждом открытии
            const tsInput = document.getElementById('form-timestamp');
            if (tsInput) tsInput.value = Math.floor(Date.now() / 1000);
        }
    }

    function closeModal() {
        if (modal) {
            modal.classList.remove('open');
            document.body.style.overflow = '';
            if (leadForm) {
                leadForm.reset();
                leadForm.style.display = 'block';
            }
            if (modalError) modalError.style.display = 'none';
            const success = document.querySelector('.modal__success');
            if (success) success.style.display = 'none';
        }
    }

    if (modal && modalClose) {
        modalClose.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
    }

    document.querySelectorAll('.js-open-modal').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });
    });

    if (leadForm) {
        leadForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(leadForm);
            try {
                const response = await fetch('/api/lead', {
                    method: 'POST',
                    body: formData
                });
                const raw = await response.text();
                let data;
                try {
                    data = JSON.parse(raw);
                } catch (parseError) {
                    console.error('JSON parse error:', parseError);
                    if (modalError) {
                        modalError.textContent = 'Ошибка сервера. Попробуйте позже.';
                        modalError.style.display = 'block';
                    }
                    return;
                }

                if (data.status === 'success') {
                    leadForm.style.display = 'none';
                    if (modalError) modalError.style.display = 'none';
                    document.querySelector('.modal__success').style.display = 'block';
                } else {
                    if (modalError) {
                        modalError.textContent = data.message || 'Ошибка';
                        modalError.style.display = 'block';
                    }
                }
            } catch (err) {
                console.error('Fetch error:', err);
                if (modalError) {
                    modalError.textContent = 'Ошибка сети. Попробуйте позже.';
                    modalError.style.display = 'block';
                }
            }
        });
    }
    console.log('СНТ CMS — современный интерфейс активирован');
});