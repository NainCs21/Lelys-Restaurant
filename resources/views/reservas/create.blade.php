@extends('layouts.site')

@section('title', 'Reservar local | LELYS '.$location->name)

@section('content')
    <h1 class="font-display text-4xl font-bold text-brand-800">Reservar local en {{ $location->name }}</h1>

    <div class="mt-4 rounded-xl border border-gold bg-white p-4 text-sm text-stone-700">
        <p class="font-semibold text-brand-800">La reserva se confirma por WhatsApp.</p>
        <p class="mt-1">Llena los datos y se abrirá WhatsApp con tu solicitud lista para enviar al restaurante.</p>
    </div>

    <form method="POST" action="{{ route('reservas.store', $location) }}"
          class="mt-6 space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        @csrf

        <div>
            <label for="customer" class="block font-semibold text-brand-800">Tu nombre</label>
            <input id="customer" name="customer" type="text" value="{{ old('customer') }}"
                   pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s.'’\-]*" title="Solo letras y espacios, sin números" maxlength="100"
                   oninput="this.value = this.value.replace(/[^\p{L}\s.'’-]/gu, '')"
                   class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
            @error('customer')
                <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div>
                <label for="date" class="block font-semibold text-brand-800">Fecha</label>
                <input id="date" name="date" type="date" value="{{ old('date') }}"
                       min="{{ now()->toDateString() }}" max="{{ now()->addYear()->toDateString() }}"
                       oninput="if (this.value && this.value.split('-')[0].length > 4) this.value = ''"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
                @error('date')
                    <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="time" class="block font-semibold text-brand-800">Hora</label>
                <input id="time" name="time" type="time" value="{{ old('time') }}"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
                @error('time')
                    <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="people" class="block font-semibold text-brand-800">Personas</label>
                <input id="people" name="people" type="number" min="1" max="{{ \App\Http\Controllers\ReservaController::MAX_PEOPLE }}" step="1" inputmode="numeric" value="{{ old('people') }}"
                       oninput="this.value = this.value.replace(/\D/g, '').slice(0, 3); if (Number(this.value) > {{ \App\Http\Controllers\ReservaController::MAX_PEOPLE }}) this.value = {{ \App\Http\Controllers\ReservaController::MAX_PEOPLE }}"
                       class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
                @error('people')
                    <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="event_type" class="block font-semibold text-brand-800">Tipo de evento</label>
            <select id="event_type" name="event_type" class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
                <option value="">Elige una opción</option>
                @foreach ($eventTypes as $type)
                    <option value="{{ $type }}" @selected(old('event_type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('event_type')
                <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="notes" class="block font-semibold text-brand-800">Notas (opcional)</label>
            <textarea id="notes" name="notes" rows="3"
                      class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="rounded-lg bg-green-700 px-5 py-2 font-semibold text-white hover:bg-green-800">
            Enviar solicitud por WhatsApp
        </button>
    </form>
@endsection