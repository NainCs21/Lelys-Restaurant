<?php

namespace App\Support;

class WhatsAppMessageBuilder
{
    public static function total(array $items): float
    {
        $total = 0;

        foreach ($items as $item) {
            $total += $item['quantity'] * $item['price'];
        }

        return $total;
    }

    public static function order(string $locationName, string $customer, array $items, ?string $notes = null): string
    {
        $lines = [
            "*Pedido LELYS - {$locationName}*",
            "Cliente: {$customer}",
            '',
            'Detalle:',
        ];

        foreach ($items as $item) {
            $subtotal = $item['quantity'] * $item['price'];
            $lines[] = "- {$item['quantity']} x {$item['name']} (L ".number_format($item['price'], 2)." c/u) = L ".number_format($subtotal, 2);
        }

        $lines[] = '';
        $lines[] = 'Total: L '.number_format(self::total($items), 2);
        $lines[] = 'Modalidad: recoger en el local (sin delivery)';

        if ($notes) {
            $lines[] = "Notas: {$notes}";
        }

        return implode("\n", $lines);
    }

    public static function reservation(
        string $locationName,
        string $customer,
        string $date,
        string $time,
        int $people,
        string $eventType,
        ?string $notes = null
    ): string {
        $lines = [
            "*Reserva de local LELYS - {$locationName}*",
            "Nombre: {$customer}",
            "Fecha: {$date}",
            "Hora: {$time}",
            "Personas: {$people}",
            "Tipo de evento: {$eventType}",
        ];

        if ($notes) {
            $lines[] = "Notas: {$notes}";
        }

        return implode("\n", $lines);
    }
}