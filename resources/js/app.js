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

    // Declarative modal triggers (supports delete/confirm/inquiry/lightbox/ID/pay/support/CRUD dialogs)
    document.querySelectorAll('[data-open-dialog]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-open-dialog');
            const dialog = document.getElementById(targetId);
            if (!dialog) return;

            dialog.removeAttribute('data-closing');

            const action = trigger.getAttribute('data-form-action') || trigger.getAttribute('data-dialog-action');
            const badge = trigger.getAttribute('data-dialog-badge');
            const title = trigger.getAttribute('data-dialog-title');
            const subtitle = trigger.getAttribute('data-dialog-subtitle');
            const notes = trigger.getAttribute('data-dialog-notes');
            const imageSrc = trigger.getAttribute('data-dialog-image');
            const idDocUrl = trigger.getAttribute('data-id-doc-url');
            const method = trigger.getAttribute('data-dialog-method');
            const confirmLabel = trigger.getAttribute('data-dialog-confirm-label');
            const confirmVariant = trigger.getAttribute('data-dialog-confirm-variant');
            const valuesJson = trigger.getAttribute('data-dialog-values');
            const maxJson = trigger.getAttribute('data-dialog-max');

            const form = dialog.querySelector('form');
            if (form) {
                if (action) {
                    form.setAttribute('action', action);
                    let actionMirror = form.querySelector('input[name="_form_action"]');
                    if (!actionMirror) {
                        actionMirror = document.createElement('input');
                        actionMirror.type = 'hidden';
                        actionMirror.name = '_form_action';
                        form.appendChild(actionMirror);
                    }
                    actionMirror.value = action;
                }

                const methodInput = form.querySelector('[data-dialog-method-input], input[name="_method"]');
                if (methodInput) {
                    const effectiveMethod = (method || methodInput.dataset.defaultMethod || 'DELETE').toUpperCase();
                    if (effectiveMethod === 'POST') {
                        methodInput.disabled = true;
                        methodInput.value = 'POST';
                    } else {
                        methodInput.disabled = false;
                        methodInput.value = effectiveMethod;
                    }
                }

                if (valuesJson) {
                    try {
                        const vals = JSON.parse(valuesJson);
                        Object.entries(vals).forEach(([fieldName, fieldVal]) => {
                            const field = form.querySelector(`[name="${fieldName}"]`);
                            if (!field) return;
                            if (field.type === 'checkbox') {
                                field.checked = fieldVal === true || fieldVal === '1' || fieldVal === 1;
                            } else {
                                field.value = fieldVal ?? '';
                            }
                        });
                    } catch (_) {
                        // Ignore malformed JSON attribute
                    }
                }

                if (maxJson) {
                    try {
                        const maxes = JSON.parse(maxJson);
                        Object.entries(maxes).forEach(([fieldName, maxVal]) => {
                            const field = form.querySelector(`[name="${fieldName}"]`);
                            if (field && maxVal !== null && maxVal !== undefined && maxVal !== '') {
                                field.setAttribute('max', String(maxVal));
                            }
                        });
                    } catch (_) {
                        // Ignore malformed JSON attribute
                    }
                }
            }

            const badgeEl = dialog.querySelector('[data-dialog-badge-target]');
            if (badgeEl) {
                if (badge) {
                    badgeEl.textContent = badge;
                    badgeEl.classList.remove('hidden');
                } else if (trigger.hasAttribute('data-dialog-badge')) {
                    badgeEl.classList.add('hidden');
                }
            }
            if (title) {
                const titleEl = dialog.querySelector('[data-dialog-title-target]');
                if (titleEl) titleEl.textContent = title;
            }
            if (subtitle !== null) {
                const subEl = dialog.querySelector('[data-dialog-subtitle-target]');
                if (subEl) subEl.textContent = subtitle;
            }
            const notesEl = dialog.querySelector('[data-dialog-notes-target]');
            if (notesEl) {
                if (notes) {
                    notesEl.textContent = notes;
                    notesEl.classList.remove('hidden');
                } else {
                    notesEl.textContent = '';
                    notesEl.classList.add('hidden');
                }
            }
            if (imageSrc) {
                const imgEl = dialog.querySelector('[data-dialog-image-target]');
                if (imgEl) imgEl.setAttribute('src', imageSrc);
            }
            if (idDocUrl) {
                const frame = dialog.querySelector('#idDocPreviewFrame');
                const openTab = dialog.querySelector('#idDocOpenTab');
                if (frame) frame.setAttribute('src', idDocUrl);
                if (openTab) openTab.setAttribute('href', idDocUrl);
            }

            const confirmBtn = dialog.querySelector('[data-dialog-confirm-btn]');
            if (confirmBtn) {
                confirmBtn.textContent = confirmLabel || confirmBtn.dataset.defaultLabel || 'Confirm Delete';
                const variant = confirmVariant || confirmBtn.dataset.defaultVariant || 'danger';
                confirmBtn.className = variant === 'gold'
                    ? 'qs-shine qs-btn-gold px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm min-h-[42px]'
                    : (variant === 'dark'
                        ? 'qs-btn-dark px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm min-h-[42px]'
                        : 'px-5 py-2.5 rounded-xl bg-danger-600 hover:bg-danger-700 text-white text-sm font-semibold shadow-sm min-h-[42px]');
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

    // Re-open any modal dialog that reported Laravel validation errors
    const autoOpenModal = document.querySelector('dialog[data-auto-open-dialog="true"]');
    if (autoOpenModal) {
        if (typeof autoOpenModal.showModal === 'function') {
            autoOpenModal.showModal();
        } else {
            autoOpenModal.setAttribute('open', 'open');
        }
    }

    // 2. Password reveal toggle buttons (swaps text label and/or eye/eye-off Lucide icons)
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

            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeClosed = btn.querySelector('[data-eye-closed]');
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', !showing);
                eyeClosed.classList.toggle('hidden', showing);
            }
        });
    });

    // 3. Sticky header scrolled state + scroll progress fallback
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

    // 4. Global Auto-Motion Orchestrator + Scroll-Triggered Stagger Reveal (All Pages)
    let pendingStayCardImg = null;
    let pendingStayHrefPath = null;

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest?.('a.qs-card-link, [data-map-selected-link]');
        if (!trigger) return;
        const href = trigger.getAttribute('href');
        if (!href) return;
        try {
            const url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            const card = trigger.closest('.qs-card');
            const img = card?.querySelector('.qs-card-media img, [data-map-selected-img]');
            pendingStayHrefPath = url.pathname;
            pendingStayCardImg = img || null;
        } catch {
            pendingStayHrefPath = null;
            pendingStayCardImg = null;
        }
    });

    window.addEventListener('pageswap', (event) => {
        if (!event.viewTransition || !pendingStayHrefPath) return;
        try {
            const destUrl = event.activation?.entry?.url ? new URL(event.activation.entry.url) : null;
            if (!destUrl || destUrl.pathname !== pendingStayHrefPath) return;
            sessionStorage.setItem('qs_vt_stay_href', destUrl.pathname);
            if (pendingStayCardImg) {
                pendingStayCardImg.style.viewTransitionName = 'qs-stay-hero';
            }
        } catch {
            // Ignore private mode storage errors
        }
    });

    window.addEventListener('pageshow', () => {
        if (pendingStayCardImg) {
            pendingStayCardImg.style.viewTransitionName = '';
            pendingStayCardImg = null;
            pendingStayHrefPath = null;
        }
    });

    const supportsNativeSiblingIndex = window.CSS?.supports?.('animation-delay: calc(sibling-index() * 0.1s)');

    const applySiblingFallback = (container) => {
        if (supportsNativeSiblingIndex) return;
        Array.from(container.children).slice(0, 12).forEach((child, idx) => {
            child.style.setProperty('--sibling-index', String(idx));
        });
    };

    const registerAutoMotion = () => {
        const mainRoot = document.getElementById('main-content');
        if (!mainRoot || !prefersMotion) return;

        // Find the actual visible page content wrapper inside <main> (skipping hidden responsive banners or flash alert wrappers)
        const visibleDirect = Array.from(mainRoot.children).filter((el) => {
            if (getComputedStyle(el).display === 'none') return false;
            if (el.querySelector(':scope > [role="status"], :scope > [role="alert"]') && el.children.length === 1) return false;
            return true;
        });
        const pageWrap = visibleDirect.find((el) => el.children.length > 0 && !el.classList.contains('lg:hidden')) || visibleDirect[0];

        // Above-the-fold page intro banner / header strip when custom hero animations aren't set
        if (pageWrap && !pageWrap.querySelector('.qs-hero-anim')) {
            const intro = Array.from(pageWrap.children).find((ch) => getComputedStyle(ch).display !== 'none');
            if (
                intro &&
                !intro.matches('.grid') &&
                !intro.hasAttribute('data-reveal') &&
                !intro.hasAttribute('data-no-reveal')
            ) {
                intro.setAttribute('data-page-enter', '');
            }
        }

        // Subtle cascade stagger for KPI grids, property grids, notification stacks & tables
        mainRoot.querySelectorAll('.grid, .space-y-3, .space-y-4').forEach((container) => {
            if (container.closest('[data-carousel], .leaflet-container, dialog') || container.hasAttribute('data-no-reveal')) return;
            if (container.children.length >= 2 && container.children.length <= 16) {
                const cards = Array.from(container.children).filter(
                    (ch) => ch.classList?.contains('qs-card') || ch.querySelector?.('.qs-card') || ch.matches?.('details.qs-accordion')
                );
                if (cards.length >= 2 && !container.hasAttribute('data-stagger')) {
                    const rect = container.getBoundingClientRect();
                    if (rect.top < window.innerHeight * 0.96) {
                        container.setAttribute('data-stagger', '');
                        applySiblingFallback(container);
                    }
                }
            }
        });

        mainRoot.querySelectorAll('.qs-table tbody').forEach((tbody) => {
            if (tbody.closest('dialog') || tbody.children.length < 2) return;
            if (!tbody.hasAttribute('data-stagger')) {
                tbody.setAttribute('data-stagger', 'fast');
                applySiblingFallback(tbody);
            }
        });

        // Auto-tag major sections & card blocks below the fold for smooth scroll reveal across all routes
        const thresholdY = window.innerHeight * 0.96;
        mainRoot.querySelectorAll('section, form.qs-card, .qs-table-wrap').forEach((el) => {
            if (
                el.hasAttribute('data-reveal') ||
                el.hasAttribute('data-no-reveal') ||
                el.hasAttribute('data-page-enter') ||
                el.closest('dialog, .qs-hero-anim, [data-reveal], .leaflet-container') ||
                el.classList.contains('hidden') ||
                el.hidden
            ) {
                return;
            }
            const rect = el.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0 && rect.top >= thresholdY) {
                el.setAttribute('data-reveal', '');
            }
        });
    };

    registerAutoMotion();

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
                    entry.target.removeAttribute('data-reveal-pending');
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
                    el.removeAttribute('data-reveal-pending');
                    el.classList.add('is-visible');
                    revealObserver.unobserve(el);
                }
            });
        };

        const initialFoldY = window.innerHeight * 0.96;
        revealEls.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < initialFoldY || (rect.width === 0 && rect.height === 0)) {
                el.classList.add('is-visible');
            } else {
                el.setAttribute('data-reveal-pending', 'true');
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

    // 5. Animated stat count-up ([data-count-to]) with comma & prefix support
    const countEls = Array.from(document.querySelectorAll('[data-count-to]'));
    if (countEls.length > 0 && prefersMotion) {
        const formatNumber = (val, decimals, useCommas) => {
            const fixed = val.toFixed(decimals);
            if (!useCommas) return fixed;
            const [whole, frac] = fixed.split('.');
            const withCommas = Number(whole).toLocaleString('en-US');
            return frac !== undefined ? `${withCommas}.${frac}` : withCommas;
        };

        const animateCounter = (el) => {
            if (el.dataset.counted === 'true') return;
            el.dataset.counted = 'true';
            const target = parseFloat(el.getAttribute('data-count-to') || '0');
            if (!Number.isFinite(target)) return;
            const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const useCommas = el.getAttribute('data-format') === 'comma';
            const duration = 760;
            const start = performance.now();

            const step = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const val = target * eased;
                el.textContent = `${prefix}${formatNumber(val, decimals, useCommas)}${suffix}`;
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = `${prefix}${formatNumber(target, decimals, useCommas)}${suffix}`;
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

    // 6. Mobile App Bottom Dock active section tracking (native CSS scroll-target-group with IntersectionObserver fallback)
    const dockContainer = document.querySelector('[data-mobile-dock]');
    const dockLinks = Array.from(document.querySelectorAll('[data-mobile-dock] [data-dock-section]'));
    if (dockContainer && dockLinks.length > 0) {
        if (window.CSS?.supports?.('scroll-target-group', 'auto')) {
            const syncScrollspyAria = () => {
                const currentLink = dockContainer.querySelector('a:target-current');
                if (!currentLink) return;
                dockLinks.forEach((l) => {
                    const isCurrent = l === currentLink;
                    l.setAttribute('data-active', isCurrent ? 'true' : 'false');
                    if (isCurrent) {
                        l.setAttribute('aria-current', 'location');
                    } else {
                        l.removeAttribute('aria-current');
                    }
                });
            };
            syncScrollspyAria();
            document.addEventListener('scrollend', syncScrollspyAria);
        } else if ('IntersectionObserver' in window) {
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
                            dockLinks.forEach((l) => {
                                const isCurrent = l === activeLink;
                                l.classList.toggle('target-current', isCurrent);
                                l.setAttribute('data-active', isCurrent ? 'true' : 'false');
                                if (isCurrent) {
                                    l.setAttribute('aria-current', 'location');
                                } else {
                                    l.removeAttribute('aria-current');
                                }
                            });
                        }
                    });
                }, {
                    rootMargin: '-25% 0px -55% 0px',
                    threshold: 0.01,
                });
                sectionMap.forEach((_, section) => dockObserver.observe(section));
            }
        }
    }

    // 7. Smooth photo thumbnail swap + lightbox sync on stay detail page
    document.querySelectorAll('[data-swap-photo]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const main = document.getElementById('mainPropertyPhoto');
            const zoomBtn = document.querySelector('[data-main-zoom-trigger]');
            const nextSrc = btn.getAttribute('data-swap-photo');
            if (!main || !nextSrc || main.getAttribute('src') === nextSrc) return;

            document.querySelectorAll('[data-swap-photo]').forEach((b) => b.classList.remove('ring-2', 'ring-gold-500'));
            btn.classList.add('ring-2', 'ring-gold-500');

            if (zoomBtn) {
                zoomBtn.setAttribute('data-dialog-image', nextSrc);
            }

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

    // 8. Accessible horizontal scroll-snap carousel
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
            markersWrap.replaceChildren();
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

    // 9. Non-blocking Live Toast Helper (emoji-free clean typography)
    let toastTimer;
    function showToast(message) {
        let toast = document.getElementById('qsLiveToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'qsLiveToast';
            toast.className = 'qs-toast';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        requestAnimationFrame(() => toast.classList.add('is-shown'));
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-shown'), 2400);
    }
    window.qsToast = showToast;

    // 10. Pointer Gold Spotlight Hover Tracking (.qs-spotlight)
    if (prefersMotion && window.matchMedia('(hover: hover)').matches) {
        document.querySelectorAll('.qs-spotlight').forEach((el) => {
            el.addEventListener('pointermove', (e) => {
                const rect = el.getBoundingClientRect();
                el.style.setProperty('--qs-mx', `${((e.clientX - rect.left) / rect.width * 100).toFixed(1)}%`);
                el.style.setProperty('--qs-my', `${((e.clientY - rect.top) / rect.height * 100).toFixed(1)}%`);
            }, { passive: true });
        });
    }

    // 11. Floating Back-to-Top Button ([data-back-to-top])
    const backToTopBtn = document.querySelector('[data-back-to-top]');
    if (backToTopBtn) {
        let topRaf = false;
        const syncTopBtn = () => {
            topRaf = false;
            backToTopBtn.setAttribute('data-visible', (window.scrollY || 0) > 420 ? 'true' : 'false');
        };
        syncTopBtn();
        window.addEventListener('scroll', () => {
            if (!topRaf) {
                topRaf = true;
                requestAnimationFrame(syncTopBtn);
            }
        }, { passive: true });
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersMotion ? 'smooth' : 'auto' });
        });
    }

    // 12. Database-Backed Saved / Favorite Stays Toggle (Members)
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const savedFilterBtn = document.querySelector('[data-saved-filter]');

    const getSavedIdsSet = () => {
        const set = new Set();
        document.querySelectorAll('[data-favorite-btn][data-favorited="true"]').forEach((btn) => {
            const id = String(btn.getAttribute('data-favorite-btn') || '');
            if (id) set.add(id);
        });
        return set;
    };

    const runScopedListTransition = (scopeEl, updateFn) => {
        if (!prefersMotion || !scopeEl || !('startViewTransition' in Element.prototype)) {
            updateFn();
            return;
        }
        scopeEl.setAttribute('data-vt-active', 'true');
        const transition = scopeEl.startViewTransition(() => {
            updateFn();
        });
        transition.ready.catch(() => {});
        transition.finished.finally(() => {
            scopeEl.removeAttribute('data-vt-active');
        });
    };

    const applySavedFilter = (activate, silent = false) => {
        if (!savedFilterBtn) return;
        const scopeEl = document.getElementById('renterDirectorySection');

        const performUpdate = () => {
            savedFilterBtn.setAttribute('aria-pressed', activate ? 'true' : 'false');
            savedFilterBtn.classList.toggle('bg-charcoal-900', activate);
            savedFilterBtn.classList.toggle('text-ivory-100', activate);
            savedFilterBtn.classList.toggle('border-charcoal-900', activate);
            savedFilterBtn.classList.toggle('bg-white', !activate);
            savedFilterBtn.classList.toggle('text-charcoal-900', !activate);

            const favs = getSavedIdsSet();
            const items = document.querySelectorAll('[data-renter-property-item]');
            let visibleCount = 0;
            items.forEach((el) => {
                const pid = String(el.getAttribute('data-property-id') || '');
                const show = !activate || favs.has(pid);
                el.classList.toggle('hidden', !show);
                el.hidden = !show;
                if (show) visibleCount += 1;
            });

            const emptySavedState = document.getElementById('emptySavedFilterState');
            if (emptySavedState) {
                emptySavedState.classList.toggle('hidden', !(activate && visibleCount === 0));
            }

            if (!silent) {
                showToast(activate ? `Showing ${visibleCount} saved ${visibleCount === 1 ? 'stay' : 'stays'}` : 'Showing all verified stays');
            }
        };

        if (silent) {
            performUpdate();
        } else {
            runScopedListTransition(scopeEl, performUpdate);
        }
    };

    document.querySelectorAll('[data-favorite-btn]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = String(btn.getAttribute('data-favorite-btn') || '');
            const url = btn.getAttribute('data-favorite-url');
            if (!id || !url || btn.dataset.busy === 'true') return;

            btn.dataset.busy = 'true';
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!res.ok) throw new Error('Favorite request failed');
                const data = await res.json();
                const isFav = Boolean(data.favorited);

                document.querySelectorAll(`[data-favorite-btn="${id}"]`).forEach((matchBtn) => {
                    matchBtn.setAttribute('data-favorited', isFav ? 'true' : 'false');
                    matchBtn.setAttribute('aria-pressed', isFav ? 'true' : 'false');
                });
                if (typeof data.count === 'number') {
                    document.querySelectorAll('[data-saved-count]').forEach((badge) => {
                        badge.textContent = String(data.count);
                    });
                }
                if (savedFilterBtn?.getAttribute('aria-pressed') === 'true') {
                    applySavedFilter(true, true);
                }
                showToast(data.message || (isFav ? 'Saved to favorites' : 'Removed from favorites'));
            } catch {
                showToast('Unable to update favorite right now.');
            } finally {
                delete btn.dataset.busy;
            }
        });
    });

    // Renter Dashboard Saved Filter Chip ([data-saved-filter]) + URL ?saved=1 auto-activation
    if (savedFilterBtn) {
        const params = new URLSearchParams(window.location.search);
        savedFilterBtn.addEventListener('click', () => {
            const isOnlySaved = savedFilterBtn.getAttribute('aria-pressed') === 'true';
            if (isOnlySaved && params.get('saved') === '1') {
                window.location.href = window.location.pathname;
                return;
            }
            applySavedFilter(!isOnlySaved, false);
        });
        if (params.get('saved') === '1') {
            applySavedFilter(true, true);
            document.getElementById('renterDirectorySection')?.scrollIntoView({ behavior: prefersMotion ? 'smooth' : 'auto', block: 'start' });
        }
    }

    // 13. Copy Link Helper ([data-copy-link])
    document.querySelectorAll('[data-copy-link]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.getAttribute('data-copy-link') || window.location.href;
            const labelEl = btn.querySelector('[data-copy-label]');
            const origLabel = labelEl ? labelEl.textContent : null;
            try {
                await navigator.clipboard.writeText(url);
                if (labelEl) labelEl.textContent = 'Copied';
                showToast('Stay link copied to clipboard');
                setTimeout(() => {
                    if (labelEl && origLabel) labelEl.textContent = origLabel;
                }, 1800);
            } catch {
                showToast(url);
            }
        });
    });

    // 14. Instant Client-Side Filter Tabs ([data-filter-group]) with Scoped Transition
    document.querySelectorAll('[data-filter-group]').forEach((groupEl) => {
        const groupName = groupEl.getAttribute('data-filter-group');
        const buttons = groupEl.querySelectorAll('[data-filter-value]');
        const targets = document.querySelectorAll(`[data-filter-item="${groupName}"]`);
        const countTarget = document.querySelector(`[data-filter-count="${groupName}"]`);

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const val = btn.getAttribute('data-filter-value') || 'all';
                buttons.forEach((b) => {
                    const active = b === btn;
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                    b.classList.toggle('bg-charcoal-900', active);
                    b.classList.toggle('text-ivory-100', active);
                    b.classList.toggle('border-charcoal-900', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-charcoal-900', !active);
                });

                const listContainer = document.querySelector(`[data-filter-list="${groupName}"]`);
                const scopeEl = listContainer || targets[0]?.parentElement;

                runScopedListTransition(scopeEl, () => {
                    let shown = 0;
                    targets.forEach((row) => {
                        const tags = (row.getAttribute('data-filter-tags') || '').split(/\s+/);
                        const match = val === 'all' || tags.includes(val);
                        row.classList.toggle('hidden', !match);
                        row.hidden = !match;
                        if (match) shown += 1;
                    });

                    if (countTarget) countTarget.textContent = String(shown);
                    const emptyBanner = document.querySelector(`[data-filter-empty="${groupName}"]`);
                    if (emptyBanner) emptyBanner.classList.toggle('hidden', shown > 0);
                    if (listContainer) listContainer.classList.toggle('hidden', shown === 0);
                });
            });
        });
    });

    // 15. Interactive Chat Quick Reply Chips ([data-quick-reply])
    document.querySelectorAll('[data-quick-reply]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const targetId = chip.getAttribute('data-quick-target');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;
            input.value = chip.getAttribute('data-quick-reply') || '';
            input.focus();
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });

    // 16. Live Image Preview, Gallery Thumbnails & Client-Side Compression ([data-image-preview-input], [data-image-optimize])
    const formatUploadBytes = (bytes) => {
        if (!bytes || bytes < 1024) return `${bytes || 0} B`;
        if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
    };

    const decodeImageSource = async (file) => {
        if (typeof createImageBitmap === 'function') {
            try {
                const bitmap = await createImageBitmap(file);
                return {
                    width: bitmap.width,
                    height: bitmap.height,
                    draw: (ctx, w, h) => ctx.drawImage(bitmap, 0, 0, w, h),
                    release: () => bitmap.close?.(),
                };
            } catch (_) {
                // Fall back to HTMLImageElement below
            }
        }
        return new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => {
                resolve({
                    width: img.naturalWidth || img.width,
                    height: img.naturalHeight || img.height,
                    draw: (ctx, w, h) => ctx.drawImage(img, 0, 0, w, h),
                    release: () => URL.revokeObjectURL(url),
                });
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                reject(new Error('Image decode failed'));
            };
            img.src = url;
        });
    };

    const canvasToJpegBlob = (canvas, quality) => new Promise((resolve) => {
        canvas.toBlob((blob) => resolve(blob), 'image/jpeg', quality);
    });

    const optimizeImageFile = async (file, { maxDimension = 1600, targetMaxBytes = 680 * 1024 } = {}) => {
        const lowerName = (file?.name || '').toLowerCase();
        const isWebSafeMime = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'].includes((file?.type || '').toLowerCase());
        const isImageCandidate = (file?.type || '').startsWith('image/')
            || /\.(jpe?g|png|webp|heic|heif|bmp|avif|gif)$/i.test(lowerName);

        if (!isImageCandidate || file?.type === 'image/svg+xml') {
            return { file, compressed: false, skipped: true };
        }

        if (isWebSafeMime && file.size <= 350 * 1024) {
            return { file, compressed: false };
        }

        let decoded;
        try {
            decoded = await decodeImageSource(file);
        } catch (_) {
            return { file, compressed: false, decodeFailed: true };
        }

        try {
            const srcW = Math.max(1, decoded.width);
            const srcH = Math.max(1, decoded.height);
            let scale = Math.min(1, maxDimension / Math.max(srcW, srcH));
            let targetW = Math.max(1, Math.round(srcW * scale));
            let targetH = Math.max(1, Math.round(srcH * scale));

            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            if (!ctx) {
                return { file, compressed: false };
            }

            const renderAt = async (w, h, qualities) => {
                canvas.width = w;
                canvas.height = h;
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, w, h);
                decoded.draw(ctx, w, h);

                let bestBlob = null;
                for (const q of qualities) {
                    const blob = await canvasToJpegBlob(canvas, q);
                    if (blob && (!bestBlob || blob.size < bestBlob.size)) {
                        bestBlob = blob;
                    }
                    if (blob && blob.size <= targetMaxBytes) {
                        return blob;
                    }
                }
                return bestBlob;
            };

            let bestBlob = await renderAt(targetW, targetH, [0.85, 0.76, 0.66]);
            if (bestBlob && bestBlob.size > targetMaxBytes) {
                const shrinkW = Math.max(480, Math.round(targetW * 0.75));
                const shrinkH = Math.max(360, Math.round(targetH * 0.75));
                const smallerBlob = await renderAt(shrinkW, shrinkH, [0.74, 0.62]);
                if (smallerBlob && smallerBlob.size < bestBlob.size) {
                    bestBlob = smallerBlob;
                }
            }

            if (!bestBlob) {
                return { file, compressed: false };
            }

            // Keep original if it was already a web-safe image under target limit and smaller than re-encoded JPEG
            if (isWebSafeMime && file.size <= targetMaxBytes && bestBlob.size >= file.size) {
                return { file, compressed: false };
            }

            const baseName = (file.name || 'photo').replace(/\.[^.]+$/, '') || 'photo';
            const optimizedFile = new File([bestBlob], `${baseName}.jpg`, {
                type: 'image/jpeg',
                lastModified: Date.now(),
            });

            return {
                file: optimizedFile,
                compressed: optimizedFile.size < file.size || !isWebSafeMime,
                originalSize: file.size,
            };
        } finally {
            decoded.release?.();
        }
    };

    document.querySelectorAll('[data-image-preview-input], [data-image-optimize]').forEach((input) => {
        if (input.dataset.qsUploadBound === 'true') return;
        input.dataset.qsUploadBound = 'true';

        input.addEventListener('change', async () => {
            const rawFiles = Array.from(input.files || []);
            const statusId = input.getAttribute('data-image-status');
            const statusEl = statusId ? document.getElementById(statusId) : null;
            const galleryPreviewId = input.getAttribute('data-gallery-preview');
            const galleryPreviewEl = galleryPreviewId ? document.getElementById(galleryPreviewId) : null;
            const targetIds = (input.getAttribute('data-image-preview-input') || '')
                .split(',')
                .map((s) => s.trim())
                .filter(Boolean);

            if (rawFiles.length === 0) {
                if (statusEl) {
                    statusEl.textContent = '';
                    statusEl.className = 'mt-1.5 text-[11px] font-medium text-taupe-500 hidden';
                }
                if (galleryPreviewEl) {
                    galleryPreviewEl.innerHTML = '';
                    galleryPreviewEl.classList.add('hidden');
                }
                return;
            }

            const maxFiles = Number(input.getAttribute('data-max-files') || 0);
            let files = rawFiles;
            let trimmedCount = 0;
            if (maxFiles > 0 && rawFiles.length > maxFiles) {
                files = rawFiles.slice(0, maxFiles);
                trimmedCount = rawFiles.length - maxFiles;
            }

            const applySinglePreview = (previewFile) => {
                if (!previewFile || !targetIds.length) return;
                const url = URL.createObjectURL(previewFile);
                targetIds.forEach((id) => {
                    const img = document.getElementById(id);
                    if (img) {
                        if (img.dataset.qsBlobUrl) {
                            URL.revokeObjectURL(img.dataset.qsBlobUrl);
                        }
                        img.dataset.qsBlobUrl = url;
                        img.src = url;
                        img.classList.remove('hidden');
                    }
                });
            };

            applySinglePreview(files[0]);

            if (!input.hasAttribute('data-image-optimize')) {
                showToast(`Preview loaded: ${files[0].name}`);
                return;
            }

            const form = input.closest('form');
            const maxDim = Number(input.getAttribute('data-max-dimension') || (input.multiple ? 1400 : 1600));
            const targetMaxBytes = Number(input.getAttribute('data-max-kb') || (input.multiple ? 450 : 680)) * 1024;

            if (statusEl) {
                statusEl.textContent = `Optimizing ${files.length} photo${files.length > 1 ? 's' : ''} for upload...`;
                statusEl.className = 'mt-1.5 text-[11px] font-medium text-gold-700';
            }

            const workPromise = (async () => {
                const results = await Promise.all(
                    files.map((f) => optimizeImageFile(f, { maxDimension: maxDim, targetMaxBytes }))
                );
                const finalFiles = results.map((r) => r.file);

                if (typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    finalFiles.forEach((f) => dt.items.add(f));
                    input.files = dt.files;
                }

                if (finalFiles[0]) {
                    applySinglePreview(finalFiles[0]);
                }

                if (galleryPreviewEl) {
                    galleryPreviewEl.innerHTML = '';
                    finalFiles.forEach((f) => {
                        const card = document.createElement('div');
                        card.className = 'rounded-xl overflow-hidden border border-beige-200 bg-white shadow-sm';
                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(f);
                        img.alt = f.name;
                        img.className = 'w-full h-14 object-cover';
                        const meta = document.createElement('div');
                        meta.className = 'px-1.5 py-1 text-[10px] font-medium text-taupe-600 truncate text-center';
                        meta.textContent = formatUploadBytes(f.size);
                        card.appendChild(img);
                        card.appendChild(meta);
                        galleryPreviewEl.appendChild(card);
                    });
                    galleryPreviewEl.classList.remove('hidden');
                }

                const totalOrig = files.reduce((acc, f) => acc + (f.size || 0), 0);
                const totalFinal = finalFiles.reduce((acc, f) => acc + (f.size || 0), 0);
                const hasOversizedDecodeFailure = results.some((r) => r.decodeFailed && r.file.size > 1.9 * 1024 * 1024);
                const hasOversizedFile = finalFiles.some((f) => f.size > 1.95 * 1024 * 1024);

                if (statusEl) {
                    if (hasOversizedDecodeFailure || hasOversizedFile) {
                        statusEl.textContent = 'Photo format could not be compressed under 2 MB. Please convert to JPG or PNG (< 2 MB).';
                        statusEl.className = 'mt-1.5 text-[11px] font-semibold text-danger-700';
                        showToast('Photo exceeds 2 MB limit — please pick a JPG or PNG image.');
                    } else {
                        const savedNote = totalFinal < totalOrig
                            ? ` (${formatUploadBytes(totalOrig)} → ${formatUploadBytes(totalFinal)})`
                            : ` (${formatUploadBytes(totalFinal)})`;
                        const trimNote = trimmedCount > 0 ? ` • First ${maxFiles} photos kept` : '';
                        statusEl.textContent = `Ready for upload: ${finalFiles.length} photo${finalFiles.length > 1 ? 's' : ''}${savedNote}${trimNote}`;
                        statusEl.className = 'mt-1.5 text-[11px] font-semibold text-success-700';
                    }
                }
            })();

            if (form) {
                if (!form._qsOptPromises) {
                    form._qsOptPromises = new Set();
                }
                form._qsOptPromises.add(workPromise);
                workPromise.finally(() => {
                    form._qsOptPromises.delete(workPromise);
                });
            }

            await workPromise;
        });
    });

    // 17. Interactive Star Rating Mood Hint ([data-rating-mood])
    const ratingMood = document.querySelector('[data-rating-mood]');
    if (ratingMood) {
        const moods = {
            '1': 'Needs improvement',
            '2': 'Fair stay',
            '3': 'Good overall',
            '4': 'Very comfortable',
            '5': 'Outstanding stay',
        };
        document.querySelectorAll('.qs-stars-input input[name="rating"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                ratingMood.textContent = moods[radio.value] || '';
            });
        });
    }

    // 18. Form Submit Loading Feedback (awaits pending image compression, enforces payload ceiling, preserves submitter button)
    document.querySelectorAll('form[method="POST"], form[method="post"]').forEach((form) => {
        if (form.hasAttribute('data-chat-form')) return;

        form.addEventListener('invalid', (ev) => {
            const target = ev.target;
            if (target && target.classList) {
                target.classList.remove('qs-is-invalid');
                void target.offsetWidth;
                target.classList.add('qs-is-invalid');
                const clearInvalid = () => target.classList.remove('qs-is-invalid');
                target.addEventListener('input', clearInvalid, { once: true });
                target.addEventListener('change', clearInvalid, { once: true });
                setTimeout(clearInvalid, 700);
            }
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid === target) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                showToast('Please complete all highlighted required fields before submitting.');
            }
            form.querySelectorAll('button[type="submit"]').forEach((b) => {
                b.dataset.submitted = 'false';
                b.classList.remove('opacity-80', 'cursor-wait', 'qs-submit-busy');
                b.querySelector('.qs-btn-spinner')?.remove();
            });
        }, true);

        form.addEventListener('submit', async (ev) => {
            if (form.dataset.qsBypassSubmitCheck === 'true') {
                delete form.dataset.qsBypassSubmitCheck;
                return;
            }

            const submitter = (ev.submitter && ev.submitter.closest('button[type="submit"]'))
                || form.querySelector('button[type="submit"]:not([data-no-loading])');

            if (form._qsOptPromises && form._qsOptPromises.size > 0) {
                ev.preventDefault();
                if (submitter && !submitter.dataset.origHtml) {
                    submitter.dataset.origHtml = submitter.innerHTML;
                    submitter.textContent = 'Optimizing photos...';
                    submitter.classList.add('opacity-80', 'cursor-wait');
                }
                await Promise.allSettled(Array.from(form._qsOptPromises));
                if (submitter && submitter.dataset.origHtml) {
                    submitter.innerHTML = submitter.dataset.origHtml;
                    delete submitter.dataset.origHtml;
                    submitter.classList.remove('opacity-80', 'cursor-wait');
                }
                form.dataset.qsBypassSubmitCheck = 'true';
                if (typeof form.requestSubmit === 'function' && submitter) {
                    form.requestSubmit(submitter);
                } else {
                    form.submit();
                }
                return;
            }

            // Guard against exceeding Vercel's 4.5 MB serverless request payload ceiling
            let totalUploadBytes = 0;
            let largestSingleBytes = 0;
            form.querySelectorAll('input[type="file"]').forEach((fi) => {
                Array.from(fi.files || []).forEach((f) => {
                    totalUploadBytes += f.size || 0;
                    if ((f.size || 0) > largestSingleBytes) {
                        largestSingleBytes = f.size || 0;
                    }
                });
            });

            if (largestSingleBytes > 2.0 * 1024 * 1024 || totalUploadBytes > 4.1 * 1024 * 1024) {
                ev.preventDefault();
                showToast('Selected photos are too large (> 4 MB total or > 2 MB per file). Please use smaller JPG/PNG images.');
                return;
            }

            if (submitter && submitter.dataset.submitted !== 'true' && !submitter.hasAttribute('data-no-loading')) {
                submitter.dataset.submitted = 'true';
                submitter.classList.add('opacity-80', 'cursor-wait', 'qs-submit-busy');
                if (!submitter.querySelector('.qs-btn-spinner') && !submitter.classList.contains('qs-heart-btn')) {
                    const spinner = document.createElement('span');
                    spinner.className = 'qs-btn-spinner';
                    spinner.setAttribute('aria-hidden', 'true');
                    submitter.prepend(spinner);
                }
            }
        });
    });

    // 19. Interactive Oriental Mindoro Leaflet Maps (Explore / Detail / Owner Pin Picker)
    initMindoroMaps(prefersMotion);

    // 20. Live Chat Feed Polling & Progressive AJAX Compose
    initLiveChat(csrfToken, showToast);
});

