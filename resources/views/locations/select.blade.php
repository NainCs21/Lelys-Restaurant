@extends('layouts.site')

@section('title', 'Elige tu localidad | LELYS')

@section('fullwidth')
<section class="relative isolate flex min-h-[calc(100svh-4rem)] items-center overflow-hidden bg-ink py-16 text-white">
    <img src="{{ asset('images/hero/fachada.jpg') }}" alt="" class="hero-slide is-active absolute inset-0 -z-10 h-full w-full object-cover opacity-60">
    <div class="absolute inset-0 -z-10 bg-linear-to-b from-black/70 via-black/50 to-black/80"></div>

    <div class="mx-auto w-full max-w-5xl px-4 text-center">
        <p class="rise text-sm font-bold uppercase tracking-[0.35em] text-gold" style="--delay:.1s">{{ config('lelys.tagline') }}</p>
        <h1 class="rise mt-4 font-display text-6xl font-bold sm:text-7xl" style="--delay:.25s">Bienvenido a <span class="italic text-gold">LELYS</span></h1>
        <p class="rise mt-4 text-lg text-white/85" style="--delay:.4s">¿En qué localidad quieres consultar?</p>

        <div class="mt-12 grid gap-6 sm:grid-cols-2">
            @foreach ($locations as $i => $item)
                @php($hero = config('lelys.locations.'.$item->slug.'.hero.0', 'fachada'))
                @php($heroDir = config('lelys.locations.'.$item->slug.'.hero_dir', 'hero'))
                <a href="{{ route('home', $item) }}" data-reveal style="--reveal-delay: {{ 0.5 + $i * 0.15 }}s"
                   class="group relative block overflow-hidden rounded-3xl text-left shadow-2xl ring-1 ring-white/20">
                    <img src="{{ asset('images/'.$heroDir.'/'.$hero.'.jpg') }}" alt="LELYS {{ $item->name }}"
                         class="h-80 w-full object-cover transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-linear-to-t from-black/85 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-0 w-full p-7">
                        <h2 class="font-display text-4xl font-bold">{{ $item->name }}</h2>
                        <p class="mt-1 text-sm text-white/85">{{ $item->description }}</p>
                        <span class="mt-4 inline-block rounded-full bg-gold px-5 py-2 text-sm font-bold text-stone-900 transition group-hover:translate-x-1">Entrar &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection