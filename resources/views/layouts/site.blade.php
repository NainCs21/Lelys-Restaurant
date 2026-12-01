<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LELYS Restaurant')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-stone-800">

    <header class="bg-white border-b border-stone-200">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4">
    <a href="{{ route('locations.index') }}" class="text-2xl font-bold tracking-wide">LELYS</a>

    @isset($location)
        <div class="flex flex-wrap items-center gap-4 text-sm">
            <a href="{{ route('home', $location) }}" class="hover:underline">Inicio</a>
            <a href="{{ route('menu', $location) }}" class="hover:underline">Menú</a>

            @if (Route::has('pedidos.create'))
                <a href="{{ route('pedidos.create', $location) }}" class="hover:underline">Pedidos</a>
            @endif
            @if (Route::has('reservas.create'))
                <a href="{{ route('reservas.create', $location) }}" class="hover:underline">Reservar local</a>
            @endif
            @if (Route::has('eventos.index'))
                <a href="{{ route('eventos.index', $location) }}" class="hover:underline">Eventos</a>
            @endif

            <span class="rounded-full bg-stone-100 px-3 py-1">{{ $location->name }}</span>
            <a href="{{ route('locations.index') }}" class="text-stone-500 underline">Cambiar localidad</a>
        </div>
    @endisset
</nav>
    </header>

    <main class="flex-1 mx-auto w-full max-w-6xl px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-stone-200">
        <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-stone-500">
            LELYS Restaurant. Santa Lucía y Ojojona.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>