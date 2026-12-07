<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Support\WhatsAppMessageBuilder;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function create(Location $location)
    {
        return view('pedidos.create', ['menu' => $location->menuByCategory()]);
    }

    public function store(Request $request, Location $location)
    {
        $data = $request->validate([
            'customer' => ['required', 'string', 'max:100'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:20'],
            'notes' => ['nullable', 'string', 'max:300'],
        ], [
            'customer.required' => 'Escribe tu nombre.',
            'items.*.integer' => 'Las cantidades deben ser números enteros.',
            'items.*.max' => 'La cantidad máxima por plato es 20.',
        ]);

        $quantities = collect($data['items'])
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn ($quantity) => $quantity > 0);

        $dishes = $location->availableDishes()
            ->whereIn('dishes.id', $quantities->keys())
            ->whereNotNull('dish_location.price')
            ->get();

        $items = $dishes->map(fn ($dish) => [
            'name' => $dish->name,
            'quantity' => $quantities[$dish->id],
            'price' => $dish->pivot->price,
        ])->all();

        if (empty($items)) {
            return back()
                ->withInput()
                ->withErrors(['items' => 'Selecciona al menos un plato.']);
        }

        $message = WhatsAppMessageBuilder::order(
            $location->name,
            $data['customer'],
            $items,
            $data['notes'] ?? null
        );

        return redirect()->away($location->whatsappUrl($message));
    }
}