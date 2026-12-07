@extends('layouts.site')

@section('title', 'Panel de administración | LELYS')

@section('content')
    <h1 class="font-display text-4xl font-bold text-brand-800">Panel de administración</h1>
    <p class="mt-2 text-stone-600">Resumen general del sitio.</p>
    <a href="{{ url('/panel') }}"
       class="mt-4 inline-block rounded-full bg-brand-800 px-6 py-3 font-bold text-white transition hover:bg-brand-700">
        Editar menú
    </a>
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <p class="text-sm text-stone-500">Localidades</p>
            <p class="mt-1 text-3xl font-bold text-brand-800">{{ $locationsCount }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <p class="text-sm text-stone-500">Platos en el menú</p>
            <p class="mt-1 text-3xl font-bold text-brand-800">{{ $dishesCount }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <p class="text-sm text-stone-500">Clientes registrados</p>
            <p class="mt-1 text-3xl font-bold text-brand-800">{{ $clientsCount }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <h2 class="font-display text-xl font-semibold text-brand-800">Platos por localidad</h2>
        <ul class="mt-3 divide-y divide-stone-100">
            @foreach ($locations as $item)
                <li class="flex items-center justify-between py-2">
                    <span>{{ $item->name }}</span>
                    <span class="font-semibold text-brand-700">{{ $item->dishes_count }} platos</span>
                </li>
            @endforeach
        </ul>
    </div>
@endsection