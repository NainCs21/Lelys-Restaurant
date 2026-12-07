<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservaRequest;
use App\Models\Location;
use App\Models\Reservation;
use App\Support\WhatsAppMessageBuilder;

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

    public const MAX_PEOPLE = 900;

    public function create(Location $location)
    {
        return view('reservas.create', ['eventTypes' => self::EVENT_TYPES]);
    }

    public function store(StoreReservaRequest $request, Location $location)
    {
        $data = $request->validated();

        Reservation::create([
            'location_id' => $location->id,
            'customer' => $data['customer'],
            'date' => $data['date'],
            'time' => $data['time'],
            'people' => (int) $data['people'],
            'event_type' => $data['event_type'],
            'notes' => $data['notes'] ?? null,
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