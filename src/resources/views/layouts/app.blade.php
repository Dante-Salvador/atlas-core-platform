<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Panel') - {{ config('brand.system_name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="min-h-dvh bg-[var(--brand-background)] text-[var(--brand-text)] antialiased"
        style="
            --brand-background: {{ config('brand.theme.background') }};
            --brand-surface: {{ config('brand.theme.surface') }};
            --brand-gold: {{ config('brand.theme.gold') }};
            --brand-text: {{ config('brand.theme.text') }};
            --brand-muted: {{ config('brand.theme.muted') }};
            --brand-border: {{ config('brand.theme.border') }};
        "
    >
        {{-- The authenticated shell intentionally has no sidebar in this phase. --}}
        @yield('content')
    </body>
</html>
