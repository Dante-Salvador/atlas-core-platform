@props(['item', 'activeModule' => 'panel', 'mobile' => false])

@php
    $isActive = $activeModule === $item['key'];
    $hasChildren = !empty($item['items']);
    $previewLabel = $item['home'] ?? $item['label'];
    $features = implode('|', $item['content'] ?? []);
@endphp

<li class="nav-menu-item {{ $isActive ? 'is-active' : '' }}">
    @if ($hasChildren)
        <details class="nav-menu-item__details" data-navigation-item {{ $isActive && !$mobile ? 'open' : '' }}>
            <summary
                class="nav-menu-item__trigger"
                data-tooltip="{{ $item['label'] }}"
                title="{{ $item['label'] }}"
                data-navigation-preview="{{ $item['label'] }} · {{ $previewLabel }}"
                @if($isActive) aria-current="page" @endif
            >
                <span class="nav-menu-item__icon"><x-navigation.icon :name="$item['icon']" /></span>
                <span class="nav-menu-item__label">{{ $item['label'] }}</span>
                <x-navigation.icon name="chevron" size="16" class="nav-menu-item__chevron" />
            </summary>

            <ul class="nav-submenu" role="list">
                @foreach ($item['items'] as $child)
                    <li>
                        <button
                            type="button"
                            class="nav-submenu__item"
                            data-navigation-preview="{{ $item['label'] }} · {{ $child }}"
                            @if($mobile) data-mobile-nav-close @endif
                        >
                            <span>{{ $child }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </details>
    @elseif (!empty($item['route']))
        <a
            href="{{ route($item['route']) }}"
            class="nav-menu-item__trigger nav-menu-item__trigger--leaf"
            data-tooltip="{{ $item['label'] }}"
            title="{{ $item['label'] }}"
            @if($isActive) aria-current="page" @endif
        >
            <span class="nav-menu-item__icon"><x-navigation.icon :name="$item['icon']" /></span>
            <span class="nav-menu-item__label">{{ $item['label'] }}</span>
        </a>
    @else
        <button
            type="button"
            class="nav-menu-item__trigger nav-menu-item__trigger--leaf"
            data-tooltip="{{ $item['label'] }}"
            title="{{ $item['label'] }}"
            data-navigation-preview="{{ $item['label'] }}"
            data-module-features="{{ $features }}"
            @if($mobile) data-mobile-nav-close @endif
            @if($isActive) aria-current="page" @endif
        >
            <span class="nav-menu-item__icon"><x-navigation.icon :name="$item['icon']" /></span>
            <span class="nav-menu-item__label">{{ $item['label'] }}</span>
        </button>
    @endif
</li>
