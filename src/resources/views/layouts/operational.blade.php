<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Operación') - {{ config('brand.system_name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="atlas-body"
        style="
            --brand-background: {{ config('brand.theme.background') }};
            --brand-surface: {{ config('brand.theme.surface') }};
            --brand-gold: {{ config('brand.theme.gold') }};
            --brand-text: {{ config('brand.theme.text') }};
            --brand-muted: {{ config('brand.theme.muted') }};
            --brand-border: {{ config('brand.theme.border') }};
        "
    >
        <div class="operational-shell" data-operational-shell data-navigation-view="admin">
            <x-navigation.operational-header :active-item="$activeOperationalItem ?? 'POS'" />
            <main id="main-content" class="operational-content" tabindex="-1">
                @yield('content')
            </main>

            <x-navigation.mobile-drawer active-module="pos" />
        </div>
    </body>
</html>
