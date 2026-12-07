@extends('layouts.site')

@section('title', 'LELYS '.$location->name.' | '.config('lelys.tagline'))

@php
    $info = config('lelys.locations.'.$location->slug, []);
    $slides = $info['hero'] ?? ['fachada'];
    $heroDir = $info['hero_dir'] ?? 'hero';
    $galleryDir = $info['gallery_dir'] ?? 'galeria';
    $photos = $info['photos'] ?? config('lelys.photos');
    $categories = array_intersect_key(
        config('lelys.photo_categories'),
        array_flip(array_column($photos, 'cat'))
    );
    $storyImages = $info['story_images'] ?? [
        ['fachada-atardecer', 'Fachada del restaurante al atardecer'],
        ['plato-tipico', 'Plato típico con chorizo, carne y plátano'],
    ];
    $flavors = $info['flavors'] ?? [
        ['plato-tipico-imperial', 'Chorizo, carne y plátano maduro'],
        ['desayuno-tipico', 'Desayunos típicos'],
        ['michelada-terraza', 'Bebidas heladas en la terraza'],
    ];
    $mapsUrl = $location->maps_url ?: ($info['maps_url'] ?? 'https://www.google.com/maps/search/?api=1&query='.urlencode($info['maps_query'] ?? $location->name.', Honduras'));
    $mapsEmbedUrl = $location->maps_embed_url ?: ($info['maps_embed_url'] ?? null);
    $hasPedidos = Route::has('pedidos.create');
    $hasReservas = Route::has('reservas.create');
    $hasEventos = Route::has('eventos.index');
@endphp

{{-- ========== HERO ========== --}}
@section('hero')
    <section data-hero class="relative isolate flex min-h-[560px] h-[88svh] items-center overflow-hidden bg-ink text-white">
        @foreach ($slides as $i => $slide)
            <div data-hero-slide class="hero-slide absolute inset-0 -z-10 {{ $i === 0 ? 'is-active' : '' }}">
                <img src="{{ asset('images/'.$heroDir.'/'.$slide.'.jpg') }}" alt=""
                     class="h-full w-full object-cover" {{ $i === 0 ? '' : 'loading=lazy' }}>
            </div>
        @endforeach
        <div class="absolute inset-0 -z-10 bg-linear-to-r from-black/80 via-black/45 to-black/10"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-linear-to-t from-stone-50 to-transparent"></div>

        <div class="mx-auto w-full max-w-6xl px-4 pb-24">
            <p class="rise text-sm font-bold uppercase tracking-[0.35em] text-gold" style="--delay:.1s">{{ config('lelys.tagline') }}</p>
            <h1 class="rise mt-4 font-display text-6xl font-bold leading-[1.02] sm:text-7xl lg:text-8xl" style="--delay:.25s">
                LELYS<br><span class="italic text-gold">{{ $location->name }}</span>
            </h1>
            <p class="rise mt-6 max-w-xl text-lg text-white/90" style="--delay:.45s">{{ $location->description }}</p>

            <div class="rise mt-8 flex flex-wrap gap-3" style="--delay:.65s">
                <a href="{{ route('menu', $location) }}"
                   class="rounded-full bg-gold px-7 py-3.5 font-bold text-stone-900 shadow-lg shadow-black/30 transition hover:-translate-y-0.5 hover:brightness-110">
                    Ver el menú
                </a>
                @if ($hasPedidos)
                    <a href="{{ route('pedidos.create', $location) }}"
                       class="rounded-full border-2 border-white/80 px-7 py-3 font-bold text-white transition hover:-translate-y-0.5 hover:bg-white hover:text-stone-900">
                        Hacer un pedido
                    </a>
                @endif
                @if ($hasReservas)
                    <a href="{{ route('reservas.create', $location) }}"
                       class="rounded-full border-2 border-white/40 px-7 py-3 font-bold text-white transition hover:-translate-y-0.5 hover:border-white hover:bg-white/10">
                        Reservar el local
                    </a>
                @endif
            </div>

            <p class="rise mt-8 flex items-center gap-2 text-sm text-white/80" style="--delay:.85s">
                <svg class="h-5 w-5 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-11.5A7 7 0 005 9.500C5 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/></svg>
                {{ $info['address_note'] ?? $location->address }}
            </p>
        </div>

        <div class="absolute bottom-10 left-1/2 flex -translate-x-1/2 items-center gap-2">
            @foreach ($slides as $i => $slide)
                <button type="button" data-hero-dot aria-label="Imagen {{ $i + 1 }}"
                        class="h-3 rounded-full transition-all {{ $i === 0 ? 'w-8 bg-gold' : 'w-3 bg-white/50' }}"></button>
            @endforeach
        </div>
    </section>
