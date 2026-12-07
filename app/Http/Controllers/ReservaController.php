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

    public const MAX_PEOPLE = 800;

    public function create(Location $location)
    {
        return view('reservas.create', ['eventTypes' => self::EVENT_TYPES]);
    }

    public function store(Request $request, Location $location)
    {
        $data = $request->validate([
            'customer' => ['required', 'string', 'max:100', 'regex:/^[\pL][\pL\s.\'’-]*$/u'],
            'date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
                'before_or_equal:'.now()->addYear()->toDateString(),
            ],
            'time' => ['required', 'date_format:H:i'],
            'people' => ['required', 'integer', 'min:1', 'max:'.self::MAX_PEOPLE],
            'event_type' => ['required', Rule::in(self::EVENT_TYPES)],
            'notes' => ['nullable', 'string', 'max:300'],
        ], [
            'customer.required' => 'Escribe tu nombre.',
            'customer.regex' => 'El nombre solo puede tener letras y espacios, sin números.',
            'date.required' => 'Elige la fecha del evento.',
            'date.date_format' => 'La fecha no es válida.',
            'date.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'date.before_or_equal' => 'La fecha no puede ser mayor a un año desde hoy.',
            'time.required' => 'Elige la hora.',
            'time.date_format' => 'La hora no es válida.',
            'people.required' => 'Indica la cantidad de personas.',
            'people.integer' => 'La cantidad de personas debe ser un número entero.',
            'people.min' => 'Debe ser al menos 1 persona.',
            'people.max' => 'El máximo es '.self::MAX_PEOPLE.' personas.',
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