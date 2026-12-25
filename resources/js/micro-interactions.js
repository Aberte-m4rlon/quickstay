/**
 * QuickStay Fine-Detail Micro-Interactions & Animation Runtime
 * Pattern references from Modern Web Guidance (motion, physics-based-easing, top-layer, checkbox).
 */

const prefersReducedMotion = () =>
    Boolean(window.matchMedia?.('(prefers-reduced-motion: reduce)').matches);

function initLazyImageReveal() {
    const imgs = document.querySelectorAll('img[loading="lazy"]:not(.leaflet-tile)');
    if (!imgs.length) return;

    imgs.forEach((img) => {
        if (img.complete && img.naturalWidth > 0) {
            img.classList.add('qs-img-ready');
            return;
        }

        const reveal = () => {
            img.classList.remove('qs-img-pending');
            img.classList.add('qs-img-ready');
        };

        img.classList.add('qs-img-pending');
        img.addEventListener('load', reveal, { once: true });
        img.addEventListener('error', reveal, { once: true });
        setTimeout(reveal, 900);
    });
}

function initHeartBurst() {
    const buttons = document.querySelectorAll('[data-favorite-btn]');
    if (!buttons.length || prefersReducedMotion()) return;

    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName !== 'data-favorited') return;
            const btn = mutation.target;
            if (btn.getAttribute('data-favorited') === 'true') {
                btn.removeAttribute('data-just-favorited');
                void btn.offsetWidth;
                btn.setAttribute('data-just-favorited', 'true');
                setTimeout(() => {
                    btn.removeAttribute('data-just-favorited');
                }, 560);
            }
        });
    });

    buttons.forEach((btn) => observer.observe(btn, { attributes: true }));
}

function initPhotoSwapAnimation() {
    const mainPhoto = document.getElementById('mainPropertyPhoto');
    if (!mainPhoto || prefersReducedMotion()) return;

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest?.('[data-swap-photo]');
        if (!trigger) return;
        mainPhoto.classList.remove('qs-photo-swapping');
        void mainPhoto.offsetWidth;
        mainPhoto.classList.add('qs-photo-swapping');
        setTimeout(() => mainPhoto.classList.remove('qs-photo-swapping'), 320);
    });
}

function initCopyPop() {
    document.addEventListener('click', (event) => {
        const copyBtn = event.target.closest?.('[data-copy-link]');
        if (!copyBtn) return;
        copyBtn.classList.remove('qs-copied');
        void copyBtn.offsetWidth;
        copyBtn.classList.add('qs-copied');
        setTimeout(() => copyBtn.classList.remove('qs-copied'), 1850);
    });
}

function initChartReveal() {
    const charts = Array.from(document.querySelectorAll('[data-qs-chart]'));
    if (!charts.length) return;

    const markVisible = (chart) => {
        if (chart.getAttribute('data-chart-visible') !== 'true') {
            chart.setAttribute('data-chart-visible', 'true');
        }
    };

    if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
        charts.forEach(markVisible);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    markVisible(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1 }
    );

    const vh = window.innerHeight || 800;
    charts.forEach((chart) => {
        const rect = chart.getBoundingClientRect();
        if (rect.top < vh * 0.96) {
            markVisible(chart);
        } else {
            observer.observe(chart);
            setTimeout(() => markVisible(chart), 1400);
        }
    });
}