@endsection

@section('fullwidth')

{{-- ========== ACCESOS RÁPIDOS ========== --}}
<section class="relative z-10 -mt-20 px-4">
    <div class="mx-auto grid max-w-6xl gap-5 md:grid-cols-3">
        <a href="{{ route('menu', $location) }}" data-reveal style="--reveal-delay:0s"
           class="group rounded-2xl bg-white p-7 shadow-xl shadow-stone-900/10 ring-1 ring-stone-200 transition hover:-translate-y-1.5 hover:shadow-2xl">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-800 group-hover:text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v7a3 3 0 003 3v6M7 4v6M10 4v7a3 3 0 01-3 3M17 20V4c-2.500 1.500-3 4.500-3 7h3"/></svg>
            </span>
            <h2 class="mt-4 font-display text-2xl font-bold text-brand-800">Nuestro menú</h2>
            <p class="mt-1 text-stone-600">Platos, bebidas y postres con sus precios, organizados por categoría.</p>
            <span class="mt-4 inline-block font-semibold text-brand-700">Ver menú &rarr;</span>
        </a>

        @if ($hasPedidos)
            <a href="{{ route('pedidos.create', $location) }}" data-reveal style="--reveal-delay:.12s"
               class="group rounded-2xl bg-white p-7 shadow-xl shadow-stone-900/10 ring-1 ring-stone-200 transition hover:-translate-y-1.5 hover:shadow-2xl">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-800 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 8h12l1 12H5L6 8zM9 8a3 3 0 016 0"/></svg>
                </span>
                <h2 class="mt-4 font-display text-2xl font-bold text-brand-800">Pedidos para retirar</h2>
                <p class="mt-1 text-stone-600">Arma tu pedido y envíalo por WhatsApp. Sin delivery: lo recoges en el local.</p>
                <span class="mt-4 inline-block font-semibold text-brand-700">Hacer pedido &rarr;</span>
            </a>
        @endif

        @if ($hasReservas)
            <a href="{{ route('reservas.create', $location) }}" data-reveal style="--reveal-delay:.24s"
               class="group rounded-2xl bg-white p-7 shadow-xl shadow-stone-900/10 ring-1 ring-stone-200 transition hover:-translate-y-1.5 hover:shadow-2xl">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-800 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3.500" y="5" width="17" height="15" rx="2"/><path stroke-linecap="round" d="M3.500 10h17M8 3v4M16 3v4"/></svg>
                </span>
                <h2 class="mt-4 font-display text-2xl font-bold text-brand-800">Reserva el local</h2>
                <p class="mt-1 text-stone-600">Cumpleaños, reuniones y celebraciones. Pide tu fecha por WhatsApp.</p>
                <span class="mt-4 inline-block font-semibold text-brand-700">Reservar &rarr;</span>
            </a>
        @endif
    </div>
</section>

{{-- ========== HISTORIA ========== --}}
<section class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-24 lg:grid-cols-2">
    <div data-reveal="left">
        <p class="text-sm font-bold uppercase tracking-[0.3em] text-brand-600">Nuestra historia</p>
        <h2 class="mt-3 font-display text-4xl font-bold leading-tight text-brand-800 sm:text-5xl">
            Compartir en un ambiente <span class="italic text-brand-600">acogedor</span>
        </h2>
        <p class="mt-6 text-lg text-stone-600">{{ config('lelys.history') }}</p>
        <p class="mt-4 text-stone-600">{{ $info['story'] ?? '' }}</p>

        <ul class="mt-8 flex flex-wrap gap-3">
            @foreach ($info['highlights'] ?? [] as $item)
                <li class="rounded-full border border-brand-200 bg-white px-4 py-2 text-sm font-semibold text-brand-700 shadow-sm">{{ $item }}</li>
            @endforeach
        </ul>
    </div>

    <div class="relative mx-auto h-[28rem] w-full max-w-md sm:h-[34rem]" data-reveal="right">
        <img src="{{ asset('images/'.$galleryDir.'/'.$storyImages[0][0].'.jpg') }}" alt="{{ $storyImages[0][1] }}" loading="lazy"
             class="absolute left-0 top-0 h-[78%] w-[72%] rounded-2xl object-cover shadow-2xl ring-4 ring-white">
        <img src="{{ asset('images/'.$galleryDir.'/'.$storyImages[1][0].'.jpg') }}" alt="{{ $storyImages[1][1] }}" loading="lazy"
             class="absolute bottom-0 right-0 h-[58%] w-[56%] rounded-2xl object-cover shadow-2xl ring-4 ring-white">
        <span class="absolute -right-2 top-6 rotate-6 rounded-xl bg-gold px-4 py-2 font-display text-lg font-bold text-stone-900 shadow-lg">Chorizos y Pinchos</span>
    </div>