let leafletLoaderPromise = null;
function loadLeafletLibrary() {
    if (window.L) return Promise.resolve(window.L);
    if (!leafletLoaderPromise) {
        leafletLoaderPromise = Promise.all([
            import('leaflet'),
            import('leaflet/dist/leaflet.css'),
        ]).then(([mod]) => {
            const lib = mod.default || mod;
            window.L = lib;
            return lib;
        });
    }
    return leafletLoaderPromise;
}

function createMapTileLayer(L) {
    const tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    });
    return tileLayer;
}

function createPinPopupNode(item) {
    const wrap = document.createElement('div');
    wrap.className = 'overflow-hidden text-charcoal-900';

    const media = document.createElement('div');
    media.className = 'relative h-28 bg-cream-200 overflow-hidden';
    const img = document.createElement('img');
    img.src = item.image || '/images/properties/studio-bgc.jpg';
    img.alt = item.title || 'Boarding House';
    img.className = 'w-full h-full object-cover';
    media.appendChild(img);

    const badgeRow = document.createElement('div');
    badgeRow.className = 'absolute top-2 left-2 flex items-center gap-1';
    const statusPill = document.createElement('span');
    statusPill.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide shadow-sm bg-white text-charcoal-900';
    statusPill.textContent = item.status === 'available' ? 'Available' : (item.status === 'partial' ? 'Partial' : 'Full');
    badgeRow.appendChild(statusPill);
    media.appendChild(badgeRow);
    wrap.appendChild(media);

    const body = document.createElement('div');
    body.className = 'p-3 space-y-2';

    const typeRow = document.createElement('div');
    typeRow.className = 'flex items-center justify-between gap-2 text-[11px] font-semibold text-gold-700';
    const typeSpan = document.createElement('span');
    typeSpan.textContent = item.type || 'Boarding House';
    typeRow.appendChild(typeSpan);
    if (item.rating && Number(item.rating) > 0) {
        const ratingSpan = document.createElement('span');
        ratingSpan.className = 'text-charcoal-900 font-bold';
        ratingSpan.textContent = `★ ${Number(item.rating).toFixed(1)}`;
        typeRow.appendChild(ratingSpan);
    }
    body.appendChild(typeRow);

    const titleEl = document.createElement('div');
    titleEl.className = 'font-bold text-sm leading-snug text-charcoal-900';
    titleEl.textContent = item.title || 'Boarding House';
    body.appendChild(titleEl);

    const locEl = document.createElement('div');
    locEl.className = 'text-xs text-taupe-600';
    locEl.textContent = item.location_label || item.city || 'Oriental Mindoro';
    body.appendChild(locEl);

    const footer = document.createElement('div');
    footer.className = 'pt-2 border-t border-beige-100 flex items-center justify-between gap-2';

    const priceEl = document.createElement('div');
    priceEl.className = 'font-mono font-extrabold text-sm text-charcoal-900';
    priceEl.textContent = `₱${Number(item.price || 0).toLocaleString()}/mo`;
    footer.appendChild(priceEl);

    const cta = document.createElement('a');
    cta.href = item.url || '#';
    cta.className = 'px-3 py-1.5 rounded-full bg-gold-500 hover:bg-gold-400 text-charcoal-900 text-[11px] font-bold transition';
    cta.textContent = 'View Stay';
    footer.appendChild(cta);

    body.appendChild(footer);
    wrap.appendChild(body);
    return wrap;
}

