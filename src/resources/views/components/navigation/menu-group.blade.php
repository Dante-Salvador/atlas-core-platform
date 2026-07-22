@props(['group', 'activeModule' => 'panel', 'mobile' => false, 'tree' => 'admin'])

<section class="nav-menu-group" aria-labelledby="nav-group-{{ $tree }}-{{ Str::slug($group['label']) }}{{ $mobile ? '-mobile' : '' }}">
    <h2 id="nav-group-{{ $tree }}-{{ Str::slug($group['label']) }}{{ $mobile ? '-mobile' : '' }}" class="nav-menu-group__label">
        {{ $group['label'] }}
    </h2>

    <ul class="nav-menu-group__items" role="list">
        @foreach ($group['items'] as $item)
            <x-navigation.menu-item :item="$item" :active-module="$activeModule" :mobile="$mobile" />
        @endforeach
    </ul>
</section>