</section>

{{-- ========== CINTA ========== --}}
<div class="marquee overflow-hidden bg-gold py-4 text-stone-900">
    <div class="marquee-track font-display text-2xl font-bold italic">
        @for ($i = 0; $i < 2; $i++)
            <span class="flex shrink-0 items-center gap-8 pr-8">
                <span>Chorizos</span><span>&#10022;</span><span>Pinchos</span><span>&#10022;</span><span>Ambiente acogedor</span><span>&#10022;</span><span>Pedidos para retirar</span><span>&#10022;</span><span>Eventos y celebraciones</span><span>&#10022;</span>
            </span>
        @endfor
    </div>
</div>

{{-- ========== SABORES ========== --}}
<section class="bg-ink py-24 text-white">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-gold">Sabores de la casa</p>
            <h2 class="mt-3 font-display text-4xl font-bold sm:text-5xl">Platos que se comparten</h2>
            <p class="mt-4 text-stone-300">Carnes, chorizos, plátano maduro, desayunos típicos y bebidas bien frías.</p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @foreach ($flavors as $i => [$file, $label])
                <figure data-reveal style="--reveal-delay: {{ $i * 0.12 }}s" class="group relative overflow-hidden rounded-2xl">
                    <img src="{{ asset('images/'.$galleryDir.'/'.$file.'.jpg') }}" alt="{{ $label }}" loading="lazy"
                         class="aspect-[3/4] w-full object-cover transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-linear-to-t from-black/80 via-transparent to-transparent"></div>
                    <figcaption class="absolute bottom-0 p-5 font-display text-xl font-semibold">{{ $label }}</figcaption>
                </figure>
            @endforeach
        </div>

        <div class="mt-12 text-center" data-reveal>
            <a href="{{ route('menu', $location) }}"
               class="inline-block rounded-full bg-gold px-8 py-3.5 font-bold text-stone-900 transition hover:-translate-y-0.5 hover:brightness-110">
                Ver el menú completo
            </a>
        </div>
    </div>
</section>

{{-- ========== GALERÍA ========== --}}
<section class="mx-auto max-w-6xl px-4 py-24" id="galeria">
    <div class="text-center" data-reveal>
        <p class="text-sm font-bold uppercase tracking-[0.3em] text-brand-600">Galería</p>
        <h2 class="mt-3 font-display text-4xl font-bold text-brand-800 sm:text-5xl">Conoce el lugar</h2>
        @if (! empty($info['photos_are_reference']))
            <p class="mx-auto mt-4 max-w-xl rounded-xl border border-amber-300 bg-amber-50 px-4 py-2 text-sm text-amber-900">
                Fotografías de referencia del restaurante. Pronto agregaremos las de {{ $location->name }}.
            </p>
        @endif
    </div>

    <div class="mt-8 flex flex-wrap justify-center gap-2" data-reveal>
        <button type="button" data-filter="all" class="rounded-full border border-brand-800 bg-brand-800 px-4 py-2 text-sm font-semibold text-white transition">Todo</button>
        @foreach ($categories as $key => $label)
            <button type="button" data-filter="{{ $key }}" class="rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 transition hover:border-brand-800">{{ $label }}</button>
        @endforeach
    </div>

    <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($photos as $photo)
            <a href="{{ asset('images/'.$galleryDir.'/'.$photo['file'].'.jpg') }}" data-lightbox="galeria" data-caption="{{ $photo['alt'] }}" data-cat="{{ $photo['cat'] }}"
               data-reveal class="group relative block overflow-hidden rounded-xl bg-stone-200">
                <img src="{{ asset('images/'.$galleryDir.'/'.$photo['file'].'.jpg') }}" alt="{{ $photo['alt'] }}" loading="lazy"
                     class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-110">
                <span class="absolute inset-0 flex items-end bg-linear-to-t from-black/70 via-transparent to-transparent p-3 text-xs font-semibold text-white opacity-0 transition group-hover:opacity-100">
                    {{ $categories[$photo['cat']] }}
                </span>
            </a>
        @endforeach
    </div>
</section>

