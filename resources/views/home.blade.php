@extends('layouts.site')

@section('title', 'LELYS '.$location->name)

@section('content')
    @php
        $heroPath = "images/hero-{$location->slug}.jpg";
        $hasHero = file_exists(public_path($heroPath));
    @endphp

    <section class="grid overflow-hidden rounded-2xl bg-brand-800 text-white shadow-lg {{ $hasHero ? 'md:grid-cols-2' : '' }}">
        <div class="flex flex-col justify-center p-8 sm:p-12">
            <p class="text-sm uppercase tracking-[0.3em] text-gold">LELYS</p>
            <h1 class="mt-3 font-display text-5xl font-bold">{{ $location->name }}</h1>
            <p class="mt-4 max-w-md text-brand-100">{{ $location->description }}</p>

            @if ($location->address)
                <p class="mt-4 text-sm text-brand-100/80">{{ $location->address }}</p>
            @endif

            <div class="mt-8">
                <a href="{{ route('menu', $location) }}"
                   class="inline-block rounded-lg bg-gold px-6 py-3 font-semibold text-stone-900 transition hover:brightness-110">
                    Ver menú
                </a>
            </div>
        </div>

        @if ($hasHero)
            <img src="{{ asset($heroPath) }}" alt="Restaurante LELYS {{ $location->name }}"
                 class="h-72 w-full object-cover object-[50%_75%] md:h-full md:min-h-[26rem]">
        @endif
    </section>

    <section class="mt-8 rounded-2xl bg-white p-8 shadow-sm ring-1 ring-stone-200">
    <h2 class="font-display text-2xl font-bold text-brand-800">Nuestra historia</h2>
    <p class="mt-3 text-stone-600">{{ config('lelys.history') }}</p>
</section>
@endsection