function initSlidingFilterBars() {
    const groups = Array.from(document.querySelectorAll('[data-filter-group]'));
    if (!groups.length) return;

    groups.forEach((group) => {
        const items = Array.from(group.querySelectorAll('[data-filter-value]'));
        if (items.length < 2) return;

        group.setAttribute('data-has-slider', 'true');

        let bar = group.querySelector(':scope > .qs-tab-slider-line');
        if (!bar) {
            bar = document.createElement('span');
            bar.className = 'qs-tab-slider-line pointer-events-none';
            bar.setAttribute('aria-hidden', 'true');
            bar.style.cssText =
                'position:absolute;height:2.5px;border-radius:9999px;background:#C99642;bottom:0;left:0;width:0;opacity:0;z-index:2;transition:transform 260ms cubic-bezier(0.22,1,0.36,1),width 260ms cubic-bezier(0.22,1,0.36,1),opacity 150ms ease;';
            if (getComputedStyle(group).position === 'static') {
                group.style.position = 'relative';
            }
            group.appendChild(bar);
        }

        const positionLine = () => {
            const active =
                group.querySelector('[data-filter-value][aria-pressed="true"]') ||
                group.querySelector('[data-filter-value].bg-charcoal-900') ||
                items[0];
            if (!active) return;

            const left = active.offsetLeft + 10;
            const width = Math.max(18, active.offsetWidth - 20);
            const top = active.offsetTop + active.offsetHeight + 2;
            bar.style.width = `${width}px`;
            bar.style.transform = `translate3d(${left}px, ${top}px, 0)`;
            bar.style.top = '0px';
            bar.style.opacity = '1';
        };

        requestAnimationFrame(positionLine);
        group.addEventListener('click', () => requestAnimationFrame(positionLine));
        window.addEventListener('resize', positionLine, { passive: true });
    });
}

function initUploadThumbStagger() {
    const grids = document.querySelectorAll('[data-gallery-preview-grid]');
    if (!grids.length || prefersReducedMotion()) return;

    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (!mutation.addedNodes.length) return;
            const children = Array.from(mutation.target.children);
            children.forEach((child, index) => {
                if (!child.classList.contains('qs-upload-thumb-in')) {
                    child.style.animationDelay = `${Math.min(index, 8) * 45}ms`;
                    child.classList.add('qs-upload-thumb-in');
                }
            });
        });
    });

    grids.forEach((grid) => observer.observe(grid, { childList: true }));
}

function initToastIconPolish() {
    if (!document.body) return;

    const enhanceToast = (toast) => {
        if (!toast || toast.dataset.iconEnhanced === 'true') return;
        toast.dataset.iconEnhanced = 'true';
        if (toast.querySelector('svg')) return;

        const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        icon.setAttribute('viewBox', '0 0 24 24');
        icon.setAttribute('fill', 'none');
        icon.setAttribute('stroke', '#E6B45E');
        icon.setAttribute('stroke-width', '2.25');
        icon.setAttribute('stroke-linecap', 'round');
        icon.setAttribute('stroke-linejoin', 'round');
        icon.setAttribute('aria-hidden', 'true');
        icon.style.cssText = 'width:16px;height:16px;flex-shrink:0;';
        icon.innerHTML =
            '<circle cx="12" cy="12" r="9.5"></circle><path d="m9 12 2 2 4-4"></path>';
        toast.prepend(icon);
    };

    const observer = new MutationObserver((mutations) => {
        mutations.forEach((m) => {
            m.addedNodes.forEach((node) => {
                if (node.nodeType === 1 && node.classList?.contains('qs-toast')) {
                    enhanceToast(node);
                }
            });
        });
    });

    observer.observe(document.body, { childList: true });
}

function initSubmitSpinnerRecovery() {
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        document.querySelectorAll('.qs-submit-busy, [data-submitted="true"]').forEach((btn) => {
            btn.dataset.submitted = 'false';
            btn.classList.remove('opacity-80', 'cursor-wait', 'qs-submit-busy');
            btn.querySelector('.qs-btn-spinner')?.remove();
        });
    });
}

function initMicroInteractions() {
    initLazyImageReveal();
    initHeartBurst();
    initPhotoSwapAnimation();
    initCopyPop();
    initChartReveal();
    initSlidingFilterBars();
    initUploadThumbStagger();
    initToastIconPolish();
    initSubmitSpinnerRecovery();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMicroInteractions);
} else {
    initMicroInteractions();
}
