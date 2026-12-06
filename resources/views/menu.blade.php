@extends('layouts.site')

@section('title', 'Menú | LELYS '.$location->name)

@php
    $pages = $location->slug === 'ojojona'
        ? collect(glob(public_path('images/menu/ojojona/*.jpg')))->map(fn ($p) => basename($p))->sort()->values()
        : collect();
    $pdf = $location->slug === 'ojojona' && file_exists(public_path('menus/menu-ojojona.pdf')) ? asset('menus/menu-ojojona.pdf') : null;
@endphp

@section('hero')
    <section class="relative isolate overflow-hidden bg-ink py-20 text-white">
        <img src="{{ asset('images/hero/'.config('lelys.locations.'.$location->slug.'.hero.1', 'salon').'.jpg') }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-40">
        <div class="absolute inset-0 -z-10 bg-linear-to-t from-black/70 to-black/30"></div>
        <div class="mx-auto max-w-6xl px-4">
            <p class="rise text-sm font-bold uppercase tracking-[0.3em] text-gold">LELYS {{ $location->name }}</p>
            <h1 class="rise mt-3 font-display text-5xl font-bold sm:text-6xl" style="--delay:.15s">Menú de {{ $location->name }}</h1>
            @if ($pdf)
                <a href="{{ $pdf }}" target="_blank" rel="noopener" download
                   class="rise mt-6 inline-block rounded-full bg-gold px-6 py-3 font-bold text-stone-900 transition hover:-translate-y-0.5 hover:brightness-110" style="--delay:.3s">
                    Descargar menú en PDF
                </a>
            @endif
        </div>
    </section>
@endsection

@section('content')
    @if ($menu->isNotEmpty())
        <div class="no-scrollbar sticky top-16 z-20 -mx-4 mt-6 flex gap-2 overflow-x-auto bg-stone-50/90 px-4 py-3 backdrop-blur">
            @foreach ($menu as $category => $dishes)
                <button type="button" data-menu-chip="{{ Str::slug($category) }}"
                        class="shrink-0 rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 transition hover:border-brand-800">
                    {{ $category }}
                </button>
            @endforeach
        </div>
    @endif

    <div class="mt-4 space-y-5">
        @forelse ($menu as $category => $dishes)
            <section id="cat-{{ Str::slug($category) }}" data-menu-section="{{ Str::slug($category) }}" data-reveal
                     class="scroll-mt-32 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                <h2 class="bg-brand-800 px-6 py-3 font-display text-2xl font-semibold text-white">{{ $category }}</h2>
                <ul class="divide-y divide-stone-100 px-6 pb-2">
                    @foreach ($dishes as $dish)
                        <li class="flex items-start justify-between gap-4 py-4">
                            <div>
                                <p class="font-semibold">{{ $dish->name }}</p>
                                @if ($dish->description)
                                    <p class="text-sm text-stone-500">{{ $dish->description }}</p>
                                @endif
                            </div>
                            <span class="whitespace-nowrap rounded-full bg-brand-50 px-3 py-1 font-bold text-brand-700">
                                {{ $dish->pivot->price !== null ? 'L '.number_format($dish->pivot->price, 2) : $dish->pivot->price_label }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="text-stone-500">No hay platos registrados para esta localidad.</p>
        @endforelse
    </div>

    @if ($pages->isNotEmpty())
        <section class="mt-16" data-reveal>
            <h2 class="font-display text-3xl font-bold text-brand-800">Carta original de Ojojona</h2>
            <p class="mt-1 text-stone-600">Toca una página para verla en grande.</p>
            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($pages as $i => $file)
                    <a href="{{ asset('images/menu/ojojona/'.$file) }}" data-lightbox="carta" data-caption="Carta Ojojona, página {{ $i + 1 }}"
                       class="block overflow-hidden rounded-xl shadow ring-1 ring-stone-200 transition hover:-translate-y-1 hover:shadow-lg">
                        <img src="{{ asset('images/menu/ojojona/'.$file) }}" alt="Carta Ojojona, página {{ $i + 1 }}" loading="lazy" class="aspect-[3/4] w-full object-cover">
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection