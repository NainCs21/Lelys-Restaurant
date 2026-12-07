<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePedidoRequest;
use App\Models\Location;
use App\Models\Order;
use App\Support\WhatsAppMessageBuilder;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function create(Location $location)
    {
        return view('pedidos.create', ['menu' => $location->menuByCategory()]);
    }

    public function store(StorePedidoRequest $request, Location $location)
    {
        $data = $request->validated();

        $quantities = collect($data['items'])
            ->map(fn ($quantity) => (int) $quantity)
            ->filter(fn ($quantity) => $quantity > 0);

        $dishes = $location->availableDishes()
            ->whereIn('dishes.id', $quantities->keys())
            ->whereNotNull('dish_location.price')
            ->get();

        $items = $dishes->map(fn ($dish) => [
            'dish_id' => $dish->id,
            'name' => $dish->name,
            'quantity' => $quantities[$dish->id],
            'price' => $dish->pivot->price,
        ])->all();

        if (empty($items)) {
            return back()
                ->withInput()
                ->withErrors(['items' => 'Selecciona al menos un plato.']);
        }

        DB::transaction(function () use ($location, $data, $items) {
            $order = Order::create([
                'location_id' => $location->id,
                'customer' => $data['customer'],
                'notes' => $data['notes'] ?? null,
                'total' => collect($items)->sum(fn ($item) => $item['quantity'] * $item['price']),
            ]);

            $order->items()->createMany($items);
        });

        $message = WhatsAppMessageBuilder::order(
            $location->name,
            $data['customer'],
            $items,
            $data['notes'] ?? null
        );

        return redirect()->away($location->whatsappUrl($message));
    }
}