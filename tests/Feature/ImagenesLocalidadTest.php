<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImagenesLocalidadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_todas_las_imagenes_configuradas_existen_en_disco(): void
    {
        foreach (config('lelys.locations') as $slug => $info) {
            $heroDir = $info['hero_dir'] ?? 'hero';
            $galleryDir = $info['gallery_dir'] ?? 'galeria';
            $photos = $info['photos'] ?? config('lelys.photos');

            foreach ($info['hero'] as $name) {
                $this->assertFileExists(public_path("images/{$heroDir}/{$name}.jpg"), "Falta la imagen hero {$name} de {$slug}");
            }

            foreach ($photos as $photo) {
                $this->assertFileExists(public_path("images/{$galleryDir}/{$photo['file']}.jpg"), "Falta la foto {$photo['file']} de {$slug}");
            }

            foreach (array_merge($info['story_images'] ?? [], $info['flavors'] ?? []) as [$file]) {
                $this->assertFileExists(public_path("images/{$galleryDir}/{$file}.jpg"), "Falta la imagen {$file} de {$slug}");
            }
        }
    }

    public function test_santa_lucia_usa_sus_propias_fotos_y_sin_aviso_de_referencia(): void
    {
        $this->get('/santa-lucia')
            ->assertOk()
            ->assertSee('images/santa-lucia/', false)
            ->assertDontSee('images/galeria/', false)
            ->assertDontSee('Fotografías de referencia')
            ->assertDontSee('Salón de eventos');
    }

    public function test_ojojona_conserva_sus_fotos(): void
    {
        $this->get('/ojojona')
            ->assertOk()
            ->assertSee('images/galeria/', false)
            ->assertDontSee('images/santa-lucia/', false);
    }

    public function test_el_menu_de_santa_lucia_muestra_las_diez_paginas_de_la_carta(): void
    {
        $html = $this->get('/santa-lucia/menu')->getContent();

        $this->assertSame(10, substr_count($html, 'data-lightbox="carta"'));
    }
}