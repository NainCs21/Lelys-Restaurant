@extends('layouts.site')

@section('title', 'Eventos | LELYS '.$location->name)

@section('content')
    <h1 class="font-display text-4xl font-bold text-brand-800">Eventos en {{ $location->name }}</h1>
    <p class="mt-2 text-stone-600">Próximas actividades del restaurante en esta localidad.</p>

    <div class="mt-6 space-y-4">
        @forelse ($events as $event)
            <article class="rounded-xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-wide text-brand-700">
                    {{ $event->starts_at->locale('es')->translatedFormat('l d \d\e F \d\e Y, h:i A') }}
                </p>
                <h2 class="mt-1 font-display text-2xl font-semibold text-brand-800">{{ $event->title }}</h2>
                @if ($event->description)
                    <p class="mt-2 text-stone-600">{{ $event->description }}</p>
                @endif
            </article>
        @empty
            <p class="rounded-xl bg-white p-5 text-stone-500 shadow-sm ring-1 ring-stone-200">
                No hay eventos próximos en esta localidad.
            </p>
        @endforelse
    </div>

    @if (Route::has('reservas.create'))
        <div class="mt-8 rounded-xl bg-brand-800 p-5 text-white">
            <p class="font-semibold">¿Quieres celebrar tu propio evento?</p>
            <a href="{{ route('reservas.create', $location) }}"
               class="mt-3 inline-block rounded-lg bg-gold px-4 py-2 font-semibold text-stone-900 hover:opacity-90">
                Reservar el local
            </a>
        </div>
    @endif
@endsection