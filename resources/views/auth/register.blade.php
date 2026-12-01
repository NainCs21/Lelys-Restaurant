@extends('layouts.site')

@section('title', 'Registro | LELYS')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="font-display text-4xl font-bold text-brand-800">Crear cuenta</h1>

        <form method="POST" action="{{ route('register') }}"
              class="mt-6 space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
            @csrf

            <div>
                <label for="name" class="block font-semibold text-brand-800">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required autofocus>
                @error('name')
                    <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block font-semibold text-brand-800">Correo</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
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

            <div>
                <label for="password_confirmation" class="block font-semibold text-brand-800">Confirmar contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
            </div>

            <button type="submit" class="w-full rounded-lg bg-brand-800 px-5 py-2 font-semibold text-white hover:bg-brand-900">
                Registrarme
            </button>

            <p class="text-sm text-stone-600">
                ¿Ya tienes cuenta?
                <a href="{{ route('login') }}" class="font-semibold text-brand-700 underline">Ingresar</a>
            </p>
        </form>
    </div>
@endsection