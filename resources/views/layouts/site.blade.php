<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LELY’S Restaurant')</title>
    <meta name="description" content="@yield('description', 'LELY’S, restaurante en Santa Lucía y Ojojona, Honduras. Mira el menú, haz tu pedido y reserva el local para tus eventos.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LELY’S">
    <meta property="og:title" content="@yield('title', 'LELY’S Restaurant')">
    <meta property="og:description" content="@yield('description', 'Compartir en un ambiente acogedor. Santa Lucía y Ojojona, Honduras.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <script>document.documentElement.classList.add('js');</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-800">

    @php
        $navLinks = [];
        $info = [];

        if (isset($location)) {
            $info = config('lelys.locations.'.$location->slug, []);
            $navLinks[] = ['Inicio', route('home', $location)];
            $navLinks[] = ['Menú', route('menu', $location)];

            if (Route::has('pedidos.create')) {
                $navLinks[] = ['Pedidos', route('pedidos.create', $location)];
            }
            if (Route::has('reservas.create')) {
                $navLinks[] = ['Reservar local', route('reservas.create', $location)];
            }
            if (Route::has('eventos.index')) {
                $navLinks[] = ['Eventos', route('eventos.index', $location)];
            }
        }
    @endphp

    <header data-header class="sticky top-0 z-50 border-b-2 border-gold bg-brand-900/95 text-white backdrop-blur transition-shadow">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 py-3 xl:grid xl:grid-cols-[1fr_auto_1fr]">
            <a href="{{ route('locations.index') }}" class="flex shrink-0 items-baseline">
                <span class="font-display text-3xl font-bold tracking-wide text-white">LELY’S</span>
            </a>

            @if ($navLinks)
                <div class="hidden items-center justify-center gap-1 text-sm xl:flex">
                    @foreach ($navLinks as [$label, $url])
                        <a href="{{ $url }}"
                           class="whitespace-nowrap rounded-full px-3 py-1.5 transition {{ url()->current() === $url ? 'bg-white/15 text-gold' : 'text-brand-100 hover:bg-white/10 hover:text-white' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="hidden items-center justify-self-end xl:col-start-3 gap-3 whitespace-nowrap text-sm xl:flex">
                @isset($location)
                    <span class="rounded-full bg-black/30 px-3 py-1 font-semibold text-gold">{{ $location->name }}</span>
                    <a href="{{ route('locations.index') }}" class="text-brand-100 underline hover:text-white">Cambiar</a>
                    <span class="h-5 w-px bg-white/20"></span>
                @endisset
                @include('partials.auth-links')
            </div>

            <button type="button" data-nav-toggle aria-expanded="false" aria-label="Abrir menú"
                    class="rounded-lg p-2 text-white transition hover:bg-white/10 xl:hidden">
                <svg data-icon-open class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg data-icon-close class="hidden h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </nav>

        <div data-nav-panel class="hidden border-t border-white/10 bg-brand-900 xl:hidden">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-4 text-base">
                @foreach ($navLinks as [$label, $url])
                    <a href="{{ $url }}"
                       class="rounded-lg px-3 py-2.5 {{ url()->current() === $url ? 'bg-white/15 text-gold' : 'text-brand-100 hover:bg-white/10' }}">
                        {{ $label }}
                    </a>
                @endforeach

                @isset($location)
                    <div class="mt-2 flex items-center justify-between rounded-lg bg-black/30 px-3 py-2.5 text-sm">
                        <span class="font-semibold text-gold">{{ $location->name }}</span>
                        <a href="{{ route('locations.index') }}" class="text-brand-100 underline">Cambiar localidad</a>
                    </div>
                @endisset

                <div class="mt-3 flex flex-wrap items-center gap-3 border-t border-white/10 px-3 pt-4 text-sm">
                    @include('partials.auth-links')
                </div>
            </div>
        </div>
    </header>

    @yield('hero')

    @hasSection('fullwidth')
        @yield('fullwidth')
    @endif

    @hasSection('content')
        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
            @yield('content')
        </main>
    @else
        <div class="flex-1"></div>
    @endif

    <footer class="border-t-4 border-gold bg-ink text-stone-300">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 text-sm md:grid-cols-3">
            <div>
                <p class="font-display text-3xl font-bold text-white">LELY’S</p>
                <p class="mt-1 text-xs uppercase tracking-[0.25em] text-gold">{{ config('lelys.tagline') }}</p>
                <p class="mt-4 max-w-xs text-stone-400">Compartir en un ambiente acogedor. Santa Lucía y Ojojona.</p>
            </div>

            <div>
                <p class="font-semibold uppercase tracking-wider text-white">Explora</p>
                <ul class="mt-3 space-y-2">
                    @forelse ($navLinks as [$label, $url])
                        <li><a href="{{ $url }}" class="transition hover:text-gold">{{ $label }}</a></li>
                    @empty
                        <li><a href="{{ route('locations.index') }}" class="transition hover:text-gold">Elegir localidad</a></li>
                    @endforelse
                </ul>
            </div>

            <div>
                <p class="font-semibold uppercase tracking-wider text-white">
                    {{ isset($location) ? 'LELY’S '.$location->name : 'Localidades' }}
                </p>
                <ul class="mt-3 space-y-2 text-stone-400">
                    @isset($location)
                        <li>{{ $info['address_note'] ?? $location->address }}</li>
                        @if (! empty($info['phone']))
                            <li><a href="tel:+504{{ preg_replace('/\D/', '', $info['phone']) }}" class="transition hover:text-gold">Tel. {{ $info['phone'] }}</a></li>
                        @endif
                        @if (! empty($info['email']))
                            <li><a href="mailto:{{ $info['email'] }}" class="break-all transition hover:text-gold">{{ $info['email'] }}</a></li>
                        @endif
                    @else
                        <li>Santa Lucía</li>
                        <li>Ojojona</li>
                    @endisset
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 py-4 text-center text-xs text-stone-500">
            LELY’S Restaurant. Los pedidos y las reservas se confirman por WhatsApp.
            @isset($location)
                <a href="{{ route('privacidad', $location) }}" class="ml-2 underline hover:text-gold">Privacidad</a>
            @endisset
        </div>
    </footer>

    @if (isset($location) && ! empty($info['whatsapp']))
        <a href="{{ $location->whatsappUrl('Hola LELY’S '.$location->name.', quisiera hacer una consulta.') }}"
           target="_blank" rel="noopener" aria-label="Escribir por WhatsApp"
           class="fixed bottom-5 right-5 z-40 flex items-center gap-2 rounded-full bg-green-600 px-4 py-3 font-semibold text-white shadow-lg shadow-black/30 transition hover:scale-105 hover:bg-green-700">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-13.4 7.8L3 21l1.3-4.4A9 9 0 1121 12z"/><path stroke-linecap="round" d="M9 10h6M9 14h4"/></svg>
            <span class="hidden sm:inline">WhatsApp</span>
        </a>
    @endif

    @stack('scripts')
</body>
</html>