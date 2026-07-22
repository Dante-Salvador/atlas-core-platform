@props(['activeItem' => 'POS'])

<header class="operational-header">
    <div class="operational-header__brand">
        <button type="button" class="operational-header__mobile-menu" data-mobile-nav-open aria-controls="mobile-navigation" aria-expanded="false">
            <x-navigation.icon name="menu" />
            <span class="sr-only">Abrir menú</span>
        </button>
        <span class="operational-header__mark">AC</span>
        <span><strong>Atlas Core</strong><small>Operación · Grill 28</small></span>
    </div>

    <div class="operational-header__navigation">
        @foreach (config('navigation.operational_profiles') as $profile => $items)
            <nav
                class="operational-nav"
                aria-label="Accesos de {{ $profile }}"
                data-operational-profile-nav="{{ $profile }}"
                @if($profile !== 'Cajero') hidden @endif
            >
                <div class="operational-nav__primary" data-operational-primary>
                    @foreach ($items as $index => $item)
                        <button
                            type="button"
                            class="operational-nav__item {{ $activeItem === $item['label'] && $profile === 'Cajero' ? 'is-active' : '' }}"
                            data-operational-item
                            data-navigation-preview="Operación · {{ $item['label'] }}"
                            data-item-label="{{ $item['label'] }}"
                            data-item-icon="{{ $item['icon'] }}"
                            @if($activeItem === $item['label'] && $profile === 'Cajero') aria-current="page" @endif
                        >
                            <x-navigation.icon :name="$item['icon']" />
                            <span>{{ $item['label'] }}</span>
                        </button>
                    @endforeach
                </div>
                <x-navigation.more-menu :profile="$profile" />
            </nav>
        @endforeach
    </div>

    <div class="operational-header__status">
        <label class="operational-profile-switcher">
            <span>Perfil demo</span>
            <select data-operational-profile aria-label="Perfil operativo de demostración">
                @foreach (config('navigation.operational_profiles') as $profile => $items)
                    <option value="{{ $profile }}">{{ $profile }}</option>
                @endforeach
            </select>
        </label>
        <span class="operational-header__cash"><i></i><span><small>Caja</small><strong>Vista previa</strong></span></span>
        <span class="operational-header__user" title="{{ auth()->user()->display_name }}">{{ Str::upper(Str::substr(auth()->user()->display_name, 0, 1)) }}</span>
        <a href="{{ route('panel') }}" class="operational-header__admin" aria-label="Volver al panel administrativo">
            <x-navigation.icon name="arrow-left" />
            <span>Administración</span>
        </a>
    </div>
</header>
