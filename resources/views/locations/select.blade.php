@extends('layouts.site')

@section('title', 'Elige tu localidad | LELYS')

@section('content')
    <div class="mx-auto max-w-3xl text-center">
        <h1 class="text-3xl font-bold">Bienvenido a LELYS</h1>
        <p class="mt-2 text-stone-600">¿En qué localidad quieres consultar?</p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2">
            @foreach ($locations as $item)
                <a href="{{ route('home', $item) }}"
                   class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm transition hover:border-stone-400 hover:shadow">
                    <h2 class="text-2xl font-semibold">{{ $item->name }}</h2>
                    <p class="mt-2 text-sm text-stone-500">{{ $item->description }}</p>
                </a>
            @endforeach
        </div>
    </div>
@endsection