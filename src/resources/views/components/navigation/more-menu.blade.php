@props(['profile'])

<details class="more-menu" data-more-menu hidden>
    <summary class="operational-nav__item">
        <x-navigation.icon name="more" />
        <span>Más</span>
    </summary>
    <div class="more-menu__panel">
        <span class="more-menu__label">Accesos de {{ $profile }}</span>
        <div data-more-menu-list></div>
    </div>
</details>
