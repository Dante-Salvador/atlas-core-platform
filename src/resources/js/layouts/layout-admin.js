const shell = document.querySelector('[data-admin-shell]');

if (shell) {
    const toggle = shell.querySelector('[data-sidebar-toggle]');
    const dashboard = shell.querySelector('[data-dashboard-content]');
    const moduleStage = shell.querySelector('[data-module-stage]');
    const moduleStageTitle = shell.querySelector('[data-module-stage-title]');
    const moduleStageContext = shell.querySelector('[data-module-stage-context]');
    const moduleStageFeatures = shell.querySelector('[data-module-stage-features]');

    const setSidebarState = (state) => {
        const expanded = state === 'expanded';
        shell.dataset.sidebarState = state;
        toggle?.setAttribute('aria-expanded', String(expanded));

        const label = toggle?.querySelector('.sr-only');
        if (label) label.textContent = expanded ? 'Contraer navegación' : 'Expandir navegación';
    };

    const showDashboard = () => {
        if (!dashboard || !moduleStage) return;
        dashboard.hidden = false;
        moduleStage.hidden = true;
        dashboard.querySelector('h2')?.focus({ preventScroll: true });
    };

    const showModule = (trigger) => {
        if (!dashboard || !moduleStage || !moduleStageTitle) return;

        const path = trigger.dataset.navigationPreview;
        if (!path) return;

        const parts = path.split(' · ');
        const title = parts.at(-1);
        const context = parts.length > 1 ? parts[0] : 'Vista demostrativa';
        const features = (trigger.dataset.moduleFeatures || '').split('|').filter(Boolean);

        dashboard.hidden = true;
        moduleStage.hidden = false;
        moduleStageTitle.textContent = title;
        moduleStageContext.textContent = context;

        if (moduleStageFeatures) {
            moduleStageFeatures.replaceChildren(...features.map((feature) => {
                const span = document.createElement('span');
                span.textContent = feature;
                return span;
            }));
            moduleStageFeatures.hidden = features.length === 0;
        }

        moduleStageTitle.focus({ preventScroll: true });
    };

    setSidebarState('collapsed');

    toggle?.addEventListener('click', () => {
        setSidebarState(shell.dataset.sidebarState === 'expanded' ? 'collapsed' : 'expanded');
    });

    shell.querySelectorAll('.admin-sidebar [data-navigation-item] > summary').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            if (shell.dataset.sidebarState !== 'collapsed') return;

            event.preventDefault();
            setSidebarState('expanded');
            trigger.parentElement.open = true;
        });
    });

    shell.addEventListener('click', (event) => {
        const preview = event.target.closest('[data-navigation-preview]');
        if (preview) showModule(preview);

        if (event.target.closest('[data-module-stage-back]')) showDashboard();
    });

    shell.querySelectorAll('[data-navigation-item]').forEach((details) => {
        details.addEventListener('toggle', () => {
            if (!details.open) return;
            const tree = details.closest('[data-navigation-tree]');
            tree?.querySelectorAll('[data-navigation-item][open]').forEach((candidate) => {
                if (candidate !== details) candidate.removeAttribute('open');
            });
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && shell.dataset.sidebarState === 'expanded') {
            setSidebarState('collapsed');
            toggle?.focus();
        }
    });
}
