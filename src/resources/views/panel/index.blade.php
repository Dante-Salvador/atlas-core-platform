@extends('layouts.app')

@section('title', 'Panel temporal')

@section('content')
    <main class="flex min-h-dvh items-center justify-center px-6 py-12">
        <section class="w-full max-w-xl rounded-2xl border border-[color:color-mix(in_srgb,var(--brand-gold)_24%,transparent)] bg-[var(--brand-surface)] p-8 shadow-2xl shadow-black/40">
            <x-brand-logo variant="wordmark" class="h-16 w-auto max-w-full object-left" />

            <p class="mt-8 text-xs font-semibold uppercase tracking-[0.25em] text-[var(--brand-gold)]">
                Validación de sesión
            </p>
            <h1 class="mt-3 text-3xl font-semibold">Panel temporal de validación</h1>
            <p class="mt-3 text-sm leading-6 text-[var(--brand-muted)]">
                Este panel no representa el dashboard final.
            </p>

            <dl class="mt-7 space-y-3 rounded-xl border border-white/10 bg-black/20 p-5 text-sm">
                <div>
                    <dt class="text-[var(--brand-muted)]">Usuario</dt>
                    <dd class="mt-1 font-medium">{{ auth()->user()->display_name }}</dd>
                </div>
                <div>
                    <dt class="text-[var(--brand-muted)]">Identificador</dt>
                    <dd class="mt-1 font-medium">{{ auth()->user()->username }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('logout') }}" class="mt-7">
                @csrf
                <button type="submit" class="rounded-xl border border-[var(--brand-gold)] px-5 py-3 text-sm font-semibold text-[var(--brand-gold)] transition hover:bg-white/5">
                    Cerrar sesión
                </button>
            </form>
        </section>
    </main>
@endsection
