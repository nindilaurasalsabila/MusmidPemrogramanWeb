<?php

namespace Tests\Feature;

use Tests\TestCase;

class CanteenMvcTest extends TestCase
{
    public function test_home_page_renders_menu_from_mvc(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('TapEat');
        $response->assertSee('Kantin Utama UMM');
        $response->assertSee('Nasi Goreng Ayam');
        $response->assertSee('Mie Ayam Spesial');
        $response->assertSee('Ayam Geprek Sambal Matah');
        $response->assertSee('Jus Alpukat / Mangga');
    }

    public function test_menu_detail_page_renders_and_handles_missing_key(): void
    {
        $this->get('/menu/nasi-goreng')
            ->assertStatus(200)
            ->assertSee('Nasi Goreng Ayam')
            ->assertSee('Rp 12.000');

        $this->get('/menu/nonexistent')
            ->assertStatus(404);
    }
}
