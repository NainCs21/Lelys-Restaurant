<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Support\WhatsAppMessageBuilder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservaController extends Controller
{
    public const EVENT_TYPES = [
        'Cumpleaños',
        'Boda',
        'Graduación',
        'Reunión de empresa',
        'Reunión familiar',
        'Otro',
    ];

    public function create(Location $location)
    {
        return view('reservas.create', ['eventTypes' => self::EVENT_TYPES]);
    }

    public function store(Request $request, Location $location)
    {
        $data = $request->validate([
            'customer' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'people' => ['required', 'integer', 'min:1', 'max:500'],
            'event_type' => ['required', Rule::in(self::EVENT_TYPES)],
            'notes' => ['nullable', 'string', 'max:300'],
        ], [
            'customer.required' => 'Escribe tu nombre.',
            'date.required' => 'Elige la fecha del evento.',
            'date.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'time.required' => 'Elige la hora.',
            'time.date_format' => 'La hora no es válida.',
            'people.required' => 'Indica la cantidad de personas.',
            'people.min' => 'Debe ser al menos 1 persona.',
            'people.max' => 'El máximo es 500 personas.',
            'event_type.required' => 'Elige el tipo de evento.',
            'event_type.in' => 'El tipo de evento no es válido.',
        ]);

        $message = WhatsAppMessageBuilder::reservation(
            $location->name,
            $data['customer'],
            $data['date'],
            $data['time'],
            (int) $data['people'],
            $data['event_type'],
            $data['notes'] ?? null
        );

        return redirect()->away($location->whatsappUrl($message));
    }
}