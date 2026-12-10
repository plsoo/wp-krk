document.addEventListener('DOMContentLoaded', () => {
    /** Shared controller for header mega menus and search. */
    const header = document.querySelector('.site-header');
    const backdrop = document.querySelector('[data-catalog-backdrop]');
    const search = header?.querySelector('#header-search');
    const searchToggle = header?.querySelector('.site-header__search-toggle');
    const searchClose = header?.querySelector('.site-header__search-close');
    const searchInput = search?.querySelector('input[name="s"]');

    if (header && backdrop) {
        const menus = ['catalog', 'customers'].map((name) => ({
            toggle: header.querySelector(`#${name}-menu-toggle`),
            panel: header.querySelector(`#${name}-menu`),
            fallback: header.querySelector(`.site-header__${name}-fallback`),
        })).filter(({ toggle, panel }) => toggle && panel);

        const focusable = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
        let active = null;
        const searchReady = search && searchToggle && searchClose && searchInput;

        const closeSearch = (restoreFocus = false) => {
            if (!searchReady || !header.classList.contains('is-search-open')) return;
            header.classList.remove('is-search-open');
            search.hidden = true;
            searchClose.hidden = true;
            searchToggle.setAttribute('aria-expanded', 'false');
            if (restoreFocus) searchToggle.focus();
        };

        const openSearch = () => {
            if (!searchReady) return;
            close();
            header.classList.add('is-search-open');
            search.hidden = false;
            searchClose.hidden = false;
            searchToggle.setAttribute('aria-expanded', 'true');
            searchInput.focus();
        };

        const updateHeight = () => {
            if (!active) return;
            const bottom = header.getBoundingClientRect().bottom;
            active.panel.style.setProperty(
                '--catalog-menu-available-height',
                `${Math.max(0, window.innerHeight - Math.max(0, bottom))}px`
            );
        };

        const close = (restoreFocus = false) => {
            if (!active) return;
            const { toggle, panel } = active;
            active = null;
            toggle.setAttribute('aria-expanded', 'false');
            panel.hidden = true;
            backdrop.hidden = true;
            if (restoreFocus) toggle.focus();
        };

        const open = (menu) => {
            if (active === menu) return;
            close();
            closeSearch();
            active = menu;
            menu.toggle.setAttribute('aria-expanded', 'true');
            menu.panel.hidden = false;
            backdrop.hidden = false;
            updateHeight();
        };

        menus.forEach((menu) => {
            const { toggle, panel, fallback } = menu;
            const firstLink = () => panel.querySelector(focusable);

            toggle.addEventListener('click', () => {
                if (active === menu) close();
                else open(menu);
            });

            toggle.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    open(menu);
                    firstLink()?.focus();
                } else if (event.key === 'Tab' && !event.shiftKey && active === menu && firstLink()) {
                    event.preventDefault();
                    firstLink().focus();
                }
            });

            panel.addEventListener('keydown', (event) => {
                if (event.key !== 'Tab' || active !== menu) return;
                const links = [...panel.querySelectorAll(focusable)];

                if (event.shiftKey && event.target === links[0]) {
                    event.preventDefault();
                    toggle.focus();
                } else if (!event.shiftKey && event.target === links[links.length - 1]) {
                    // Continue in the header after the originating toggle.
                    const controls = [...header.querySelector('.site-header__inner').querySelectorAll(`${focusable}, summary`)]
                        .filter((element) => !element.closest('[hidden]') && element.getClientRects().length);
                    const next = controls[controls.indexOf(toggle) + 1];
                    if (next) {
                        event.preventDefault();
                        close();
                        next.focus();
                    }
                }
            });

            if (fallback) fallback.hidden = true;
            toggle.hidden = false;
        });

        backdrop.addEventListener('click', () => close(true));
        document.addEventListener('click', (event) => {
            if (active && !active.panel.contains(event.target) && !active.toggle.contains(event.target)) {
                close();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            if (active) {
                event.preventDefault();
                close(true);
            } else if (searchReady && header.classList.contains('is-search-open')) {
                event.preventDefault();
                closeSearch(true);
            }
        });
        document.addEventListener('focusin', (event) => {
            if (active && !active.panel.contains(event.target) && !active.toggle.contains(event.target)) {
                close();
            }
        });
        if (searchReady) {
            search.hidden = true;
            searchToggle.hidden = false;
            searchToggle.addEventListener('click', openSearch);
            searchClose.addEventListener('click', () => closeSearch(true));
        }
        // Mobile navigation: native modal dialog, with the same desktop state controller.
        const mobile = header.querySelector('#mobile-menu');
        const mobileOpeners = [...header.querySelectorAll('[data-mobile-open]')];
        const mobileClose = mobile?.querySelector('[data-mobile-close]');
        const mobileInput = mobile?.querySelector('input[name="s"]');
        const mobileLeft = header.querySelector('.site-header__mobile-left');
        const mobileViewport = window.matchMedia('(max-width: 991px)');

        if (mobile && typeof mobile.showModal === 'function' && mobileClose && mobileInput) {
            let previousFocus = null;
            let previousScroll = 0;
            const sections = [...mobile.querySelectorAll('.mobile-menu__section')];

            const openMobile = (opener) => {
                if (!mobileViewport.matches || mobile.open) return;
                close();
                closeSearch();
                previousFocus = opener;
                previousScroll = window.scrollY;
                mobile.showModal();
                document.documentElement.classList.add('kroyyork-mobile-open');
                mobile.scrollTop = 0;
                if (opener.dataset.mobileOpen === 'search') mobileInput.focus();
                else mobileClose.focus();
            };

            mobileOpeners.forEach((opener) => {
                opener.hidden = false;
                opener.addEventListener('click', () => openMobile(opener));
            });
            if (mobileLeft) mobileLeft.hidden = false;
            header.classList.add('has-mobile-menu');

            mobileClose.addEventListener('click', () => mobile.close());
            mobile.addEventListener('close', () => {
                document.documentElement.classList.remove('kroyyork-mobile-open');
                sections.forEach((section) => { section.open = false; });
                window.scrollTo(0, previousScroll);
                if (mobileViewport.matches) previousFocus?.focus({ preventScroll: true });
                else searchToggle?.focus({ preventScroll: true });
                previousFocus = null;
            });

            // The name attribute groups native details; this also supports older browsers.
            sections.forEach((section) => section.addEventListener('toggle', () => {
                if (section.open) sections.forEach((other) => {
                    if (other !== section) other.open = false;
                });
            }));

            const promo = mobile.querySelector('[data-mobile-promo]');
            mobile.querySelector('[data-mobile-promo-close]')?.addEventListener('click', () => {
                if (promo) promo.hidden = true;
                mobileClose.focus({ preventScroll: true });
            });

            mobileViewport.addEventListener('change', () => {
                close();
                closeSearch();
                if (mobile.open) mobile.close();
            });
        }

        window.addEventListener('resize', updateHeight);
        window.addEventListener('scroll', updateHeight, { passive: true });
    }



});