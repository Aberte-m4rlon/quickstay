import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Dialog light-dismiss fallback for browsers without native closedby="any"
document.addEventListener('DOMContentLoaded', () => {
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
                    dialog.close();
                }
            });
        });
    }

    // Declarative modal triggers (safe progressive fallback when commandfor isn't supported)
    document.querySelectorAll('[data-open-dialog]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-open-dialog');
            const dialog = document.getElementById(targetId);
            if (!dialog) return;

            // Optional dynamic payload (e.g., property inquiry modal or delete confirmation modal)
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
            if (dialog) dialog.close('cancel');
        });
    });

    // Mobile drawer wiring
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

    // Password reveal toggle buttons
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

    // Accessible horizontal scroll-snap carousel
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
