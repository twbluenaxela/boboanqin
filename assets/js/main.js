/* 波波安親班 – main.js */

(function () {
    'use strict';

    // Mobile nav toggle
    const hamburger = document.getElementById('nav-hamburger');
    const nav       = document.getElementById('site-nav');

    if (hamburger && nav) {
        hamburger.addEventListener('click', function () {
            const open = nav.classList.toggle('open');
            hamburger.setAttribute('aria-expanded', String(open));
        });

        // Close nav when a link is clicked
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Smooth-scroll for anchor links (older browser fallback)
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
})();
