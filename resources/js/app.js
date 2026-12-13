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

    // Declarative modal triggers (supports delete/confirm/inquiry/lightbox/legal dialogs)
    document.querySelectorAll('[data-open-dialog]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-open-dialog');
            const dialog = document.getElementById(targetId);
            if (!dialog) return;

            dialog.removeAttribute('data-closing');

            const action = trigger.getAttribute('data-form-action');
            const title = trigger.getAttribute('data-dialog-title');
            const subtitle = trigger.getAttribute('data-dialog-subtitle');
            const imageSrc = trigger.getAttribute('data-dialog-image');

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
            if (imageSrc) {
                const imgEl = dialog.querySelector('[data-dialog-image-target]');
                if (imgEl) imgEl.setAttribute('src', imageSrc);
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

    // 4. Scroll-triggered stagger reveal ([data-reveal])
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

    // 5. Animated stat count-up ([data-count-to])
    const countEls = Array.from(document.querySelectorAll('[data-count-to]'));
    if (countEls.length > 0 && prefersMotion) {
        const animateCounter = (el) => {
            if (el.dataset.counted === 'true') return;
            el.dataset.counted = 'true';
            const target = parseFloat(el.getAttribute('data-count-to') || '0');
            const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const duration = 800;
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

    // 6. Mobile App Bottom Dock active section tracking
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
                rootMargin: '-25% 0px -55% 0px',
                threshold: 0.01,
            });
            sectionMap.forEach((_, section) => dockObserver.observe(section));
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

    // 12. Saved / Favorite Stays Interactive Toggle (Members)
    const FAV_KEY = 'qs_saved_stays_v1';
    const readFavs = () => {
        try {
            const parsed = JSON.parse(localStorage.getItem(FAV_KEY) || '[]');
            return Array.isArray(parsed) ? parsed.map(String) : [];
        } catch {
            return [];
        }
    };
    const writeFavs = (ids) => {
        try {
            localStorage.setItem(FAV_KEY, JSON.stringify(ids));
        } catch {
            // Ignore private browsing quota errors
        }
    };

    const syncFavoriteButtons = () => {
        const favs = new Set(readFavs());
        document.querySelectorAll('[data-favorite-btn]').forEach((btn) => {
            const id = String(btn.getAttribute('data-favorite-btn') || '');
            const active = favs.has(id);
            btn.setAttribute('data-favorited', active ? 'true' : 'false');
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        document.querySelectorAll('[data-saved-count]').forEach((badge) => {
            badge.textContent = String(favs.size);
        });
    };
    syncFavoriteButtons();

    document.querySelectorAll('[data-favorite-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = String(btn.getAttribute('data-favorite-btn') || '');
            const title = btn.getAttribute('data-stay-title') || 'stay';
            if (!id) return;
            const favs = readFavs();
            const idx = favs.indexOf(id);
            if (idx >= 0) {
                favs.splice(idx, 1);
                writeFavs(favs);
                syncFavoriteButtons();
                showToast('Removed from favorites');
            } else {
                favs.push(id);
                writeFavs(favs);
                syncFavoriteButtons();
                showToast(`Saved ${title} to favorites`);
            }
        });
    });

    // Renter Dashboard Saved Filter Chip ([data-saved-filter]) + URL ?saved=1 auto-activation
    const savedFilterBtn = document.querySelector('[data-saved-filter]');
    const applySavedFilter = (activate, silent = false) => {
        if (!savedFilterBtn) return;
        savedFilterBtn.setAttribute('aria-pressed', activate ? 'true' : 'false');
        savedFilterBtn.classList.toggle('bg-charcoal-900', activate);
        savedFilterBtn.classList.toggle('text-ivory-100', activate);
        savedFilterBtn.classList.toggle('border-charcoal-900', activate);
        savedFilterBtn.classList.toggle('bg-white', !activate);
        savedFilterBtn.classList.toggle('text-charcoal-900', !activate);

        const favs = new Set(readFavs());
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

    if (savedFilterBtn) {
        savedFilterBtn.addEventListener('click', () => {
            const isOnlySaved = savedFilterBtn.getAttribute('aria-pressed') === 'true';
            applySavedFilter(!isOnlySaved, false);
        });
        const params = new URLSearchParams(window.location.search);
        if (params.get('saved') === '1') {
            applySavedFilter(true, true);
            document.getElementById('renterDirectorySection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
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

    // 14. Instant Client-Side Filter Tabs ([data-filter-group])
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
                const listContainer = document.querySelector(`[data-filter-list="${groupName}"]`);
                if (emptyBanner) emptyBanner.classList.toggle('hidden', shown > 0);
                if (listContainer) listContainer.classList.toggle('hidden', shown === 0);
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

    // 16. Live Image & Avatar File Preview ([data-image-preview-input])
    document.querySelectorAll('[data-image-preview-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            const targetIds = (input.getAttribute('data-image-preview-input') || '').split(',').map((s) => s.trim()).filter(Boolean);
            const url = URL.createObjectURL(file);
            targetIds.forEach((id) => {
                const img = document.getElementById(id);
                if (img) {
                    img.src = url;
                    img.classList.remove('hidden');
                }
            });
            showToast(`Preview loaded: ${file.name}`);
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

    // 18. Form Submit Loading Feedback (non-destructive, prevents double-click)
    document.querySelectorAll('form[method="POST"], form[method="post"]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]:not([data-no-loading])');
            if (!btn || btn.dataset.submitted === 'true') return;
            btn.dataset.submitted = 'true';
            btn.classList.add('opacity-80', 'cursor-wait');
        });
    });
});
