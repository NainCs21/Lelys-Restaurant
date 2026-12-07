<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UbicacionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_santa_lucia_muestra_su_mapa_y_su_enlace_a_google_maps(): void
    {
        $this->get('/santa-lucia')
            ->assertOk()
            ->assertSee('Mapa de LELYS Santa Lucía')
            ->assertSee('14.1166388,-87.1124533', false)
            ->assertSee('0x8f6fa4eff5b0d90d:0x664d8eca89d09cf3', false)
            ->assertSee('Abrir en Google Maps')
            ->assertDontSee('0x8f6f95daf601b6ff');
    }

    public function test_ojojona_muestra_su_mapa_y_su_enlace_a_google_maps(): void
    {
        $this->get('/ojojona')
            ->assertOk()
            ->assertSee('Mapa de LELYS Ojojona')
            ->assertSee('0x8f6f95daf601b6ff:0xfdfa227b313c2584', false)
            ->assertSee('Abrir en Google Maps')
            ->assertDontSee('0x8f6fa4eff5b0d90d');
    }

    public function test_el_mapa_aparece_una_sola_vez_y_al_final_de_la_pagina(): void
    {
        $html = $this->get('/ojojona')->getContent();

        $this->assertSame(1, substr_count($html, '<iframe'));
        $this->assertGreaterThan(strpos($html, 'id="contacto"'), strpos($html, '<iframe'));
    }
}