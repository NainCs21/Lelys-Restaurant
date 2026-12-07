@extends('layouts.site')

@section('title', 'Ingresar | LELYS')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="font-display text-4xl font-bold text-brand-800">Ingresar</h1>
        @if (session('status'))
            <p class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200">{{ session('status') }}</p>
        @endif
        <form method="POST" action="{{ route('login') }}"
              class="mt-6 space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
            @csrf

            <div>
                <label for="email" class="block font-semibold text-brand-800">Correo</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required autofocus>
                @error('email')
                    <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block font-semibold text-brand-800">Contraseña</label>
                <input id="password" name="password" type="password"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
                @error('password')
                    <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" value="1"> Mantener sesión iniciada
            </label>

            <button type="submit" class="w-full rounded-lg bg-brand-800 px-5 py-2 font-semibold text-white hover:bg-brand-900">
                Ingresar
            </button>

            <p class="text-sm text-stone-600">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="font-semibold text-brand-700 underline">Regístrate</a>
            </p>
        </form>
    </div>
@endsection