<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LELYS Restaurant')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-800">

    <header class="border-b-4 border-gold bg-brand-800 text-white shadow">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="{{ route('locations.index') }}" class="font-display text-3xl font-bold tracking-wide text-white">LELYS</a>

            @isset($location)
                <div class="flex flex-wrap items-center gap-4 text-sm">
                    <a href="{{ route('home', $location) }}" class="text-brand-100 hover:text-white">Inicio</a>
                    <a href="{{ route('menu', $location) }}" class="text-brand-100 hover:text-white">Menú</a>

                    @if (Route::has('pedidos.create'))
                        <a href="{{ route('pedidos.create', $location) }}" class="text-brand-100 hover:text-white">Pedidos</a>
                    @endif
                    @if (Route::has('reservas.create'))
                        <a href="{{ route('reservas.create', $location) }}" class="text-brand-100 hover:text-white">Reservar local</a>
                    @endif
                    @if (Route::has('eventos.index'))
                        <a href="{{ route('eventos.index', $location) }}" class="text-brand-100 hover:text-white">Eventos</a>
                    @endif

                    <span class="rounded-full bg-brand-900 px-3 py-1 font-semibold text-gold">{{ $location->name }}</span>
                    <a href="{{ route('locations.index') }}" class="text-brand-100 underline hover:text-white">Cambiar localidad</a>
                </div>
            @endisset

            <div class="flex items-center gap-3 text-sm">
                @auth
                    <span class="text-gold">{{ auth()->user()->name }}</span>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ url('/admin') }}" class="text-brand-100 underline hover:text-white">Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-brand-100 underline hover:text-white">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-brand-100 hover:text-white">Ingresar</a>
                    <a href="{{ route('register') }}" class="text-brand-100 hover:text-white">Registrarse</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        @yield('content')
    </main>

    <footer class="border-t-4 border-gold bg-stone-900 text-stone-300">
        <div class="mx-auto max-w-6xl px-4 py-6 text-sm">
            LELYS Restaurant. Santa Lucía y Ojojona.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>