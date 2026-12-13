import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Feature-detect discrete `display` transition for top-layer <dialog> exit fallback
let supportsDisplayTransition;
function canTransitionDisplay() {
    if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
    if (!window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
        return false;
    }
    const probe = document.createElement('div');
    probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
    document.body.appendChild(probe);
    getComputedStyle(probe).display;
    probe.style.display = 'none';
    supportsDisplayTransition = getComputedStyle(probe).display === 'block';
    probe.remove();
    return supportsDisplayTransition;
}

function supportsTopLayerExit() {
    return window.CSS?.supports?.('overlay', 'auto') && canTransitionDisplay();
}

async function closeDialogSmoothly(dialog, returnValue = 'cancel') {
    if (!dialog || !dialog.open) return;
    if (!supportsTopLayerExit()) {
        dialog.setAttribute('data-closing', '');
        const animations = typeof dialog.getAnimations === 'function'
            ? dialog.getAnimations({ subtree: true })
            : [];
        if (animations.length > 0) {
            await Promise.race([
                Promise.allSettled(animations.map((a) => a.finished)),
                new Promise((r) => setTimeout(r, 800)),
            ]);
        }
        if (!dialog.hasAttribute('data-closing')) return;
        dialog.removeAttribute('data-closing');
    }
    dialog.close(returnValue);
}

