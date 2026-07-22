@extends('layouts.operational', ['activeOperationalItem' => 'POS'])

@section('title', 'Vista operativa')

@section('content')
    <section class="operational-preparation" data-operational-module-stage hidden aria-live="polite">
        <div>
            <span class="module-preparation__status">Módulo en preparación</span>
            <p class="eyebrow">Vista operativa demostrativa</p>
            <h1 data-operational-stage-title tabindex="-1">Módulo</h1>
            <p>El acceso forma parte del perfil seleccionado; su lógica funcional no está conectada.</p>
        </div>
    </section>

    <section class="operational-stage" data-operational-pos-stage aria-labelledby="operational-title">
        <div class="operational-stage__heading">
            <div>
                <p class="eyebrow">Modo táctil · Vista demostrativa</p>
                <h1 id="operational-title">Punto de venta</h1>
                <p>Superficie amplia preparada para flujos operativos, sin lógica de venta conectada.</p>
            </div>
            <div class="operational-stage__meta">
                <span><small>Orden</small><strong>Nueva</strong></span>
                <span><small>Terminal</small><strong>Demo</strong></span>
            </div>
        </div>

        <div class="pos-demo-grid">
            <section class="pos-demo-catalog" aria-label="Categorías demostrativas">
                <div class="touch-tabs" role="tablist" aria-label="Categorías">
                    @foreach (['Favoritos', 'Alimentos', 'Bebidas', 'Combos', 'Servicios'] as $index => $category)
                        <button type="button" class="{{ $index === 0 ? 'is-active' : '' }}">{{ $category }}</button>
                    @endforeach
                </div>
                <div class="product-grid">
                    @foreach (['Producto destacado', 'Especialidad', 'Bebida', 'Complemento', 'Servicio', 'Postre'] as $index => $product)
                        <button type="button" class="product-tile" data-product-demo>
                            <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <strong>{{ $product }}</strong>
                            <small>Vista demostrativa</small>
                        </button>
                    @endforeach
                </div>
            </section>

            <aside class="order-preview" aria-label="Resumen de orden demostrativo">
                <div class="order-preview__heading"><div><small>Orden actual</small><h2>Sin productos</h2></div><span>0</span></div>
                <div class="order-preview__empty">
                    <x-navigation.icon name="cart" size="32" />
                    <strong>Orden preparada para operar</strong>
                    <p>Selecciona un producto para revisar el estado visual de preparación.</p>
                </div>
                <div class="order-preview__total"><span>Total</span><strong>$0.00</strong></div>
                <button type="button" class="touch-primary" data-demo-action="Cobrar">Cobrar</button>
            </aside>
        </div>

        <section class="profile-support" aria-labelledby="profile-support-title">
            <div><p class="eyebrow">Estructura adaptable</p><h2 id="profile-support-title">Perfiles operativos previstos</h2></div>
            <div class="profile-support__grid">
                @foreach (config('navigation.operational_profiles') as $profile => $items)
                    <article><strong>{{ $profile }}</strong><span>{{ collect($items)->pluck('label')->implode(' · ') }}</span></article>
                @endforeach
            </div>
        </section>
    </section>
@endsection
