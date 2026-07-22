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
        <div class="admin-shell" data-admin-shell data-sidebar-state="collapsed" data-navigation-view="admin">
            <x-navigation.admin-sidebar :active-module="$activeModule ?? 'panel'" />

            <div class="admin-workspace">
                <x-navigation.context-header :title="$screenTitle ?? 'Panel'" />
                <main id="main-content" class="admin-content" tabindex="-1">
                    @yield('content')
                </main>
            </div>

            <x-navigation.mobile-drawer :active-module="$activeModule ?? 'panel'" />
        </div>
    </body>
</html>