document.addEventListener('DOMContentLoaded', () => {
    const prefersMotion = window.matchMedia('(prefers-reduced-motion: no-preference)').matches;

    // 1. Progressive top-layer dialog entry/exit + light-dismiss fallback
    document.querySelectorAll('dialog.qs-dialog').forEach((dialog) => {
        dialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            closeDialogSmoothly(dialog, 'cancel');
        });
    });

    if (!('closedBy' in HTMLDialogElement.prototype)) {
        const isOutside = (e, dialog) => {
            const rect = dialog.getBoundingClientRect();
            return e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom;
        };

        document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => {
                pressedOutside = isOutside(e, dialog);
            });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && isOutside(e, dialog)) {
                    closeDialogSmoothly(dialog, 'dismiss');
                }
            });
        });
    }

    // Declarative modal triggers
    document.querySelectorAll('[data-open-dialog]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-open-dialog');
            const dialog = document.getElementById(targetId);
            if (!dialog) return;

            dialog.removeAttribute('data-closing');

            const action = trigger.getAttribute('data-form-action');
            const title = trigger.getAttribute('data-dialog-title');
            const subtitle = trigger.getAttribute('data-dialog-subtitle');

            if (action) {
                const form = dialog.querySelector('form');
                if (form) form.setAttribute('action', action);
            }
            if (title) {
                const titleEl = dialog.querySelector('[data-dialog-title-target]');
                if (titleEl) titleEl.textContent = title;
            }
            if (subtitle) {
                const subEl = dialog.querySelector('[data-dialog-subtitle-target]');
                if (subEl) subEl.textContent = subtitle;
            }

            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', 'open');
            }
        });
    });

    document.querySelectorAll('[data-close-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dialog = btn.closest('dialog');
            if (dialog) closeDialogSmoothly(dialog, 'cancel');
        });
    });

    // 2. Mobile drawer wiring
    const drawer = document.getElementById('mobileNavDrawer');
    const drawerOpenBtn = document.getElementById('mobileDrawerOpenBtn');
    const drawerCloseBtn = document.getElementById('mobileDrawerCloseBtn');

    if (drawer && drawerOpenBtn) {
        drawerOpenBtn.addEventListener('click', () => {
            drawer.showModal();
            drawerOpenBtn.setAttribute('aria-expanded', 'true');
        });
        drawer.addEventListener('close', () => {
            drawerOpenBtn.setAttribute('aria-expanded', 'false');
        });
        drawer.addEventListener('click', (e) => {
            const panel = drawer.querySelector('.qs-drawer-panel');
            if (panel && !panel.contains(e.target)) {
                drawer.close();
            }
        });
    }
    if (drawer && drawerCloseBtn) {
        drawerCloseBtn.addEventListener('click', () => drawer.close());
    }

    // 3. Password reveal toggle buttons
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!input) return;
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
            btn.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
            const label = btn.querySelector('[data-toggle-label]');
            if (label) label.textContent = showing ? 'Show' : 'Hide';
        });
    });

    // 4. Sticky header scrolled state + scroll progress fallback
    const siteHeader = document.querySelector('[data-site-header]');
    const needsProgressFallback = !window.CSS?.supports?.('animation-timeline', 'scroll()');
    if (siteHeader || needsProgressFallback) {
        let scrollRaf = false;
        const updateScrollChrome = () => {
            scrollRaf = false;
            const y = window.scrollY || document.documentElement.scrollTop || 0;
            if (siteHeader) {
                siteHeader.setAttribute('data-scrolled', y > 20 ? 'true' : 'false');
            }
            if (needsProgressFallback) {
                const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                const progress = Math.min(1, Math.max(0, y / maxScroll));
                document.documentElement.style.setProperty('--qs-scroll-progress', progress.toFixed(4));
            }
        };
        updateScrollChrome();
        window.addEventListener('scroll', () => {
            if (!scrollRaf) {
                scrollRaf = true;
                requestAnimationFrame(updateScrollChrome);
            }
        }, { passive: true });
    }

    // 5. Scroll-triggered stagger reveal ([data-reveal])
    const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
    if (revealEls.length > 0 && prefersMotion && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('qs-js-reveal');
        revealEls.forEach((el) => {
            const delay = el.getAttribute('data-reveal-delay');
            if (delay) {
                el.style.setProperty('--reveal-delay', `${delay}ms`);
            }
        });

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight * 0.98) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '40px 0px -2% 0px',
            threshold: 0.02,
        });

        const sweepPassedReveals = () => {
            const thresholdY = window.innerHeight * 0.98;
            revealEls.forEach((el) => {
                if (el.classList.contains('is-visible')) return;
                const rect = el.getBoundingClientRect();
                if (rect.width === 0 && rect.height === 0) return;
                if (rect.top < thresholdY) {
                    el.classList.add('is-visible');
                    revealObserver.unobserve(el);
                }
            });
        };

        revealEls.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.98) {
                el.classList.add('is-visible');
            } else {
                revealObserver.observe(el);
            }
        });

        let sweepRaf = false;
        window.addEventListener('scroll', () => {
            if (!sweepRaf) {
                sweepRaf = true;
                requestAnimationFrame(() => {
                    sweepRaf = false;
                    sweepPassedReveals();
                });
            }
        }, { passive: true });
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 6. Animated stat count-up ([data-count-to])
    const countEls = Array.from(document.querySelectorAll('[data-count-to]'));
    if (countEls.length > 0 && prefersMotion) {
        const animateCounter = (el) => {
            if (el.dataset.counted === 'true') return;
            el.dataset.counted = 'true';
            const target = parseFloat(el.getAttribute('data-count-to') || '0');
            const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const duration = 850;
            const start = performance.now();

            const step = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const val = target * eased;
                el.textContent = `${prefix}${val.toFixed(decimals)}${suffix}`;
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = `${prefix}${target.toFixed(decimals)}${suffix}`;
                }
            };
            requestAnimationFrame(step);
        };

        if ('IntersectionObserver' in window) {
            const countObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            countEls.forEach((el) => countObserver.observe(el));
        } else {
            countEls.forEach(animateCounter);
        }
    }

    // 7. Mobile App Bottom Dock active section tracking
    const dockLinks = Array.from(document.querySelectorAll('[data-mobile-dock] [data-dock-section]'));
    if (dockLinks.length > 0 && 'IntersectionObserver' in window) {
        const sectionMap = new Map();
        dockLinks.forEach((link) => {
            const targetId = link.getAttribute('data-dock-section');
            const section = targetId ? document.getElementById(targetId) : null;
            if (section) sectionMap.set(section, link);
        });

        if (sectionMap.size > 0) {
            const dockObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const activeLink = sectionMap.get(entry.target);
                        if (!activeLink) return;
                        dockLinks.forEach((l) => l.setAttribute('data-active', l === activeLink ? 'true' : 'false'));
                    }
                });
            }, {
                rootMargin: '-28% 0px -55% 0px',
                threshold: 0.01,
            });
            sectionMap.forEach((_, section) => dockObserver.observe(section));
        }
    }

    // 8. Smooth photo thumbnail swap on stay detail page
    document.querySelectorAll('[data-swap-photo]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const main = document.getElementById('mainPropertyPhoto');
            const nextSrc = btn.getAttribute('data-swap-photo');
            if (!main || !nextSrc || main.getAttribute('src') === nextSrc) return;

            document.querySelectorAll('[data-swap-photo]').forEach((b) => b.classList.remove('ring-2', 'ring-forest-600'));
            btn.classList.add('ring-2', 'ring-forest-600');

            if (!prefersMotion) {
                main.src = nextSrc;
                return;
            }
            main.style.transition = 'opacity 0.18s ease';
            main.style.opacity = '0.35';
            setTimeout(() => {
                main.src = nextSrc;
                main.style.opacity = '1';
            }, 140);
        });
    });

    // 9. Accessible horizontal scroll-snap carousel
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('.qs-carousel-track');
        const prevBtn = carousel.querySelector('[data-direction="previous"]');
        const nextBtn = carousel.querySelector('[data-direction="next"]');
        const markersWrap = carousel.querySelector('.qs-carousel-markers');
        const statusEl = carousel.querySelector('[data-carousel-status]');
        const counterEl = carousel.querySelector('[data-carousel-counter]');
        if (!track) return;

        const slides = Array.from(track.children);
        if (slides.length === 0) return;

        let currentIndex = 0;

        if (markersWrap) {
            markersWrap.innerHTML = '';
            slides.forEach((slide, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('aria-label', `Go to slide ${idx + 1} of ${slides.length}`);
                if (idx === 0) btn.setAttribute('aria-current', 'true');
                const dot = document.createElement('span');
                btn.appendChild(dot);
                btn.addEventListener('click', () => scrollToSlide(idx));
                markersWrap.appendChild(btn);
            });
        }

        function getSlideOffset(idx) {
            const slide = slides[idx];
            if (!slide) return 0;
            return slide.offsetLeft - track.offsetLeft;
        }

        function updateCounter(activeIdx) {
            if (counterEl) {
                counterEl.textContent = `${activeIdx + 1} / ${slides.length}`;
            }
        }

        function scrollToSlide(idx) {
            const clamped = ((idx % slides.length) + slides.length) % slides.length;
            currentIndex = clamped;
            updateMarkers(clamped);
            updateCounter(clamped);
            track.scrollTo({ left: getSlideOffset(clamped) });
        }

        function updateMarkers(activeIdx) {
            if (!markersWrap) return;
            Array.from(markersWrap.children).forEach((btn, idx) => {
                if (idx === activeIdx) btn.setAttribute('aria-current', 'true');
                else btn.removeAttribute('aria-current');
            });
        }

        function getNearestSlideIndex() {
            const scrollLeft = track.scrollLeft;
            let bestIdx = 0;
            let bestDist = Infinity;
            slides.forEach((slide, idx) => {
                const dist = Math.abs((slide.offsetLeft - track.offsetLeft) - scrollLeft);
                if (dist < bestDist) {
                    bestDist = dist;
                    bestIdx = idx;
                }
            });
            return bestIdx;
        }

        prevBtn?.addEventListener('click', () => scrollToSlide(currentIndex - 1));
        nextBtn?.addEventListener('click', () => scrollToSlide(currentIndex + 1));

        track.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                e.preventDefault();
                scrollToSlide(currentIndex + 1);
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                scrollToSlide(currentIndex - 1);
            }
        });

        // Desktop pointer drag-to-scroll while preserving normal link/button clicks
        let isMouseDown = false;
        let startX = 0;
        let startScrollLeft = 0;
        let hasDragged = false;

        track.addEventListener('mousedown', (e) => {
            if (e.button !== 0 || e.target.closest('button, input, select, textarea')) return;
            isMouseDown = true;
            hasDragged = false;
            startX = e.pageX;
            startScrollLeft = track.scrollLeft;
        });

        window.addEventListener('mousemove', (e) => {
            if (!isMouseDown) return;
            const delta = e.pageX - startX;
            if (Math.abs(delta) > 6) {
                hasDragged = true;
                track.classList.add('is-dragging');
                track.scrollLeft = startScrollLeft - delta;
            }
        });

        window.addEventListener('mouseup', () => {
            if (!isMouseDown) return;
            isMouseDown = false;
            track.classList.remove('is-dragging');
            if (hasDragged) {
                setTimeout(() => { hasDragged = false; }, 60);
            }
        });

        track.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);

        let rafPending = false;
        track.addEventListener('scroll', () => {
            if (rafPending) return;
            rafPending = true;
            requestAnimationFrame(() => {
                rafPending = false;
                const nearest = getNearestSlideIndex();
                if (nearest !== currentIndex) {
                    currentIndex = nearest;
                    updateMarkers(nearest);
                    updateCounter(nearest);
                }
            });
        }, { passive: true });

        const announce = () => {
            const nearest = getNearestSlideIndex();
            currentIndex = nearest;
            updateMarkers(nearest);
            updateCounter(nearest);
            if (statusEl) {
                statusEl.textContent = `Slide ${nearest + 1} of ${slides.length}`;
            }
        };

        if ('onscrollend' in window) {
            track.addEventListener('scrollend', announce);
        } else {
            let timer;
            track.addEventListener('scroll', () => {
                clearTimeout(timer);
                timer = setTimeout(announce, 140);
            }, { passive: true });
        }
    });
});