{{-- ========== EVENTOS ========== --}}
@if ($hasEventos)
<section class="bg-brand-900 py-20 text-white">
    <div class="mx-auto max-w-6xl px-4">
        <div class="flex flex-wrap items-end justify-between gap-4" data-reveal>
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.3em] text-gold">Agenda</p>
                <h2 class="mt-3 font-display text-4xl font-bold sm:text-5xl">Próximos eventos</h2>
            </div>
            <a href="{{ route('eventos.index', $location) }}" class="font-semibold text-gold underline-offset-4 hover:underline">Ver todos &rarr;</a>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @forelse ($events as $i => $event)
                <article data-reveal style="--reveal-delay: {{ $i * 0.12 }}s"
                         class="flex gap-5 rounded-2xl bg-white/10 p-5 ring-1 ring-white/15 transition hover:-translate-y-1 hover:bg-white/15">
                    <div class="flex h-20 w-20 shrink-0 flex-col items-center justify-center rounded-xl bg-gold text-stone-900">
                        <span class="font-display text-3xl font-bold leading-none">{{ $event->starts_at->format('d') }}</span>
                        <span class="text-xs font-bold uppercase">{{ $event->starts_at->locale('es')->translatedFormat('M') }}</span>
                    </div>
                    <div>
                        <h3 class="font-display text-xl font-semibold">{{ $event->title }}</h3>
                        <p class="mt-1 text-sm text-white/70">{{ $event->starts_at->locale('es')->translatedFormat('l, h:i A') }}</p>
                    </div>
                </article>
            @empty
                <p class="text-white/70 md:col-span-3">Pronto publicaremos los próximos eventos de {{ $location->name }}.</p>
            @endforelse
        </div>
    </div>
</section>
@endif

{{-- ========== UBICACIÓN Y CONTACTO ========== --}}
<section class="mx-auto max-w-6xl px-4 py-24" id="contacto">
    <div class="grid overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-stone-200 lg:grid-cols-2" data-reveal>
        <div class="p-8 sm:p-12">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-brand-600">Encuéntranos</p>
            <h2 class="mt-3 font-display text-4xl font-bold text-brand-800">LELYS {{ $location->name }}</h2>

            <ul class="mt-8 space-y-4 text-stone-700">
                <li class="flex gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.200 7-11.500A7 7 0 005 9.500C5 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/></svg>
                    <span>{{ $info['address_note'] ?? $location->address }}</span>
                </li>
                @if (! empty($info['phone']))
                    <li class="flex gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h4l2 5-2.500 1.500a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>
                        <a href="tel:+504{{ preg_replace('/\D/', '', $info['phone']) }}" class="hover:text-brand-700">{{ $info['phone'] }}</a>
                    </li>
                @endif
                @if (! empty($info['email']))
                    <li class="flex gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/></svg>
                        <a href="mailto:{{ $info['email'] }}" class="break-all hover:text-brand-700">{{ $info['email'] }}</a>
                    </li>
                @endif
                @if (! empty($info['facebook']))
                    <li class="flex gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>
                        <span>Redes: {{ $info['facebook'] }}</span>
                    </li>
                @endif
            </ul>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                   class="rounded-full bg-brand-800 px-6 py-3 font-bold text-white transition hover:-translate-y-0.5 hover:bg-brand-900">
                    Ver ubicación en Google Maps
                </a>
                @if (! empty($info['whatsapp']))
                    <a href="{{ $location->whatsappUrl('Hola LELYS '.$location->name.', quisiera hacer una consulta.') }}" target="_blank" rel="noopener"
                       class="rounded-full bg-green-600 px-6 py-3 font-bold text-white transition hover:-translate-y-0.5 hover:bg-green-700">
                        Escribir por WhatsApp
                    </a>
                @endif
            </div>
        </div>

        <div class="relative min-h-72 bg-stone-200">
            <img src="{{ asset('images/'.$heroDir.'/'.($slides[1] ?? $slides[0]).'.jpg') }}" alt="Ambiente de LELYS {{ $location->name }}" loading="lazy"
                 class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-brand-900/30"></div>
        </div>
    </div>
</section>

{{-- ========== MAPA DE LA LOCALIDAD ========== --}}
@if ($mapsEmbedUrl)
    <section class="mx-auto max-w-6xl px-4 pb-24" id="mapa">
        <div data-reveal>
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-brand-600">Ubicación</p>
            <h2 class="mt-3 font-display text-4xl font-bold text-brand-800">Así llegas a LELYS {{ $location->name }}</h2>
            <p class="mt-2 text-stone-600">{{ $info['address_note'] ?? $location->address }}</p>
        </div>
        <div class="mt-8 overflow-hidden rounded-3xl bg-stone-200 shadow-xl ring-1 ring-stone-200" data-reveal>
            <iframe src="{{ $mapsEmbedUrl }}" title="Mapa de LELYS {{ $location->name }}" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" allowfullscreen
                    class="block h-96 w-full border-0 sm:h-[28rem]"></iframe>
        </div>
        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
           class="mt-6 inline-block rounded-full bg-brand-800 px-6 py-3 font-bold text-white transition hover:-translate-y-0.5 hover:bg-brand-900">
            Abrir en Google Maps
        </a>
    </section>
@endif

@endsection