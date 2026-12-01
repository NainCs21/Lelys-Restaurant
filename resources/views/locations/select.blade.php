@extends('layouts.site')

@section('title', 'Elige tu localidad | LELYS')

@section('content')
    <div class="mx-auto max-w-4xl text-center">
        <h1 class="font-display text-4xl font-bold text-brand-800">Bienvenido a LELYS</h1>
        <p class="mt-2 text-stone-600">¿En qué localidad quieres consultar?</p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2">
            @foreach ($locations as $item)
                @php($img = "images/hero-{$item->slug}.jpg")
                <a href="{{ route('home', $item) }}"
                   class="group relative block overflow-hidden rounded-2xl shadow-md ring-1 ring-stone-200">
                    @if (file_exists(public_path($img)))
                        <img src="{{ asset($img) }}" alt="LELYS {{ $item->name }}"
                             class="h-72 w-full object-cover object-[50%_75%] transition duration-500 group-hover:scale-105">
                    @else
                        <div class="h-72 w-full bg-brand-800"></div>
                    @endif

                    <div class="absolute inset-0 bg-linear-to-t from-black/75 via-black/10 to-transparent"></div>

                    <div class="absolute bottom-0 w-full p-6 text-left text-white">
                        <h2 class="font-display text-3xl font-bold">{{ $item->name }}</h2>
                        <p class="mt-1 text-sm text-white/85">{{ $item->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection