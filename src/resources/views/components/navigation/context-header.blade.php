@props(['title' => 'Panel'])

<header class="context-header">
    <div class="context-header__primary">
        <button type="button" class="context-header__mobile-menu" data-mobile-nav-open aria-controls="mobile-navigation" aria-expanded="false">
            <x-navigation.icon name="menu" />
            <span class="sr-only">Abrir menú</span>
        </button>

        <div class="context-header__title">
            <span>Atlas Core</span>
            <h1>{{ $title }}</h1>
        </div>
    </div>

    <div class="context-header__context" aria-label="Contexto de operación demostrativo">
        <span><small>Empresa</small><strong>Grill 28</strong></span>
        <span><small>Sucursal</small><strong>Demostración</strong></span>
        <span><small>Terminal</small><strong>Demo</strong></span>
        <span class="context-header__cash"><i></i><small>Caja</small><strong>Vista previa</strong></span>
    </div>

    <div class="context-header__actions">
        <div class="demo-view-switcher" aria-label="Selector visual de navegación">
            <span>Vista demo</span>
            <div>
                <button type="button" data-navigation-view-button="admin" aria-pressed="true">Administrador</button>
                <button type="button" data-navigation-view-button="manager" aria-pressed="false">Gerente</button>
            </div>
        </div>
        <button type="button" class="header-icon-button" data-demo-action="Notificaciones" aria-label="Notificaciones">
            <x-navigation.icon name="bell" />
            <span class="header-icon-button__dot" aria-hidden="true"></span>
        </button>
        <button type="button" class="header-icon-button" data-demo-action="Bloquear sesión" aria-label="Bloquear sesión">
            <x-navigation.icon name="lock" />
        </button>

        <div class="context-header__user">
            <span class="context-header__avatar">{{ Str::upper(Str::substr(auth()->user()->display_name, 0, 1)) }}</span>
            <span><small>Usuario</small><strong>{{ auth()->user()->display_name }}</strong></span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="header-icon-button header-icon-button--danger" aria-label="Cerrar sesión">
                <x-navigation.icon name="logout" />
            </button>
        </form>
    </div>
</header>
