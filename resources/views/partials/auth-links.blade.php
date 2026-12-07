@auth
    <span class="max-w-[11rem] truncate text-gold" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
    @if (auth()->user()->isAdmin())
        <a href="{{ url('/admin') }}" class="text-brand-100 underline hover:text-white">Panel</a>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="text-brand-100 underline hover:text-white">Salir</button>
    </form>
@else
    <a href="{{ route('login') }}" class="text-brand-100 hover:text-white">Ingresar</a>
    <a href="{{ route('register') }}" class="rounded-full border border-gold/70 px-3 py-1 text-gold transition hover:bg-gold hover:text-stone-900">Registrarse</a>
@endauth