function statusDotColor(status) {
    if (status === 'available') return '#2E7D5B';
    if (status === 'partial') return '#C99642';
    return '#B84A44';
}

function initMindoroMaps(prefersMotion) {
    const mapHosts = Array.from(document.querySelectorAll('[data-mindoro-map]'));
    if (!mapHosts.length) return;

    const activateCanvas = (canvas) => {
        if (canvas.dataset.mapBooting) return;
        canvas.dataset.mapBooting = 'true';
        loadLeafletLibrary()
            .then((L) => mountSingleMindoroMap(canvas, L, prefersMotion))
            .catch(() => {
                delete canvas.dataset.mapBooting;
            });
    };

    if (!('IntersectionObserver' in window)) {
        mapHosts.forEach(activateCanvas);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    activateCanvas(entry.target);
                }
            });
        },
        { rootMargin: '900px 0px' }
    );

    mapHosts.forEach((canvas) => {
        const mode = canvas.getAttribute('data-mindoro-map') || 'explore';
        const rect = canvas.getBoundingClientRect();
        if (mode === 'picker' || rect.top < window.innerHeight + 900) {
            activateCanvas(canvas);
        } else {
            observer.observe(canvas);
        }
    });

    // Warm map bundle shortly after idle so mobile #mindoro-map jumps show pins right away
    window.setTimeout(() => {
        mapHosts.forEach(activateCanvas);
    }, 350);
}

