import './bootstrap';

import './color-theme';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

function initHomeHeroSlider() {
    const slider = document.querySelector('[data-home-slider]');
    if (!slider) return;

    const slides = Array.from(slider.querySelectorAll('[data-home-slide]'));
    if (slides.length === 0) return;

    const prevBtn = slider.querySelector('[data-home-slider-prev]');
    const nextBtn = slider.querySelector('[data-home-slider-next]');
    const dotsRoot = slider.querySelector('[data-home-slider-dots]');

    let currentIndex = Math.max(0, slides.findIndex((s) => s.classList.contains('is-active')));
    if (currentIndex === -1) currentIndex = 0;

    const dots = [];
    if (dotsRoot) {
        dotsRoot.innerHTML = '';

        slides.forEach((_, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'home-slider-dot';
            btn.setAttribute('aria-label', `Go to slide ${idx + 1}`);
            btn.addEventListener('click', () => setActive(idx));
            dotsRoot.appendChild(btn);
            dots.push(btn);
        });
    }

    function setActive(index) {
        const nextIndex = (index + slides.length) % slides.length;
        slides.forEach((s, i) => s.classList.toggle('is-active', i === nextIndex));
        dots.forEach((d, i) => d.classList.toggle('is-active', i === nextIndex));
        currentIndex = nextIndex;
    }

    function prev() {
        setActive(currentIndex - 1);
    }

    function next() {
        setActive(currentIndex + 1);
    }

    if (prevBtn) prevBtn.addEventListener('click', prev);
    if (nextBtn) nextBtn.addEventListener('click', next);

    let timer = window.setInterval(next, 6000);

    slider.addEventListener('mouseenter', () => {
        if (timer) window.clearInterval(timer);
        timer = 0;
    });

    slider.addEventListener('mouseleave', () => {
        if (!timer) timer = window.setInterval(next, 6000);
    });

    setActive(currentIndex);
}

document.addEventListener('DOMContentLoaded', () => {
    initHomeHeroSlider();
});
