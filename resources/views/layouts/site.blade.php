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
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="/" class="text-2xl font-bold tracking-wide">LELYS</a>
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