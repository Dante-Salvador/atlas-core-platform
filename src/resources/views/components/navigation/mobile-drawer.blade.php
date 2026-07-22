@props(['activeModule' => 'panel'])

<div class="mobile-navigation" data-mobile-navigation>
    <div class="mobile-navigation__backdrop" data-mobile-nav-close aria-hidden="true"></div>

    <aside id="mobile-navigation" class="mobile-navigation__drawer" aria-label="Navegación móvil" aria-hidden="true" tabindex="-1">
        <div class="mobile-navigation__header">
            <a href="{{ route('panel') }}" class="mobile-navigation__brand">
                <span>AC</span>
                <strong>Atlas Core<small>Grill 28</small></strong>
            </a>
            <button type="button" class="mobile-navigation__close" data-mobile-nav-close aria-label="Cerrar menú">
                <x-navigation.icon name="close" />
            </button>
        </div>

        <div class="mobile-navigation__context">
            <span><small>Sucursal</small><strong>Demostración</strong></span>
            <span><small>Terminal</small><strong>Demo</strong></span>
        </div>

        <div class="mobile-navigation__view-switcher">
            <small>Vista demostrativa · no controla permisos</small>
            <div>
                <button type="button" data-navigation-view-button="admin" aria-pressed="true">Vista Administrador</button>
                <button type="button" data-navigation-view-button="manager" aria-pressed="false">Vista Gerente</button>
            </div>
        </div>

        <nav class="mobile-navigation__nav">
            <div data-navigation-tree="admin">
                @foreach (config('navigation.admin_groups') as $group)
                    <x-navigation.menu-group :group="$group" :active-module="$activeModule" :mobile="true" tree="admin" />
                @endforeach
            </div>
            <div data-navigation-tree="manager" hidden>
                @foreach (config('navigation.manager_groups') as $group)
                    <x-navigation.menu-group :group="$group" :active-module="$activeModule" :mobile="true" tree="manager" />
                @endforeach
            </div>
        </nav>

        <div class="mobile-navigation__session-actions">
            <a href="{{ route('operational.demo') }}" class="mobile-navigation__operational-link">
                <x-navigation.icon name="cart" />
                Vista operativa
            </a>
            <button type="button" data-demo-action="Bloquear sesión"><x-navigation.icon name="lock" /> Bloquear sesión</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mobile-navigation__logout"><x-navigation.icon name="logout" /> Cerrar sesión</button>
            </form>
        </div>
    </aside>
</div>
