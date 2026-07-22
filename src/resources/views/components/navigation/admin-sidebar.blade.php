@props(['activeModule' => 'panel'])

<aside class="admin-sidebar" id="admin-sidebar" aria-label="Navegación administrativa">
    <div class="admin-sidebar__brand">
        <a href="{{ route('panel') }}" class="admin-sidebar__brand-link" aria-label="Atlas Core, ir al panel">
            <span class="admin-sidebar__brand-mark">AC</span>
            <span class="admin-sidebar__brand-copy">
                <strong>Atlas Core</strong>
                <small>Grill 28</small>
            </span>
        </a>

        <button type="button" class="admin-sidebar__toggle" data-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="false">
            <x-navigation.icon name="menu" />
            <span class="sr-only">Expandir navegación</span>
        </button>
    </div>

    <nav class="admin-sidebar__nav" aria-label="Módulos">
        <div data-navigation-tree="admin">
            @foreach (config('navigation.admin_groups') as $group)
                <x-navigation.menu-group :group="$group" :active-module="$activeModule" tree="admin" />
            @endforeach
        </div>
        <div data-navigation-tree="manager" hidden>
            @foreach (config('navigation.manager_groups') as $group)
                <x-navigation.menu-group :group="$group" :active-module="$activeModule" tree="manager" />
            @endforeach
        </div>
    </nav>

    <div class="admin-sidebar__mode">
        <a href="{{ route('operational.demo') }}" class="admin-sidebar__mode-link" data-tooltip="Vista operativa" title="Vista operativa">
            <x-navigation.icon name="cart" />
            <span>Vista operativa</span>
        </a>
    </div>
</aside>
