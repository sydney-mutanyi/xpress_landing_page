/**
 * Keep the desktop navigation in sync with the section in view.
 */
const scrollSpyLinks = document.querySelectorAll('[data-nav-link]');
const scrollSections = Array.from(scrollSpyLinks)
    .map((link) => {
        const href = link.getAttribute('href') || '';
        const hashIndex = href.indexOf('#');

        if (hashIndex === -1) {
            return null;
        }

        const hash = href.slice(hashIndex);

        // Links on sub-pages are absolute (e.g. "/#platform"), so only the hash can
        // be resolved; anything that is not a valid selector is simply ignored.
        return hash.length > 1 ? document.querySelector(hash) : null;
    })
    .filter(Boolean);

if (scrollSections.length > 0 && 'IntersectionObserver' in window) {
    const visibleSections = new Set();
    const order = scrollSections.map((section) => section.id);

    const sectionAtViewportCentre = () => {
        const line = window.innerHeight * 0.475;
        let candidate = null;

        scrollSections.forEach((section) => {
            if (section.getBoundingClientRect().top <= line) {
                candidate = section.id;
            }
        });

        return candidate;
    };

    const syncLinks = () => {
        const current = order.filter((id) => visibleSections.has(id)).pop();

        // Fall back to the last section above the viewport centre so the highlight
        // survives sections that are intentionally not represented in the nav.
        const activeId = current !== undefined ? current : sectionAtViewportCentre();

        scrollSpyLinks.forEach((link) => {
            const active = activeId !== null && link.getAttribute('href') === `#${activeId}`;
            link.classList.toggle('is-active', active);

            if (active) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const spy = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    visibleSections.add(entry.target.id);
                } else {
                    visibleSections.delete(entry.target.id);
                }
            });

            syncLinks();
        },
        { rootMargin: '-45% 0px -50% 0px', threshold: 0 },
    );

    scrollSections.forEach((section) => spy.observe(section));

    // Sections outside the navigation never trigger the observer, so resync on
    // scroll (throttled) to keep the fallback accurate after in-page jumps.
    let ticking = false;

    window.addEventListener(
        'scroll',
        () => {
            if (ticking) {
                return;
            }

            ticking = true;
            requestAnimationFrame(() => {
                ticking = false;
                syncLinks();
            });
        },
        { passive: true },
    );

    syncLinks();
}
