@extends('layouts.guest')

@section('title', 'Bienvenido')

@section('content')
    <main class="grid min-h-dvh overflow-x-hidden lg:grid-cols-[minmax(0,1.12fr)_minmax(26rem,0.88fr)]">
        <section class="relative hidden min-h-dvh items-center justify-center overflow-hidden border-r border-[color:color-mix(in_srgb,var(--brand-gold)_20%,transparent)] bg-[var(--brand-background)] px-12 lg:flex xl:px-20">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_35%_45%,color-mix(in_srgb,var(--brand-gold)_14%,transparent),transparent_34%),linear-gradient(145deg,var(--brand-surface-raised)_0%,var(--brand-background)_68%)]"></div>

            <div class="relative z-10 w-full max-w-2xl text-center">
                <x-brand-logo
                    variant="lockup"
                    :alt="config('brand.business_name').' '.config('brand.business_subtitle')"
                    class="mx-auto max-h-[48vh] w-full max-w-xl"
                />
                <div class="mx-auto mt-7 h-px w-20 bg-[var(--brand-gold)]"></div>
                <p class="mt-6 text-xs font-semibold uppercase tracking-[0.35em] text-[var(--brand-muted)]">
                    Operación administrada por {{ config('brand.system_name') }}
                </p>
            </div>
        </section>

        <section class="flex min-h-dvh items-center justify-center px-4 py-6 sm:px-8 sm:py-8 md:px-12 lg:px-10 xl:px-14">
            <div class="w-full max-w-lg">
                <div class="mb-5 text-center lg:hidden" aria-label="Grill 28 Restaurante">
                    <p class="text-3xl font-semibold tracking-[0.16em] text-[var(--brand-gold)] sm:text-4xl">
                        GRILL 28
                    </p>
                    <p class="mt-1 text-xs font-medium tracking-[0.38em] text-[var(--brand-muted)] sm:text-sm">
                        RESTAURANTE
                    </p>
                </div>

                <div class="w-full rounded-2xl border border-[color:color-mix(in_srgb,var(--brand-gold)_24%,transparent)] bg-[var(--brand-surface)] p-5 shadow-2xl shadow-black/40 sm:p-8 xl:p-9">

                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-[var(--brand-gold)]">
                    {{ config('brand.system_name') }}
                </p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Bienvenido</h1>
                <p class="mt-2 text-base leading-6 text-[var(--brand-muted)]">
                    Ingresa con tus credenciales para continuar.
                </p>

                <form
                    method="POST"
                    action="{{ route('login.store') }}"
                    class="mt-6 space-y-5"
                    data-login-form
                    aria-busy="false"
                >
                    @csrf

                    <div>
                        <label for="username" class="mb-2 block text-base font-medium">Usuario</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[var(--brand-muted)]" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0 17.9 17.9 0 0 1-15 0Z" />
                                </svg>
                            </span>
                            <input
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                type="text"
                                autocomplete="username"
                                placeholder="Ingresa tu usuario"
                                required
                                autofocus
                                aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                                @error('username') aria-describedby="username-error" @enderror
                                class="min-h-14 w-full min-w-0 touch-manipulation appearance-none rounded-xl border bg-black/25 py-3 pr-4 pl-12 text-base outline-none transition placeholder:text-neutral-500 focus:border-[var(--brand-gold)] focus:ring-2 focus:ring-[var(--brand-gold)] focus:ring-offset-1 focus:ring-offset-[var(--brand-surface)] @error('username') border-[var(--brand-danger)] @else border-[var(--brand-border)] @enderror"
                            >
                        </div>
                        @error('username')
                            <p id="username-error" class="mt-2 text-base text-[var(--brand-danger)]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-base font-medium">Contraseña</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[var(--brand-muted)]" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 0 0-9 0v3.75m-.75 0h10.5A2.25 2.25 0 0 1 19.5 12.75v6A2.25 2.25 0 0 1 17.25 21H6.75a2.25 2.25 0 0 1-2.25-2.25v-6a2.25 2.25 0 0 1 2.25-2.25Z" />
                                </svg>
                            </span>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Ingresa tu contraseña"
                                required
                                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                @error('password') aria-describedby="password-error" @enderror
                                class="min-h-14 w-full min-w-0 touch-manipulation appearance-none rounded-xl border bg-black/25 py-3 pr-16 pl-12 text-base outline-none transition placeholder:text-neutral-500 focus:border-[var(--brand-gold)] focus:ring-2 focus:ring-[var(--brand-gold)] focus:ring-offset-1 focus:ring-offset-[var(--brand-surface)] @error('password') border-[var(--brand-danger)] @else border-[var(--brand-border)] @enderror"
                            >
                            <button
                                type="button"
                                class="absolute inset-y-0 right-1 z-10 flex min-h-12 min-w-12 touch-manipulation items-center justify-center rounded-lg text-neutral-300 transition hover:bg-white/5 hover:text-[var(--brand-gold)] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--brand-gold)]"
                                data-password-toggle
                                aria-controls="password"
                                aria-label="Mostrar contraseña"
                                aria-pressed="false"
                            >
                                <svg data-password-show-icon class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 0 1 0-.64C3.42 7.51 7.35 4.5 12 4.5s8.58 3.01 9.96 7.18a1 1 0 0 1 0 .64C20.58 16.49 16.65 19.5 12 19.5S3.42 16.49 2.04 12.32Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg data-password-hide-icon class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.58 10.59A2 2 0 0 0 13.41 13.42M9.36 4.79A9.8 9.8 0 0 1 12 4.5c4.65 0 8.58 3.01 9.96 7.18a1 1 0 0 1 0 .64 11.2 11.2 0 0 1-2.03 3.69M6.23 6.24a11.3 11.3 0 0 0-4.19 5.44 1 1 0 0 0 0 .64C3.42 16.49 7.35 19.5 12 19.5a9.8 9.8 0 0 0 3.65-.69" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" class="mt-2 text-base text-[var(--brand-danger)]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="flex min-h-14 w-full touch-manipulation items-center justify-center gap-3 rounded-xl bg-[var(--brand-gold)] px-5 py-3 text-base font-semibold text-neutral-950 transition hover:brightness-110 active:scale-[0.99] disabled:cursor-wait disabled:opacity-60 disabled:hover:brightness-100 disabled:active:scale-100 focus:outline-none focus:ring-2 focus:ring-[var(--brand-gold)] focus:ring-offset-2 focus:ring-offset-[var(--brand-surface)]"
                        data-login-submit
                        aria-busy="false"
                    >
                        <span
                            class="hidden h-5 w-5 animate-spin rounded-full border-2 border-neutral-950/30 border-t-neutral-950"
                            data-login-spinner
                            aria-hidden="true"
                        ></span>
                        <span data-login-button-text aria-live="polite">Iniciar sesión</span>
                    </button>
                </form>

                @vite('resources/js/screens/auth/login.js')

                <p class="mt-7 text-center text-xs text-[var(--brand-muted)]">
                    Acceso restringido a personal autorizado.
                </p>
                </div>
            </div>
        </section>

    </main>
@endsection
