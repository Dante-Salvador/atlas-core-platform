const operationalShell = document.querySelector('[data-operational-shell]');

if (operationalShell) {
    const profileSelect = operationalShell.querySelector('[data-operational-profile]');
    const profileNavigations = [...operationalShell.querySelectorAll('[data-operational-profile-nav]')];
    const posStage = operationalShell.querySelector('[data-operational-pos-stage]');
    const moduleStage = operationalShell.querySelector('[data-operational-module-stage]');
    const moduleStageTitle = operationalShell.querySelector('[data-operational-stage-title]');

    const showScreen = (label) => {
        const showPos = label === 'POS';
        if (posStage) posStage.hidden = !showPos;
        if (moduleStage) moduleStage.hidden = showPos;
        if (!showPos && moduleStageTitle) {
            moduleStageTitle.textContent = label;
            moduleStageTitle.focus({ preventScroll: true });
        }
    };

    const activateItem = (navigation, label) => {
        navigation.querySelectorAll('[data-operational-item]').forEach((button) => {
            const active = button.dataset.itemLabel === label;
            button.classList.toggle('is-active', active);
            if (active) button.setAttribute('aria-current', 'page');
            else button.removeAttribute('aria-current');
        });
        showScreen(label);
    };

    const arrangeOverflow = (navigation) => {
        if (navigation.hidden || window.innerWidth < 768) return;

        const primary = navigation.querySelector('[data-operational-primary]');
        const more = navigation.querySelector('[data-more-menu]');
        const list = navigation.querySelector('[data-more-menu-list]');
        if (!primary || !more || !list) return;
        const buttons = [...primary.querySelectorAll('[data-operational-item]')];

        buttons.forEach((button) => { button.hidden = false; });
        list.replaceChildren();
        more.hidden = true;

        const available = navigation.clientWidth;
        const gap = 5;
        const widths = buttons.map((button) => button.getBoundingClientRect().width);
        const total = widths.reduce((sum, width) => sum + width, 0) + gap * Math.max(0, buttons.length - 1);
        if (total <= available) return;

        const moreWidth = 78;
        let used = 0;
        buttons.forEach((button, index) => {
            const nextWidth = widths[index] + (used > 0 ? gap : 0);
            const fits = used === 0 || used + nextWidth + moreWidth <= available;
            if (fits) {
                used += nextWidth;
                return;
            }

            button.hidden = true;
            const overflowButton = button.cloneNode(true);
            overflowButton.hidden = false;
            overflowButton.className = 'more-menu__item';
            list.append(overflowButton);
        });

        more.hidden = list.childElementCount === 0;
    };

    const selectProfile = (profile) => {
        profileNavigations.forEach((navigation) => {
            const active = navigation.dataset.operationalProfileNav === profile;
            navigation.hidden = !active;
            if (!active) return;

            const firstItem = navigation.querySelector('[data-operational-item]');
            if (firstItem) activateItem(navigation, firstItem.dataset.itemLabel);
            window.requestAnimationFrame(() => arrangeOverflow(navigation));
        });
    };

    profileSelect?.addEventListener('change', () => selectProfile(profileSelect.value));

    operationalShell.addEventListener('click', (event) => {
        const item = event.target.closest('[data-operational-item]');
        const tab = event.target.closest('.touch-tabs button');
        const product = event.target.closest('[data-product-demo]');

        if (item) {
            const navigation = item.closest('[data-operational-profile-nav]');
            activateItem(navigation, item.dataset.itemLabel);
            item.closest('[data-more-menu]')?.removeAttribute('open');
        }

        if (tab) {
            tab.parentElement.querySelectorAll('button').forEach((button) => button.classList.remove('is-active'));
            tab.classList.add('is-active');
        }

        if (product) product.classList.toggle('is-selected');

    });

    document.addEventListener('click', (event) => {
        operationalShell.querySelectorAll('[data-more-menu][open]').forEach((menu) => {
            if (!menu.contains(event.target)) menu.removeAttribute('open');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        operationalShell.querySelectorAll('[data-more-menu][open]').forEach((menu) => menu.removeAttribute('open'));
    });

    const resizeObserver = new ResizeObserver(() => {
        const activeNavigation = profileNavigations.find((navigation) => !navigation.hidden);
        if (activeNavigation) arrangeOverflow(activeNavigation);
    });
    const navigationContainer = operationalShell.querySelector('.operational-header__navigation');
    if (navigationContainer) resizeObserver.observe(navigationContainer);

    selectProfile(profileSelect?.value || 'Cajero');
}
