@props([
    'variant' => 'wordmark',
    'alt' => config('brand.business_name'),
])

<img
    src="{{ asset(config("brand.assets.{$variant}")) }}"
    alt="{{ $alt }}"
    {{ $attributes->class('object-contain') }}
>
