@extends('layouts.admin', ['screenTitle' => 'Panel', 'activeModule' => 'panel'])

@section('title', 'Panel')

@section('content')
    <div data-dashboard-content>
        <section class="dashboard-intro" aria-labelledby="dashboard-title">
            <div>
                <p class="eyebrow">Resumen general · Vista demostrativa</p>
                <h2 id="dashboard-title" tabindex="-1">Panel de operación</h2>
                <p>La información clave y los accesos frecuentes viven aquí, sin aumentar la altura del menú lateral.</p>
            </div>
            <a href="{{ route('operational.demo') }}" class="primary-action">
                <x-navigation.icon name="cart" />
                Abrir vista operativa
            </a>
        </section>

        @php
            $panelCards = [
                ['Resumen general', 'dashboard', 'Lectura compacta de la operación actual.'],
                ['Accesos rápidos', 'cart', 'Entradas directas a los flujos más usados.'],
                ['Estado de caja', 'cash', 'Turno y condición de caja en un solo indicador.'],
                ['Ventas del día', 'reports', 'Resumen visual de la jornada.'],
                ['Mesas abiertas', 'tables', 'Estado operativo desde el plano de pisos.'],
                ['Habitaciones', 'hotel', 'Disponibilidad y ocupación resumidas.'],
                ['Reservaciones', 'catalog', 'Llegadas y reservas próximas.'],
                ['Comandas pendientes', 'kitchen', 'Carga actual de preparación.'],
                ['Alertas', 'bell', 'Incidencias que requieren atención.'],
                ['Actividad reciente', 'audit', 'Últimos eventos relevantes del sistema.'],
            ];
        @endphp

        <section class="dashboard-overview" aria-label="Indicadores del panel">
            @foreach ($panelCards as [$label, $icon, $description])
                <article class="dashboard-indicator {{ $loop->first ? 'dashboard-indicator--wide' : '' }}">
                    <span class="dashboard-indicator__icon"><x-navigation.icon :name="$icon" /></span>
                    <div>
                        <small>Vista previa</small>
                        <h3>{{ $label }}</h3>
                        <p>{{ $description }}</p>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="module-preview" aria-labelledby="module-preview-title">
            <div class="section-heading">
                <div><p class="eyebrow">Accesos rápidos</p><h2 id="module-preview-title">Operación diaria</h2></div>
                <span>Presentación visual</span>
            </div>
            <div class="module-preview__grid">
                @foreach ([
                    ['Punto de venta · Nueva venta', 'Punto de venta', 'cart', 'Ventas y cobros'],
                    ['Pisos y mesas · Plano de pisos', 'Pisos y mesas', 'tables', 'Servicio en mesa'],
                    ['Caja · Turno actual', 'Caja', 'cash', 'Control de turno'],
                    ['Hotel · Habitaciones', 'Hotel', 'hotel', 'Recepción y estancias'],
                    ['Cocina · KDS', 'Cocina', 'kitchen', 'Comandas y preparación'],
                    ['Reportes', 'Reportes', 'reports', 'Categorías y filtros'],
                ] as [$preview, $label, $icon, $description])
                    <button type="button" class="module-tile" data-navigation-preview="{{ $preview }}">
                        <span><x-navigation.icon :name="$icon" size="24" /></span>
                        <strong>{{ $label }}</strong>
                        <small>{{ $description }}</small>
                    </button>
                @endforeach
            </div>
        </section>
    </div>

    <section class="module-preparation" data-module-stage hidden aria-live="polite" aria-labelledby="module-stage-title">
        <button type="button" class="module-preparation__back" data-module-stage-back>
            <x-navigation.icon name="arrow-left" />
            Volver al Panel
        </button>
        <div class="module-preparation__body">
            <span class="module-preparation__status">Módulo en preparación</span>
            <p class="eyebrow" data-module-stage-context>Vista demostrativa</p>
            <h2 id="module-stage-title" data-module-stage-title tabindex="-1">Módulo</h2>
            <p data-module-stage-description>Esta pantalla representa únicamente la jerarquía visual aprobada.</p>
            <div class="module-preparation__features" data-module-stage-features hidden></div>
        </div>
    </section>
@endsection
