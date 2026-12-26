/**
 * QuickStay Fine-Detail Micro-Interactions & Interactive Workspace Runtime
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
                setTimeout(() => btn.removeAttribute('data-just-favorited'), 560);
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

function initFilterSearchAndTabs() {
    const searchInputs = Array.from(document.querySelectorAll('[data-filter-search]'));
    const tabGroups = Array.from(document.querySelectorAll('[data-filter-group]'));
    if (!searchInputs.length && !tabGroups.length) return;

    const groups = new Set([
        ...searchInputs.map((el) => el.getAttribute('data-filter-search')).filter(Boolean),
        ...tabGroups.map((el) => el.getAttribute('data-filter-group')).filter(Boolean),
    ]);

    const applyFilterFor = (groupName) => {
        const items = Array.from(document.querySelectorAll(`[data-filter-item="${groupName}"]`));
        if (!items.length) return;

        const groupEl = document.querySelector(`[data-filter-group="${groupName}"]`);
        const activeBtn = groupEl?.querySelector('[data-filter-value][aria-pressed="true"]');
        const activeTag = (activeBtn?.getAttribute('data-filter-value') || 'all').toLowerCase();

        const searchEl = document.querySelector(`[data-filter-search="${groupName}"]`);
        const query = (searchEl?.value || '').trim().toLowerCase();

        let visibleCount = 0;
        items.forEach((item) => {
            const tags = (item.getAttribute('data-filter-tags') || '').toLowerCase().split(/\s+/).filter(Boolean);
            const text = (item.textContent || '').toLowerCase();
            const matchesTag = activeTag === 'all' || tags.includes(activeTag);
            const matchesText = !query || text.includes(query);
            const show = matchesTag && matchesText;
            item.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        document.querySelectorAll(`[data-filter-count="${groupName}"]`).forEach((c) => {
            c.textContent = String(visibleCount);
        });
        const emptyEl = document.querySelector(`[data-filter-empty="${groupName}"]`);
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    };

    searchInputs.forEach((input) => {
        const groupName = input.getAttribute('data-filter-search');
        if (!groupName) return;
        input.addEventListener('input', () => applyFilterFor(groupName));
        input.addEventListener('search', () => applyFilterFor(groupName));
    });

    tabGroups.forEach((groupEl) => {
        const groupName = groupEl.getAttribute('data-filter-group');
        if (!groupName) return;
        groupEl.addEventListener('click', (ev) => {
            const btn = ev.target.closest?.('[data-filter-value]');
            if (!btn) return;
            groupEl.querySelectorAll('[data-filter-value]').forEach((b) => {
                const isSelf = b === btn;
                b.setAttribute('aria-pressed', isSelf ? 'true' : 'false');
                b.classList.toggle('bg-charcoal-900', isSelf);
                b.classList.toggle('text-ivory-100', isSelf);
                b.classList.toggle('border-charcoal-900', isSelf);
                b.classList.toggle('bg-white', !isSelf);
                b.classList.toggle('text-charcoal-900', !isSelf);
                b.classList.toggle('border-beige-200', !isSelf);
            });
            requestAnimationFrame(() => applyFilterFor(groupName));
        });
    });

    groups.forEach((g) => {
        if (document.querySelector(`[data-filter-search="${g}"]`)) {
            applyFilterFor(g);
        }
    });
}

function initDialogChainHandoff() {
    document.addEventListener(
        'click',
        (event) => {
            const trigger = event.target.closest?.('[data-open-dialog]');
            if (!trigger) return;
            const targetId = trigger.getAttribute('data-open-dialog');
            const currentDialog = trigger.closest('dialog[open]');
            if (currentDialog && currentDialog.id !== targetId) {
                currentDialog.close();
            }
        },
        true
    );
}

function initQuickCommandPalette() {
    const dialog = document.getElementById('quickCommandModal');
    if (!dialog) return;

    const input = dialog.querySelector('[data-command-input]');
    const items = Array.from(dialog.querySelectorAll('[data-command-item]'));
    const emptyEl = dialog.querySelector('[data-command-empty]');
    let selectedIndex = 0;

    const getVisibleItems = () => items.filter((item) => !item.classList.contains('hidden'));

    const highlight = (idx) => {
        const vis = getVisibleItems();
        items.forEach((el) => el.classList.remove('bg-cream-100', 'ring-1', 'ring-gold-400'));
        if (!vis.length) return;
        selectedIndex = ((idx % vis.length) + vis.length) % vis.length;
        const active = vis[selectedIndex];
        active.classList.add('bg-cream-100', 'ring-1', 'ring-gold-400');
        active.scrollIntoView({ block: 'nearest' });
    };

    const filterCommands = () => {
        const q = (input?.value || '').trim().toLowerCase();
        let shown = 0;
        items.forEach((item) => {
            const hay = `${item.textContent || ''} ${item.getAttribute('data-keywords') || ''}`.toLowerCase();
            const match = !q || hay.includes(q);
            item.classList.toggle('hidden', !match);
            if (match) shown++;
        });
        emptyEl?.classList.toggle('hidden', shown > 0);
        highlight(0);
    };

    input?.addEventListener('input', filterCommands);
    input?.addEventListener('keydown', (ev) => {
        const vis = getVisibleItems();
        if (ev.key === 'ArrowDown') {
            ev.preventDefault();
            highlight(selectedIndex + 1);
        } else if (ev.key === 'ArrowUp') {
            ev.preventDefault();
            highlight(selectedIndex - 1);
        } else if (ev.key === 'Enter' && vis[selectedIndex]) {
            ev.preventDefault();
            vis[selectedIndex].click();
        }
    });

    document.addEventListener('keydown', (ev) => {
        if ((ev.ctrlKey || ev.metaKey) && ev.key.toLowerCase() === 'k') {
            ev.preventDefault();
            if (dialog.open) {
                dialog.close();
            } else {
                document.querySelectorAll('dialog[open]').forEach((d) => d.close());
                if (input) input.value = '';
                filterCommands();
                dialog.showModal();
                setTimeout(() => input?.focus(), 40);
            }
        }
    });

    dialog.addEventListener('click', (ev) => {
        const link = ev.target.closest?.('a[data-command-item]');
        if (link) dialog.close();
    });
}

function initCompareStays() {
    const buttons = Array.from(document.querySelectorAll('[data-compare-toggle]'));
    const tray = document.getElementById('qsCompareTray');
    const body = document.getElementById('qsCompareBody');
    if (!buttons.length || !tray || !body) return;

    const selected = new Map();
    const countEl = tray.querySelector('[data-compare-count]');
    const namesEl = tray.querySelector('[data-compare-names]');
    const openBtn = tray.querySelector('[data-compare-open]');
    const clearBtn = tray.querySelector('[data-compare-clear]');

    const esc = (str) =>
        String(str ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));

    const syncUI = () => {
        const entries = Array.from(selected.values());
        buttons.forEach((btn) => {
            const id = btn.getAttribute('data-compare-toggle');
            const isSel = selected.has(id);
            btn.setAttribute('aria-pressed', isSel ? 'true' : 'false');
            btn.classList.toggle('bg-charcoal-900', isSel);
            btn.classList.toggle('text-gold-400', isSel);
            btn.classList.toggle('border-charcoal-900', isSel);
            btn.classList.toggle('bg-white', !isSel);
            btn.classList.toggle('text-charcoal-800', !isSel);
            btn.classList.toggle('border-beige-200', !isSel);
            const lbl = btn.querySelector('[data-compare-label]');
            if (lbl) lbl.textContent = isSel ? 'Added to Compare' : 'Compare Stay';
        });

        tray.hidden = entries.length === 0;
        if (countEl) countEl.textContent = String(entries.length);
        if (namesEl) {
            namesEl.textContent =
                entries.length === 1
                    ? `${entries[0].title} — Pick 1 or 2 more to compare`
                    : entries.map((e) => e.title).join(' vs ');
        }
        if (openBtn) openBtn.disabled = entries.length < 2;

        body.innerHTML = entries
            .map((item) => {
                const moveInEst = Math.round((item.price || 0) * (item.advance || 1) + (item.deposit || item.price || 0));
                return `
                    <article class="rounded-2xl border border-beige-200 bg-ivory-100 overflow-hidden flex flex-col justify-between">
                        <div>
                            <img src="${esc(item.image)}" alt="${esc(item.title)}" class="w-full h-32 object-cover">
                            <div class="p-4 space-y-2.5 text-xs">
                                <div>
                                    <div class="font-bold text-sm text-charcoal-900 leading-snug">${esc(item.title)}</div>
                                    <div class="text-taupe-500 mt-0.5">${esc(item.city)}</div>
                                </div>
                                <dl class="space-y-1.5 pt-2 border-t border-beige-200">
                                    <div class="flex justify-between"><dt class="text-taupe-500">Monthly Rent</dt><dd class="font-mono font-extrabold text-charcoal-900">₱${Number(item.price || 0).toLocaleString()}</dd></div>
                                    <div class="flex justify-between"><dt class="text-taupe-500">Est. Move-In</dt><dd class="font-mono font-bold text-gold-700">₱${moveInEst.toLocaleString()}</dd></div>
                                    <div class="flex justify-between"><dt class="text-taupe-500">Room Type</dt><dd class="font-semibold text-charcoal-900">${esc(item.type)}</dd></div>
                                    <div class="flex justify-between"><dt class="text-taupe-500">Availability</dt><dd class="font-semibold text-charcoal-900">${esc(item.status)}</dd></div>
                                    <div class="flex justify-between"><dt class="text-taupe-500">Rating</dt><dd class="font-semibold text-charcoal-900">${esc(item.rating)}</dd></div>
                                    <div class="flex justify-between"><dt class="text-taupe-500">Curfew</dt><dd class="font-semibold text-charcoal-900">${esc(item.curfew)}</dd></div>
                                    <div class="flex justify-between"><dt class="text-taupe-500">Owner Check</dt><dd class="font-semibold ${item.verified ? 'text-success-700' : 'text-taupe-600'}">${item.verified ? 'ID-Verified' : 'Standard'}</dd></div>
                                </dl>
                            </div>
                        </div>
                        <div class="p-3 pt-0">
                            <a href="${esc(item.url)}" class="qs-btn-gold w-full py-2 rounded-xl text-xs font-bold inline-flex items-center justify-center">Open Boarding House</a>
                        </div>
                    </article>
                `;
            })
            .join('');
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-compare-toggle');
            if (!id) return;
            if (selected.has(id)) {
                selected.delete(id);
            } else {
                if (selected.size >= 3) {
                    if (typeof window.qsToast === 'function') {
                        window.qsToast('You can compare up to 3 boarding houses at a time.');
                    }
                    return;
                }
                try {
                    const data = JSON.parse(btn.getAttribute('data-compare-json') || '{}');
                    selected.set(id, data);
                } catch {}
            }
            syncUI();
        });
    });

    clearBtn?.addEventListener('click', () => {
        selected.clear();
        syncUI();
    });
}

function initSortableTables() {
    const tables = document.querySelectorAll('table[data-sortable-table]');
    tables.forEach((table) => {
        const headers = Array.from(table.querySelectorAll('thead th'));
        const tbody = table.querySelector('tbody');
        if (!headers.length || !tbody) return;

        headers.forEach((th, colIdx) => {
            const label = (th.textContent || '').trim();
            if (!label || /^(actions?|manage|receipt)$/i.test(label)) return;
            th.style.cursor = 'pointer';
            th.title = `Sort by ${label}`;
            th.setAttribute('aria-sort', 'none');

            const ind = document.createElement('span');
            ind.className = 'inline-block ml-1 text-[10px] text-taupe-400';
            ind.textContent = '↕';
            th.appendChild(ind);

            th.addEventListener('click', () => {
                const current = th.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
                headers.forEach((h) => {
                    if (h !== th && h.hasAttribute('aria-sort')) {
                        h.setAttribute('aria-sort', 'none');
                        const sp = h.querySelector('span:last-child');
                        if (sp) sp.textContent = '↕';
                    }
                });
                th.setAttribute('aria-sort', current);
                ind.textContent = current === 'ascending' ? '↑' : '↓';

                const rows = Array.from(tbody.querySelectorAll('tr')).filter((r) => !r.querySelector('td[colspan]'));
                rows.sort((a, b) => {
                    const cellA = (a.children[colIdx]?.textContent || '').trim();
                    const cellB = (b.children[colIdx]?.textContent || '').trim();
                    const numA = parseFloat(cellA.replace(/[₱,\s]/g, ''));
                    const numB = parseFloat(cellB.replace(/[₱,\s]/g, ''));
                    let cmp;
                    if (!Number.isNaN(numA) && !Number.isNaN(numB) && /^[-+]?[₱\d,.\s]+/.test(cellA) && /^[-+]?[₱\d,.\s]+/.test(cellB)) {
                        cmp = numA - numB;
                    } else {
                        cmp = cellA.localeCompare(cellB, undefined, { numeric: true, sensitivity: 'base' });
                    }
                    return current === 'ascending' ? cmp : -cmp;
                });
                rows.forEach((r) => tbody.appendChild(r));
            });
        });
    });
}

function initDismissibleAlerts() {
    const banners = document.querySelectorAll('main > div > [role="status"], main > [role="status"], main > [role="alert"], main > div > [role="alert"]');
    banners.forEach((banner) => {
        if (banner.classList.contains('visually-hidden') || banner.querySelector('[data-dismiss-alert]')) return;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.setAttribute('data-dismiss-alert', '');
        btn.setAttribute('aria-label', 'Dismiss notice');
        btn.className = 'ml-auto w-6 h-6 rounded-full hover:bg-black/5 inline-flex items-center justify-center shrink-0 text-current opacity-70 hover:opacity-100 transition';
        btn.innerHTML = '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
        btn.addEventListener('click', () => {
            banner.style.transition = 'opacity 180ms ease, transform 180ms ease';
            banner.style.opacity = '0';
            banner.style.transform = 'translateY(-4px)';
            setTimeout(() => (banner.parentElement?.children.length === 1 ? banner.parentElement.remove() : banner.remove()), 180);
        });
        banner.appendChild(btn);
    });
}

function initLiveChatBubbleMotion() {
    const streams = document.querySelectorAll('[data-chat-stream]');
    if (!streams.length || prefersReducedMotion()) return;

    streams.forEach((stream) => {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((m) => {
                m.addedNodes.forEach((node) => {
                    if (node.nodeType === 1) {
                        node.classList.add('qs-msg-in');
                    }
                });
            });
        });
        observer.observe(stream, { childList: true });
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

function initToggleTargets() {
    document.querySelectorAll('[data-toggle-target]').forEach((trigger) => {
        if (trigger.dataset.toggleInit === '1') return;
        trigger.dataset.toggleInit = '1';
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-toggle-target');
            const target = targetId ? document.getElementById(targetId) : null;
            if (!target) return;
            const willOpen = target.classList.contains('hidden');
            target.classList.toggle('hidden', !willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            const chevron = trigger.querySelector('[data-toggle-chevron]');
            if (chevron) chevron.classList.toggle('rotate-180', willOpen);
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
    initFilterSearchAndTabs();
    initDialogChainHandoff();
    initQuickCommandPalette();
    initCompareStays();
    initSortableTables();
    initDismissibleAlerts();
    initLiveChatBubbleMotion();
    initUploadThumbStagger();
    initToastIconPolish();
    initSubmitSpinnerRecovery();
    initToggleTargets();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMicroInteractions);
} else {
    initMicroInteractions();
}
