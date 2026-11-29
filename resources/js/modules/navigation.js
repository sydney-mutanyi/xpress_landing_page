/**
 * Sticky header state.
 */
const header = document.querySelector('[data-site-header]');

if (header) {
    const syncHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 8);

    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
}

/**
 * Mobile navigation.
 */
const menuButton = document.querySelector('[data-menu-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

if (menuButton && mobileMenu) {
    const iconOpen = menuButton.querySelector('[data-menu-icon-open]');
    const iconClose = menuButton.querySelector('[data-menu-icon-close]');

    const setMenu = (open) => {
        mobileMenu.classList.toggle('hidden', !open);
        menuButton.setAttribute('aria-expanded', String(open));
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    menuButton.addEventListener('click', () => {
        setMenu(menuButton.getAttribute('aria-expanded') !== 'true');
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenu(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
            setMenu(false);
            menuButton.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            setMenu(false);
        }
    });
}

/**
 * Close the mobile menu when a same-page anchor is used from the header.
 */
document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.innerWidth < 1024) {
            document.body.classList.remove('overflow-hidden');
        }
    });
});
