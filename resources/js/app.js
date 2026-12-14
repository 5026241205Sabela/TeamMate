/**
 * Button press ripple: the ink expands from the exact pointer position.
 */
document.addEventListener('pointerdown', (event) => {
    const button = event.target.closest('.btn-primary, .btn-secondary, .btn-success');

    if (!button || button.getAttribute('aria-busy') === 'true') {
        return;
    }

    const rect = button.getBoundingClientRect();
    button.style.setProperty('--rx', `${event.clientX - rect.left}px`);
    button.style.setProperty('--ry', `${event.clientY - rect.top}px`);

    button.classList.remove('is-rippling');
    void button.offsetWidth;
    button.classList.add('is-rippling');
});

document.addEventListener('animationend', (event) => {
    if (event.animationName === 'ink') {
        event.target.classList.remove('is-rippling');
    }
});

/**
 * Submit feedback: show a spinner on the submit button and block double submits.
 */
document.addEventListener('submit', (event) => {
    const form = event.target;

    // A cancelled submit (e.g. a dismissed confirm()) must not leave the button busy.
    if (event.defaultPrevented || form.hasAttribute('data-feed-filter') || form.method === 'dialog') {
        return;
    }

    if (form.dataset.submitting === 'true') {
        event.preventDefault();

        return;
    }

    const button = form.querySelector('button[type="submit"]');

    if (!button) {
        return;
    }

    form.dataset.submitting = 'true';

    if (!form.hasAttribute('data-no-loading')) {
        button.setAttribute('aria-busy', 'true');
    }
});

window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-submitting]').forEach((form) => {
        delete form.dataset.submitting;
        form.querySelector('button[type="submit"]')?.removeAttribute('aria-busy');
    });
});

/**
 * Landing page one-page Login / Register tab switcher.
 */
const authTabsContainer = document.querySelector('[data-auth-tabs]');

if (authTabsContainer) {
    const tabs = authTabsContainer.querySelectorAll('[data-auth-tab]');
    const panels = authTabsContainer.querySelectorAll('[data-auth-panel]');

    const activateTab = (targetTab, shouldFocus = false) => {
        tabs.forEach((tab) => {
            const isSelected = tab.dataset.authTab === targetTab;
            tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
        });

        panels.forEach((panel) => {
            const isActive = panel.dataset.authPanel === targetTab;
            panel.hidden = !isActive;

            if (isActive && shouldFocus) {
                panel.querySelector('input:not([type="hidden"])')?.focus();
            }
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => activateTab(tab.dataset.authTab, true));
    });

    document.querySelectorAll('[data-auth-switch]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            activateTab(trigger.dataset.authSwitch, true);
            authTabsContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });
}

/**
 * Homepage open-team feed: shimmer skeleton on initial load and filter changes.
 */
const feed = document.querySelector('[data-feed-url]');

