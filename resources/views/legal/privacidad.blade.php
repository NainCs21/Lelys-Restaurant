@extends('layouts.site')

@section('title', 'Privacidad | LELYS '.$location->name)

@section('content')
    <h1 class="font-display text-4xl font-bold text-brand-800">Privacidad</h1>

    <div class="mt-6 space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 text-stone-700">
        <section>
            <h2 class="font-display text-xl font-semibold text-brand-800">Pedidos y reservas</h2>
            <p class="mt-1">Los datos que escribes en los formularios de pedido y de reserva (nombre, teléfono, fecha y notas) solo se usan para armar el mensaje de WhatsApp. El sitio no los guarda.</p>
        </section>
        <section>
            <h2 class="font-display text-xl font-semibold text-brand-800">Cuenta de cliente</h2>
            <p class="mt-1">Si creas una cuenta, guardamos tu nombre, tu correo y tu contraseña cifrada para que puedas iniciar sesión. No compartimos estos datos con terceros.</p>
        </section>
        <section>
            <h2 class="font-display text-xl font-semibold text-brand-800">WhatsApp</h2>
            <p class="mt-1">Al enviar un mensaje por WhatsApp, la conversación se rige por las políticas de WhatsApp.</p>
        </section>
        <section>
            <h2 class="font-display text-xl font-semibold text-brand-800">Contacto</h2>
            <p class="mt-1">Para consultas sobre tus datos escribe a {{ config('lelys.locations.'.$location->slug.'.email') }}.</p>
        </section>
    </div>
@endsection