@extends('layouts.site')

@section('title', 'Pedido | LELYS '.$location->name)

@section('content')
    <h1 class="font-display text-4xl font-bold text-brand-800">Hacer pedido en {{ $location->name }}</h1>

    <div class="mt-4 rounded-xl border border-gold bg-white p-4 text-sm text-stone-700">
        <p class="font-semibold text-brand-800">Solo recoger en el local, sin delivery.</p>
        <p class="mt-1">Al enviar, se abre WhatsApp con tu pedido listo para mandar al restaurante.</p>
    </div>
   <div class="mt-4">@include('partials.price-warning')</div>
   <form method="POST" action="{{ route('pedidos.store', $location) }}" class="mt-6 space-y-6">
        @csrf

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <label for="customer" class="block font-semibold text-brand-800">Tu nombre</label>
            <input id="customer" name="customer" type="text" value="{{ old('customer') }}"
                   pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s.'’\-]*" title="Solo letras y espacios, sin números" maxlength="100"
                   oninput="this.value = this.value.replace(/[^\p{L}\s.'’-]/gu, '')"
                   class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2" required>
            @error('customer')
                <p class="mt-1 text-sm text-brand-700">{{ $message }}</p>
            @enderror
        </div>

        @forelse ($menu as $category => $dishes)
            <section class="rounded-xl border border-stone-200 bg-white shadow-sm">
                <h2 class="px-5 py-3 font-display text-xl font-semibold text-brand-800">{{ $category }}</h2>
                <ul class="divide-y divide-stone-100 px-5 pb-3">
                    @foreach ($dishes as $dish)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <div>
                                <p class="font-semibold">{{ $dish->name }}</p>
                                @if ($dish->pivot->price !== null)
                                    <p class="text-sm text-stone-500">L {{ number_format($dish->pivot->price, 2) }}</p>
                                @elseif ($dish->pivot->price_label)
                                    <p class="text-sm text-stone-500">{{ $dish->pivot->price_label }}. Consúltalo por WhatsApp.</p>
                                @else
                                    <p class="text-sm text-stone-500">Solo informativo, no se puede pedir desde aquí.</p>
                                @endif
                            </div>
                            @if ($dish->pivot->price !== null)
                                <input type="number" min="0" max="20"
                                       name="items[{{ $dish->id }}]"
                                       value="{{ old('items.'.$dish->id, 0) }}"
                                       data-price="{{ $dish->pivot->price }}"
                                       class="w-20 rounded-lg border border-stone-300 px-2 py-1 text-center">
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="text-stone-500">No hay platos registrados para esta localidad.</p>
        @endforelse

        @error('items')
            <p class="text-sm text-brand-700">{{ $message }}</p>
        @enderror

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <label for="notes" class="block font-semibold text-brand-800">Notas (opcional)</label>
            <textarea id="notes" name="notes" rows="2"
                      class="mt-2 w-full rounded-lg border border-stone-300 px-3 py-2">{{ old('notes') }}</textarea>
        </div>

        <div class="flex items-center justify-between rounded-xl bg-brand-800 p-5 text-white">
            <p class="text-lg">Total: <span id="total" class="font-bold text-gold">L 0.00</span></p>
            <button type="submit" class="rounded-lg bg-green-700 px-5 py-2 font-semibold hover:bg-green-800">
                Enviar pedido por WhatsApp
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const inputs = document.querySelectorAll('[data-price]');
    const totalEl = document.getElementById('total');

    function updateTotal() {
        let total = 0;
        inputs.forEach(input => {
            total += (parseInt(input.value) || 0) * parseFloat(input.dataset.price);
        });
        totalEl.textContent = 'L ' + total.toFixed(2);
    }

    inputs.forEach(input => input.addEventListener('input', updateTotal));
    updateTotal();
</script>
@endpush