if (feed) {
    const skeleton = feed.querySelector('[data-feed-skeleton]');
    const target = feed.querySelector('[data-feed-target]');
    const countLabel = document.querySelector('[data-feed-count]');
    const filterForm = document.querySelector('[data-feed-filter]');


const updateCount = () => {
    if (!countLabel) {
        return;
    }

    const totalElement = target.querySelector('[data-feed-total]');

    const total = totalElement
        ? Number(totalElement.dataset.feedTotal)
        : target.querySelectorAll('[data-post-card]').length;

    countLabel.textContent = `${total} postingan aktif`;
    };

    const showError = () => {
        target.innerHTML = `
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="font-semibold text-navy-900">Postingan belum bisa dimuat</p>
                <p class="mt-1 text-sm text-slate-600">Periksa koneksi internet kamu, lalu coba lagi.</p>
                <button type="button" class="btn-secondary mt-5" data-feed-retry>Coba lagi</button>
            </div>`;
        target.querySelector('[data-feed-retry]')?.addEventListener('click', () => loadFeed());
    };

    let activeController = null;

    async function loadFeed(params = '', shouldScroll = false) {
        activeController?.abort();
        activeController = new AbortController();
        const controller = activeController;

        feed.setAttribute('aria-busy', 'true');
        skeleton.hidden = false;
        target.hidden = true;

        const baseUrl = feed.dataset.feedUrl;
        const url = params ? `${baseUrl}?${params}` : baseUrl;

        try {
            const response = await fetch(url, {
                signal: controller.signal,
                headers: { Accept: 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.redirected && new URL(response.url).pathname === '/login') {
                window.location.assign(response.url);

                return;
            }

            if (!response.ok) {
                throw new Error(`Feed request failed with ${response.status}`);
            }

            target.innerHTML = await response.text();
            updateCount();

            if (shouldScroll) {
                document.getElementById('active-posts-heading')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } catch (error) {
            if (error?.name === 'AbortError') {
                return;
            }

            showError();
        } finally {
            if (activeController === controller) {
                skeleton.hidden = true;
                target.hidden = false;
                feed.setAttribute('aria-busy', 'false');
            }
        }
    }


    // Pagination untuk daftar postingan
    target.addEventListener('click', (event) => {
        const button = event.target.closest('[data-feed-page]');

        if (!button || button.disabled) {
            return;
        }

        const page = Number(button.dataset.feedPage);

        if (!Number.isInteger(page) || page < 1) {
            return;
        }

        const params = filterForm
            ? new URLSearchParams(new FormData(filterForm))
            : new URLSearchParams();

        params.set('page', String(page));

        loadFeed(params.toString(), true);
    });

    if (filterForm) {
        const categorySelect = filterForm.querySelector('#filter-category');
        const categoryPills = filterForm.querySelectorAll('[data-category-pill]');

        const syncPills = (activeValue) => {
            categoryPills.forEach((pill) => {
                const isSelected = pill.dataset.categoryPill === String(activeValue ?? '');
                pill.setAttribute('aria-pressed', String(isSelected));
            });
        };

        filterForm.addEventListener('submit', (event) => {
            event.preventDefault();
            syncPills(categorySelect?.value ?? '');
            const params = new URLSearchParams(new FormData(filterForm)).toString();
            loadFeed(params);
        });

        categoryPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                if (categorySelect) {
                    categorySelect.value = pill.dataset.categoryPill;
                }
                syncPills(pill.dataset.categoryPill);
                const params = new URLSearchParams(new FormData(filterForm)).toString();
                loadFeed(params);
            });
        });

        filterForm.querySelector('[data-feed-reset]')?.addEventListener('click', () => {
            setTimeout(() => {
                syncPills('');
                loadFeed();
            }, 0);
        });
    }

    if (target.children.length > 0) {
        updateCount();
        skeleton.hidden = true;
        target.hidden = false;
        feed.setAttribute('aria-busy', 'false');
    } else {
        loadFeed();
    }
}

/**
 * Show / hide password.
 */
document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const input =
            toggle.closest('.relative')?.querySelector('input') ??
            document.getElementById(toggle.getAttribute('aria-controls'));

        if (!input) {
            return;
        }

        const show = input.type === 'password';
        const label = show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';

        input.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', label);
        toggle.setAttribute('title', label);
        toggle.querySelector('[data-eye-show]')?.classList.toggle('hidden', show);
        toggle.querySelector('[data-eye-hide]')?.classList.toggle('hidden', !show);
    });
});

/**
 * Guest navbar menu on small screens.
 */
const navToggle = document.querySelector('[data-nav-toggle]');

if (navToggle) {
    const menu = document.getElementById(navToggle.getAttribute('aria-controls'));
    const setOpen = (isOpen) => {
        navToggle.setAttribute('aria-expanded', String(isOpen));
        menu.classList.toggle('max-md:hidden', !isOpen);
    };

    navToggle.addEventListener('click', () => setOpen(navToggle.getAttribute('aria-expanded') !== 'true'));
    menu.addEventListener('click', (event) => event.target.closest('a') && setOpen(false));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
}
