/**
 * AVDers — Landing page interactions
 * Ambient aurora, parallax, scroll-reveal, spotlight, 3D tilt,
 * floating particles, keyword marquee, magnetic buttons, count-up.
 * Progressive enhancement: page works fully without this file.
 */
(function () {
    'use strict';

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const $ = (s, r = document) => r.querySelector(s);
    const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

    /* ---------- 1. Ambient aurora background ---------- */
    function injectAurora() {
        if ($('.aurora')) return;
        const aurora = document.createElement('div');
        aurora.className = 'aurora';
        aurora.setAttribute('aria-hidden', 'true');
        aurora.innerHTML =
            '<span class="orb orb-1"></span>' +
            '<span class="orb orb-2"></span>' +
            '<span class="orb orb-3"></span>';
        document.body.prepend(aurora);
    }

    /* ---------- 2. Scroll progress bar ---------- */
    let progressEl = null;
    function injectProgress() {
        progressEl = document.createElement('div');
        progressEl.className = 'scroll-progress';
        progressEl.setAttribute('aria-hidden', 'true');
        document.body.appendChild(progressEl);
    }

    /* ---------- 3. Scroll cue in hero ---------- */
    function injectScrollCue() {
        const hero = $('.hero-section');
        if (!hero || hero.querySelector('.scroll-cue')) return;
        const cue = document.createElement('div');
        cue.className = 'scroll-cue';
        cue.setAttribute('aria-hidden', 'true');
        hero.appendChild(cue);
    }

    /* ---------- 4. Keyword marquee under the hero ---------- */
    function injectMarquee() {
        const hero = $('.hero-section');
        if (!hero || $('.hero-marquee')) return;
        const words = [
            'Çakışmasız Program', 'Akıllı Optimizasyon', 'Saniyeler İçinde',
            'PDF & Takvim Dışa Aktarma', 'Kolay Paylaşım', 'Ücretsiz Başlangıç'
        ];
        const items = words.map(w => `<span class="hero-marquee-item">${w}</span>`).join('');
        const wrap = document.createElement('div');
        wrap.className = 'hero-marquee';
        wrap.setAttribute('aria-hidden', 'true');
        // duplicated set → seamless -50% loop
        wrap.innerHTML = `<div class="hero-marquee-track">${items}${items}</div>`;
        hero.insertAdjacentElement('afterend', wrap);
    }

    /* ---------- 5. Floating champagne particles in hero ---------- */
    function initParticles() {
        if (prefersReduced) return;
        const hero = $('.hero-section');
        if (!hero) return;
        const canvas = document.createElement('canvas');
        canvas.className = 'hero-particles';
        canvas.setAttribute('aria-hidden', 'true');
        const slider = $('.hero-slider', hero);
        (slider || hero).insertAdjacentElement('afterend', canvas);
        const ctx = canvas.getContext('2d');
        let w = 0, h = 0, particles = [];

        function resize() {
            const r = hero.getBoundingClientRect();
            w = canvas.width = r.width;
            h = canvas.height = r.height;
            const count = Math.min(60, Math.round(w / 26));
            particles = Array.from({ length: count }, () => spawn(true));
        }
        function spawn(anywhere) {
            return {
                x: Math.random() * w,
                y: anywhere ? Math.random() * h : h + 10,
                r: Math.random() * 1.8 + 0.6,
                vy: Math.random() * 0.35 + 0.12,
                vx: (Math.random() - 0.5) * 0.25,
                a: Math.random() * 0.5 + 0.15,
                tw: Math.random() * Math.PI * 2
            };
        }
        function frame() {
            ctx.clearRect(0, 0, w, h);
            for (const p of particles) {
                p.y -= p.vy;
                p.x += p.vx;
                p.tw += 0.02;
                if (p.y < -10) Object.assign(p, spawn(false));
                const alpha = p.a * (0.6 + 0.4 * Math.sin(p.tw));
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(247, 231, 206, ${alpha})`;
                ctx.shadowColor = 'rgba(247, 231, 206, 0.6)';
                ctx.shadowBlur = 6;
                ctx.fill();
            }
            requestAnimationFrame(frame);
        }
        resize();
        window.addEventListener('resize', resize, { passive: true });
        requestAnimationFrame(frame);
    }

    /* ---------- 6. Scroll-reveal ---------- */
    function setupReveal() {
        const targets = [];
        const push = (sel, stagger) => {
            $$(sel).forEach((el, i) => {
                el.setAttribute('data-reveal', '');
                if (stagger) el.style.setProperty('--reveal-delay', (i * stagger) + 'ms');
                targets.push(el);
            });
        };
        push('.section-title', 0);
        push('.bento-card', 90);
        push('.pricing-card', 120);
        push('.about-content', 0);
        push('.about-mission', 0);
        push('.contact-info', 0);
        push('.contact-form', 0);
        push('.contact-intro', 0);
        push('.footer-brand, .footer-links, .footer-contact, .footer-social', 80);

        if (prefersReduced || !('IntersectionObserver' in window)) {
            targets.forEach(el => el.classList.add('in-view'));
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
        targets.forEach(el => io.observe(el));
    }

    /* ---------- 7. Card spotlight + 3D tilt ---------- */
    function setupCards() {
        if (prefersReduced) return;
        $$('.bento-card, .pricing-card').forEach((card) => {
            const tilt = card.classList.contains('bento-card') ? 6 : 0;
            card.addEventListener('pointermove', (e) => {
                const r = card.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width;
                const py = (e.clientY - r.top) / r.height;
                card.style.setProperty('--mx', (px * 100) + '%');
                card.style.setProperty('--my', (py * 100) + '%');
                if (tilt) {
                    const rx = (0.5 - py) * tilt;
                    const ry = (px - 0.5) * tilt;
                    card.style.transform =
                        `translateY(-6px) perspective(1400px) rotateX(${rx}deg) rotateY(${ry}deg)`;
                }
            });
            card.addEventListener('pointerleave', () => {
                card.style.transform = '';
            });
        });
    }

    /* ---------- 8. Magnetic hero buttons ---------- */
    function setupMagnetic() {
        if (prefersReduced) return;
        $$('.hero-cta .btn').forEach((btn) => {
            btn.addEventListener('pointermove', (e) => {
                const r = btn.getBoundingClientRect();
                const mx = (e.clientX - r.left - r.width / 2) / (r.width / 2);
                const my = (e.clientY - r.top - r.height / 2) / (r.height / 2);
                btn.style.transform = `translate(${mx * 6}px, ${my * 6}px)`;
            });
            btn.addEventListener('pointerleave', () => { btn.style.transform = ''; });
        });
    }

    /* ---------- 9. Price count-up ---------- */
    function setupCountUp() {
        const prices = $$('.price-amount');
        if (!prices.length) return;
        const run = (el) => {
            const raw = el.textContent.trim();
            const m = raw.match(/(\D*)(\d+)(.*)/);
            if (!m) return;
            const prefix = m[1], target = parseInt(m[2], 10), suffix = m[3];
            if (prefersReduced || target === 0) { return; }
            const dur = 1100, start = performance.now();
            const step = (now) => {
                const t = Math.min(1, (now - start) / dur);
                const eased = 1 - Math.pow(1 - t, 3);
                el.textContent = prefix + Math.round(target * eased) + suffix;
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        if (!('IntersectionObserver' in window)) return;
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { run(entry.target); io.unobserve(entry.target); }
            });
        }, { threshold: 0.6 });
        prices.forEach(p => io.observe(p));
    }

    /* ---------- 10. Parallax + progress (single scroll handler) ---------- */
    function setupScroll() {
        const heroBgs = $$('.hero-bg');
        const orbs = $$('.aurora .orb');
        let ticking = false;

        function onScroll() {
            const y = window.scrollY;
            if (!prefersReduced) {
                heroBgs.forEach(bg => { bg.style.transform = 'scale(1.12) translateY(' + y * 0.25 + 'px)'; });
                orbs.forEach((orb, i) => { orb.style.marginTop = (-y * (i + 1) * 0.05) + 'px'; });
            }
            if (progressEl) {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                progressEl.style.width = (max > 0 ? (y / max) * 100 : 0) + '%';
            }
            ticking = false;
        }
        window.addEventListener('scroll', () => {
            if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
        }, { passive: true });
        onScroll();

        if (!prefersReduced) {
            window.addEventListener('pointermove', (e) => {
                const cx = (e.clientX / window.innerWidth - 0.5);
                const cy = (e.clientY / window.innerHeight - 0.5);
                orbs.forEach((orb, i) => {
                    const f = (i + 1) * 12;
                    orb.style.translate = (cx * f) + 'px ' + (cy * f) + 'px';
                });
            }, { passive: true });
        }
    }

    /* ---------- init ---------- */
    function init() {
        injectAurora();
        injectProgress();
        injectScrollCue();
        injectMarquee();
        initParticles();
        setupReveal();
        setupCards();
        setupMagnetic();
        setupCountUp();
        setupScroll();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
