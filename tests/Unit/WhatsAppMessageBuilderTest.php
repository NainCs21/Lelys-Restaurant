<?php

namespace Tests\Unit;

use App\Support\WhatsAppMessageBuilder;
use PHPUnit\Framework\TestCase;

class WhatsAppMessageBuilderTest extends TestCase
{
    public function test_calcula_el_total_del_pedido(): void
    {
        $items = [
            ['name' => 'Baleadas', 'quantity' => 2, 'price' => 40],
            ['name' => 'Limonada', 'quantity' => 1, 'price' => 35],
        ];

        $this->assertSame(115.0, (float) WhatsAppMessageBuilder::total($items));
    }

    public function test_el_mensaje_de_pedido_incluye_los_datos_y_el_aviso_sin_delivery(): void
    {
        $items = [
            ['name' => 'Baleadas', 'quantity' => 2, 'price' => 40],
        ];

        $message = WhatsAppMessageBuilder::order('Ojojona', 'Maria', $items, 'Sin cebolla');

        $this->assertStringContainsString('Pedido LELYS - Ojojona', $message);
        $this->assertStringContainsString('Cliente: Maria', $message);
        $this->assertStringContainsString('2 x Baleadas', $message);
        $this->assertStringContainsString('Total: L 80.00', $message);
        $this->assertStringContainsString('sin delivery', $message);
        $this->assertStringContainsString('Notas: Sin cebolla', $message);
    }

    public function test_el_mensaje_de_reserva_incluye_fecha_hora_y_personas(): void
    {
        $message = WhatsAppMessageBuilder::reservation('Santa Lucía', 'Carlos', '2026-12-20', '18:00', 30, 'Cumpleaños');

        $this->assertStringContainsString('Reserva de local LELYS - Santa Lucía', $message);
        $this->assertStringContainsString('Fecha: 2026-12-20', $message);
        $this->assertStringContainsString('Hora: 18:00', $message);
        $this->assertStringContainsString('Personas: 30', $message);
        $this->assertStringContainsString('Tipo de evento: Cumpleaños', $message);
    }
}