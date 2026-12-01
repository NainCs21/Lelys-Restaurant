@extends('layouts.site')

@section('title', 'LELYS '.$location->name)

@section('content')
    <section class="rounded-2xl bg-white p-8 shadow-sm">
        <p class="text-sm uppercase tracking-widest text-stone-500">LELYS</p>
        <h1 class="mt-2 text-4xl font-bold">{{ $location->name }}</h1>
        <p class="mt-4 max-w-2xl text-stone-600">{{ $location->description }}</p>

        @if ($location->address)
            <p class="mt-4 text-sm text-stone-500">{{ $location->address }}</p>
        @endif

        <div class="mt-6">
            <a href="{{ route('menu', $location) }}"
               class="inline-block rounded-lg bg-stone-900 px-5 py-2 text-white hover:bg-stone-700">
                Ver menú
            </a>
        </div>
    </section>
@endsection