function mountSingleMindoroMap(canvas, L, prefersMotion) {
    const mode = canvas.getAttribute('data-mindoro-map') || 'explore';
    const wrap = canvas.closest('[data-mindoro-map-wrap]') || canvas.parentElement;

    if (mode === 'explore') {
            const payloadId = canvas.getAttribute('data-map-source');
            const payloadEl = payloadId ? document.getElementById(payloadId) : null;
            let items = [];
            try {
                items = payloadEl ? JSON.parse(payloadEl.textContent || '[]') : [];
            } catch {
                items = [];
            }

            const defaultCenter = [13.0650, 121.3000];
            const map = L.map(canvas, {
                center: defaultCenter,
                zoom: 9,
                minZoom: 8,
                maxZoom: 18,
                scrollWheelZoom: false,
            });
            createMapTileLayer(L).addTo(map);
            window.setTimeout(() => map.invalidateSize(), 200);
            if ('ResizeObserver' in window) {
                const ro = new ResizeObserver(() => map.invalidateSize());
                ro.observe(canvas);
            }

            const markers = [];
            const boundsList = [];
            const pinElements = [];

            const selectEl = wrap?.querySelector('[data-map-selected]');
            const selectImg = wrap?.querySelector('[data-map-selected-img]');
            const selectTitle = wrap?.querySelector('[data-map-selected-title]');
            const selectLoc = wrap?.querySelector('[data-map-selected-loc]');
            const selectPrice = wrap?.querySelector('[data-map-selected-price]');
            const selectType = wrap?.querySelector('[data-map-selected-type]');
            const selectLink = wrap?.querySelector('[data-map-selected-link]');

            const updateSelectedBanner = (item) => {
                if (!selectEl || !item) return;
                selectEl.classList.remove('hidden');
                if (selectImg) {
                    selectImg.src = item.image || '/images/properties/studio-bgc.jpg';
                    selectImg.alt = item.title || 'Boarding House';
                }
                if (selectTitle) selectTitle.textContent = item.title || 'Boarding House';
                if (selectLoc) selectLoc.textContent = item.location_label || item.city || 'Mindoro';
                if (selectPrice) selectPrice.textContent = `₱${Number(item.price || 0).toLocaleString()}/mo`;
                if (selectType) selectType.textContent = item.type || 'Boarding House';
                if (selectLink) selectLink.href = item.url || '#';
            };

            items.forEach((item, idx) => {
                const lat = Number(item.lat);
                const lng = Number(item.lng);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

                const iconEl = document.createElement('div');
                iconEl.className = 'qs-map-pin';
                if (prefersMotion) {
                    iconEl.style.setProperty('--pin-delay', `${Math.min(idx, 12) * 28}ms`);
                }
                const dot = document.createElement('span');
                dot.className = 'qs-map-pin-dot';
                dot.style.backgroundColor = statusDotColor(item.status);
                const label = document.createElement('span');
                label.textContent = `₱${Number(item.price || 0).toLocaleString()}`;
                iconEl.appendChild(dot);
                iconEl.appendChild(label);

                const icon = L.divIcon({
                    className: 'qs-map-pin-wrap',
                    html: iconEl,
                    iconSize: [0, 0],
                    iconAnchor: [0, 0],
                });

                const marker = L.marker([lat, lng], { icon, title: item.title || 'Boarding House' }).addTo(map);
                marker.bindPopup(() => createPinPopupNode(item), { maxWidth: 260, offset: [0, -14] });
                marker.on('click', () => {
                    pinElements.forEach((p) => p.classList.remove('is-active'));
                    const domPin = marker.getElement()?.querySelector('.qs-map-pin');
                    if (domPin) domPin.classList.add('is-active');
                    updateSelectedBanner(item);
                });

                markers.push({ marker, item });
                boundsList.push([lat, lng]);
            });

            if (items[0]) {
                updateSelectedBanner(items[0]);
            }

            const fitAllMarkers = () => {
                if (boundsList.length > 0) {
                    const bounds = L.latLngBounds(boundsList);
                    map.fitBounds(bounds.pad(0.18), { maxZoom: 13, animate: prefersMotion });
                } else {
                    map.setView(defaultCenter, 9, { animate: prefersMotion });
                }
            };
            fitAllMarkers();

            // Observe marker elements once mounted for active pin highlight tracking
            map.eachLayer((layer) => {
                const el = typeof layer.getElement === 'function' ? layer.getElement() : null;
                const pin = el?.querySelector('.qs-map-pin');
                if (pin) pinElements.push(pin);
            });

            const cityButtons = wrap ? Array.from(wrap.querySelectorAll('[data-map-focus-city]')) : [];
            cityButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetCity = btn.getAttribute('data-map-focus-city') || 'all';
                    cityButtons.forEach((b) => {
                        const active = b === btn;
                        b.setAttribute('aria-pressed', active ? 'true' : 'false');
                        b.classList.toggle('bg-charcoal-900', active);
                        b.classList.toggle('text-ivory-100', active);
                        b.classList.toggle('border-charcoal-900', active);
                        b.classList.toggle('bg-white', !active);
                        b.classList.toggle('text-charcoal-800', !active);
                    });

                    if (targetCity === 'all') {
                        map.closePopup();
                        fitAllMarkers();
                        return;
                    }

                    const matched = markers.filter((m) => (m.item.city || '').toLowerCase() === targetCity.toLowerCase());
                    if (matched.length > 0) {
                        const subBounds = L.latLngBounds(matched.map((m) => m.marker.getLatLng()));
                        map.fitBounds(subBounds.pad(0.35), { maxZoom: 14, animate: prefersMotion });
                        matched[0].marker.openPopup();
                        updateSelectedBanner(matched[0].item);
                    } else {
                        const lat = Number(btn.getAttribute('data-city-lat'));
                        const lng = Number(btn.getAttribute('data-city-lng'));
                        if (Number.isFinite(lat) && Number.isFinite(lng)) {
                            map.setView([lat, lng], 13, { animate: prefersMotion });
                        }
                    }
                });
            });

            wrap?.querySelector('[data-map-reset]')?.addEventListener('click', () => {
                cityButtons.forEach((b) => {
                    const isAll = b.getAttribute('data-map-focus-city') === 'all';
                    b.setAttribute('aria-pressed', isAll ? 'true' : 'false');
                    b.classList.toggle('bg-charcoal-900', isAll);
                    b.classList.toggle('text-ivory-100', isAll);
                    b.classList.toggle('border-charcoal-900', isAll);
                    b.classList.toggle('bg-white', !isAll);
                    b.classList.toggle('text-charcoal-800', !isAll);
                });
                map.closePopup();
                fitAllMarkers();
            });

            wrap?.querySelector('[data-map-geolocate]')?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    window.qsToast?.('GPS geolocation is not supported on this browser.');
                    return;
                }
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const uLat = pos.coords.latitude;
                        const uLng = pos.coords.longitude;
                        if (markers.length === 0) {
                            map.setView([uLat, uLng], 13, { animate: prefersMotion });
                            return;
                        }
                        let closest = markers[0];
                        let bestDist = Infinity;
                        markers.forEach((entry) => {
                            const mPos = entry.marker.getLatLng();
                            const dist = map.distance([uLat, uLng], [mPos.lat, mPos.lng]);
                            if (dist < bestDist) {
                                bestDist = dist;
                                closest = entry;
                            }
                        });
                        const cPos = closest.marker.getLatLng();
                        map.setView([cPos.lat, cPos.lng], 14, { animate: prefersMotion });
                        closest.marker.openPopup();
                        updateSelectedBanner(closest.item);
                        const km = (bestDist / 1000).toFixed(1);
                        window.qsToast?.(`Nearest boarding house: ${closest.item.title} (${km} km away)`);
                    },
                    () => {
                        window.qsToast?.('Allow location access to locate boarding houses near you.');
                    },
                    { enableHighAccuracy: true, timeout: 7000 }
                );
            });

            if ('ResizeObserver' in window) {
                new ResizeObserver(() => map.invalidateSize()).observe(canvas);
            }
            return;
        }

        if (mode === 'detail') {
            const lat = Number(canvas.getAttribute('data-lat') || 13.4149);
            const lng = Number(canvas.getAttribute('data-lng') || 121.1788);
            const title = canvas.getAttribute('data-title') || 'Boarding House';
            const city = canvas.getAttribute('data-city') || 'Oriental Mindoro';
            const address = canvas.getAttribute('data-address') || city;
            const isGuest = canvas.getAttribute('data-guest') === 'true';

            const map = L.map(canvas, {
                center: [lat, lng],
                zoom: isGuest ? 13 : 15,
                minZoom: 9,
                maxZoom: 18,
                scrollWheelZoom: false,
            });
            createMapTileLayer(L).addTo(map);

            if (isGuest) {
                L.circle([lat, lng], {
                    radius: 650,
                    color: '#C99642',
                    weight: 2,
                    dashArray: '6 5',
                    fillColor: '#E6B45E',
                    fillOpacity: 0.22,
                }).addTo(map);

                const areaPinEl = document.createElement('div');
                areaPinEl.className = 'qs-map-pin is-active';
                const dot = document.createElement('span');
                dot.className = 'qs-map-pin-dot';
                dot.style.backgroundColor = '#E6B45E';
                const txt = document.createElement('span');
                txt.textContent = `${city} Area`;
                areaPinEl.appendChild(dot);
                areaPinEl.appendChild(txt);

                L.marker([lat, lng], {
                    icon: L.divIcon({ className: 'qs-map-pin-wrap', html: areaPinEl, iconSize: [0, 0], iconAnchor: [0, 0] }),
                }).addTo(map);
            } else {
                const pinEl = document.createElement('div');
                pinEl.className = 'qs-map-pin is-active';
                const dot = document.createElement('span');
                dot.className = 'qs-map-pin-dot';
                dot.style.backgroundColor = '#2E7D5B';
                const txt = document.createElement('span');
                txt.textContent = city;
                pinEl.appendChild(dot);
                pinEl.appendChild(txt);

                const marker = L.marker([lat, lng], {
                    icon: L.divIcon({ className: 'qs-map-pin-wrap', html: pinEl, iconSize: [0, 0], iconAnchor: [0, 0] }),
                }).addTo(map);

                const popupWrap = document.createElement('div');
                popupWrap.className = 'p-3 space-y-1 text-charcoal-900';
                const h = document.createElement('div');
                h.className = 'font-bold text-sm';
                h.textContent = title;
                const p = document.createElement('div');
                p.className = 'text-xs text-taupe-600';
                p.textContent = address;
                popupWrap.appendChild(h);
                popupWrap.appendChild(p);
                marker.bindPopup(popupWrap, { offset: [0, -14] });
            }

            if ('ResizeObserver' in window) {
                new ResizeObserver(() => map.invalidateSize()).observe(canvas);
            }
            return;
        }

        if (mode === 'picker') {
            const latInput = document.getElementById(canvas.getAttribute('data-lat-input') || 'latitude');
            const lngInput = document.getElementById(canvas.getAttribute('data-lng-input') || 'longitude');
            const readout = wrap?.querySelector('[data-coords-readout]');
            const citySelect = document.querySelector('[data-map-city-select]');
            const muniJsonEl = document.getElementById('orientalMindoroCoords');
            let municipalities = {};
            try {
                municipalities = muniJsonEl ? JSON.parse(muniJsonEl.textContent || '{}') : {};
            } catch {
                municipalities = {};
            }

            const startLat = Number(latInput?.value) || 13.4149;
            const startLng = Number(lngInput?.value) || 121.1788;

            const map = L.map(canvas, {
                center: [startLat, startLng],
                zoom: 12,
                minZoom: 8,
                maxZoom: 18,
            });
            createMapTileLayer(L).addTo(map);

            const pinEl = document.createElement('div');
            pinEl.className = 'qs-map-pin is-active';
            const dot = document.createElement('span');
            dot.className = 'qs-map-pin-dot';
            dot.style.backgroundColor = '#E6B45E';
            const txt = document.createElement('span');
            txt.textContent = 'Boarding Pin';
            pinEl.appendChild(dot);
            pinEl.appendChild(txt);

            const marker = L.marker([startLat, startLng], {
                draggable: true,
                icon: L.divIcon({ className: 'qs-map-pin-wrap', html: pinEl, iconSize: [0, 0], iconAnchor: [0, 0] }),
            }).addTo(map);

            const syncInputs = (lat, lng) => {
                const fLat = Number(lat).toFixed(6);
                const fLng = Number(lng).toFixed(6);
                if (latInput) latInput.value = fLat;
                if (lngInput) lngInput.value = fLng;
                if (readout) readout.textContent = `${fLat}, ${fLng}`;
            };
            syncInputs(startLat, startLng);

            marker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                syncInputs(pos.lat, pos.lng);
            });

            map.on('click', (e) => {
                marker.setLatLng(e.latlng);
                syncInputs(e.latlng.lat, e.latlng.lng);
            });

            citySelect?.addEventListener('change', () => {
                const chosen = municipalities[citySelect.value];
                if (chosen && Number.isFinite(Number(chosen.lat)) && Number.isFinite(Number(chosen.lng))) {
                    const nextLatLng = [Number(chosen.lat), Number(chosen.lng)];
                    marker.setLatLng(nextLatLng);
                    map.setView(nextLatLng, 13, { animate: prefersMotion });
                    syncInputs(chosen.lat, chosen.lng);
                }
            });

            wrap?.querySelector('[data-picker-geolocate]')?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    window.qsToast?.('GPS geolocation is not supported on this browser.');
                    return;
                }
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const latLng = [pos.coords.latitude, pos.coords.longitude];
                        marker.setLatLng(latLng);
                        map.setView(latLng, 16, { animate: prefersMotion });
                        syncInputs(pos.coords.latitude, pos.coords.longitude);
                        window.qsToast?.('Moved pin to your current GPS location.');
                    },
                    () => {
                        window.qsToast?.('Unable to access GPS. Allow browser location permission.');
                    },
                    { enableHighAccuracy: true, timeout: 7000 }
                );
            });

        if ('ResizeObserver' in window) {
            new ResizeObserver(() => map.invalidateSize()).observe(canvas);
        }
    }
}

