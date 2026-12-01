@extends('layouts.site')

@section('title', 'Menú | LELYS '.$location->name)

@section('content')
    <h1 class="font-display text-4xl font-bold text-brand-800">Menú de {{ $location->name }}</h1>

    @if ($location->is_reference)
        <div class="mt-4 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-semibold">Precios de referencia</p>
            <p class="mt-1">
                Este menú es de referencia, basado en el de Santa Lucía. En Ojojona pueden cambiar
                aproximadamente tres platos y los precios. Confirma la información vigente con el restaurante.
            </p>
            <a href="{{ $location->whatsappUrl('Hola LELYS, quiero consultar el menú y los precios vigentes de Ojojona.') }}"
               target="_blank" rel="noopener"
               class="mt-3 inline-block rounded-lg bg-green-700 px-4 py-2 text-white hover:bg-green-800">
                Consultar menú y precios por WhatsApp
            </a>
        </div>
    @endif

    <div class="mt-6 space-y-3">
        @forelse ($menu as $category => $dishes)
            <details class="rounded-xl border border-stone-200 bg-white shadow-sm" open>
                <summary class="cursor-pointer px-5 py-3 font-display text-xl font-semibold text-brand-800">{{ $category }}</summary>
                <ul class="divide-y divide-stone-100 px-5 pb-3">
                    @foreach ($dishes as $dish)
                        <li class="flex items-start justify-between gap-4 py-3">
                            <div>
                                <p class="font-semibold">{{ $dish->name }}</p>
                                @if ($dish->description)
                                    <p class="text-sm text-stone-500">{{ $dish->description }}</p>
                                @endif
                            </div>
                            <span class="whitespace-nowrap font-bold text-brand-700">
                                L {{ number_format($dish->pivot->price, 2) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </details>
        @empty
            <p class="text-stone-500">No hay platos registrados para esta localidad.</p>
        @endforelse
    </div>
@endsection