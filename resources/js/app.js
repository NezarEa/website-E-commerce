import './bootstrap';

import './color-theme';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/*
 * Progressive scroll reveal. Any element with [data-reveal] fades/slides in
 * once it enters the viewport. Falls back to fully visible without JS/IO.
 */
function initReveal() {
    const nodes = document.querySelectorAll('[data-reveal]');
    if (!nodes.length) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduceMotion || !('IntersectionObserver' in window)) {
        nodes.forEach((node) => node.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -40px 0px', threshold: 0.08 }
    );

    nodes.forEach((node) => observer.observe(node));
}

/* Optional home hero slider (only runs when the markup is present). */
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

    if (prevBtn) prevBtn.addEventListener('click', () => setActive(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => setActive(currentIndex + 1));

    let timer = window.setInterval(() => setActive(currentIndex + 1), 6000);

    slider.addEventListener('mouseenter', () => {
        if (timer) window.clearInterval(timer);
        timer = 0;
    });
    slider.addEventListener('mouseleave', () => {
        if (!timer) timer = window.setInterval(() => setActive(currentIndex + 1), 6000);
    });

    setActive(currentIndex);
}

document.addEventListener('DOMContentLoaded', () => {
    initReveal();
    initHomeHeroSlider();
});