function initLiveChat(csrfToken, showToast) {
    document.querySelectorAll('[data-live-chat]').forEach((chatHost) => {
        const stream = chatHost.querySelector('[data-chat-stream]');
        const form = chatHost.querySelector('[data-chat-form]');
        const feedUrl = chatHost.getAttribute('data-feed-url');
        const partnerName = chatHost.getAttribute('data-partner-name') || 'Partner';
        if (!stream || !form || !feedUrl) return;

        let lastId = Number(chatHost.getAttribute('data-last-message-id') || 0);

        const appendMessage = (msg) => {
            if (!msg || !msg.id || stream.querySelector(`[data-message-id="${msg.id}"]`)) {
                return;
            }
            stream.querySelector('[data-chat-empty]')?.remove();

            const row = document.createElement('div');
            row.className = msg.is_mine ? 'flex justify-end' : 'flex justify-start';
            row.setAttribute('data-message-id', String(msg.id));
            row.setAttribute('data-page-enter', '');

            const inner = document.createElement('div');
            inner.className = msg.is_mine ? 'max-w-[78%] space-y-1 text-right' : 'max-w-[78%] space-y-1';

            const bubble = document.createElement('div');
            bubble.className = msg.is_mine
                ? 'inline-block px-4 py-2.5 rounded-2xl rounded-br-sm bg-charcoal-900 text-ivory-100 text-sm shadow-sm text-left'
                : 'inline-block px-4 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-beige-200 text-charcoal-900 text-sm shadow-sm';
            bubble.textContent = msg.content || '';

            const meta = document.createElement('div');
            meta.className = 'text-[11px] text-taupe-500';
            meta.textContent = msg.is_mine ? (msg.time || 'Just now') : `${partnerName} • ${msg.time || 'Just now'}`;

            inner.appendChild(bubble);
            inner.appendChild(meta);
            row.appendChild(inner);
            stream.appendChild(row);

            lastId = Math.max(lastId, Number(msg.id));
            stream.scrollTop = stream.scrollHeight;
        };

        form.addEventListener('submit', async (event) => {
            const input = form.querySelector('input[name="content"], textarea[name="content"]');
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!input || !input.value.trim()) return;

            event.preventDefault();
            if (form.dataset.sending === 'true') return;
            form.dataset.sending = 'true';
            submitBtn?.classList.add('opacity-75');

            try {
                const body = new FormData(form);
                const res = await fetch(form.getAttribute('action') || window.location.href, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body,
                });
                if (!res.ok) throw new Error('Failed to send message');
                const data = await res.json();
                if (data.message) {
                    appendMessage(data.message);
                }
                input.value = '';
                input.focus();
            } catch {
                showToast?.('Could not send message. Retrying cleanly...');
                form.submit();
            } finally {
                delete form.dataset.sending;
                submitBtn?.classList.remove('opacity-75');
            }
        });

        setInterval(async () => {
            if (document.visibilityState !== 'visible') return;
            try {
                const sep = feedUrl.includes('?') ? '&' : '?';
                const res = await fetch(`${feedUrl}${sep}after_id=${encodeURIComponent(lastId)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!res.ok) return;
                const data = await res.json();
                if (Array.isArray(data.messages)) {
                    data.messages.forEach(appendMessage);
                }
            } catch {
                // Ignore transient offline intervals
            }
        }, 5000);
    });
}

import './micro-interactions';
