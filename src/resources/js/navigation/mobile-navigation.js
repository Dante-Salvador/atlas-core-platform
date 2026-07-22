const mobileNavigation = document.querySelector('[data-mobile-navigation]');
const navigationShell = document.querySelector('[data-navigation-view]');

if (navigationShell) {
    const viewButtons = [...navigationShell.querySelectorAll('[data-navigation-view-button]')];
    const navigationTrees = [...navigationShell.querySelectorAll('[data-navigation-tree]')];

    const setNavigationView = (view) => {
        navigationShell.dataset.navigationView = view;
        navigationTrees.forEach((tree) => { tree.hidden = tree.dataset.navigationTree !== view; });
        viewButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.navigationViewButton === view));
        });
    };

    viewButtons.forEach((button) => {
        button.addEventListener('click', () => setNavigationView(button.dataset.navigationViewButton));
    });

    setNavigationView('admin');
}

if (mobileNavigation) {
    const drawer = mobileNavigation.querySelector('.mobile-navigation__drawer');
    const openButtons = document.querySelectorAll('[data-mobile-nav-open]');
    const closeButtons = mobileNavigation.querySelectorAll('[data-mobile-nav-close]');
    let activeOpener = null;

    const focusableSelector = [
        'a[href]',
        'button:not([disabled])',
        'summary',
        '[tabindex]:not([tabindex="-1"])',
    ].join(',');

    const open = (opener) => {
        activeOpener = opener;
        mobileNavigation.classList.add('is-open');
        document.body.classList.add('has-mobile-navigation-open');
        drawer.setAttribute('aria-hidden', 'false');
        openButtons.forEach((button) => button.setAttribute('aria-expanded', 'true'));
        window.requestAnimationFrame(() => mobileNavigation.querySelector('.mobile-navigation__close')?.focus());
    };

    const close = ({ restoreFocus = true } = {}) => {
        if (!mobileNavigation.classList.contains('is-open')) return;

        mobileNavigation.classList.remove('is-open');
        document.body.classList.remove('has-mobile-navigation-open');
        drawer.setAttribute('aria-hidden', 'true');
        openButtons.forEach((button) => button.setAttribute('aria-expanded', 'false'));

        if (restoreFocus) activeOpener?.focus();
    };

    openButtons.forEach((button) => button.addEventListener('click', () => open(button)));
    closeButtons.forEach((button) => button.addEventListener('click', () => close()));

    mobileNavigation.addEventListener('click', (event) => {
        if (event.target.closest('[data-mobile-nav-close]')) close();
        if (event.target.closest('a[href]')) close({ restoreFocus: false });
    });

    document.addEventListener('keydown', (event) => {
        if (!mobileNavigation.classList.contains('is-open')) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            close();
            return;
        }

        if (event.key !== 'Tab') return;

        const focusable = [...drawer.querySelectorAll(focusableSelector)].filter((element) => element.offsetParent !== null);
        const first = focusable[0];
        const last = focusable.at(-1);

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last?.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first?.focus();
        }
    });

    window.matchMedia('(min-width: 768px)').addEventListener('change', (event) => {
        if (event.matches) close({ restoreFocus: false });
    });
}
