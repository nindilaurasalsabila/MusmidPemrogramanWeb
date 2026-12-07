<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Database\Seeders\MenuItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CanteenMvcTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_seeded_menu_from_database(): void
    {
        $this->seed(MenuItemSeeder::class);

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
        $this->seed(MenuItemSeeder::class);

        $this->get('/menu/nasi-goreng')
            ->assertStatus(200)
            ->assertSee('Nasi Goreng Ayam')
            ->assertSee('Rp 12.000');

        $this->get('/menu/nonexistent')
            ->assertStatus(404);
    }

    public function test_menu_crud_flow(): void
    {
        // CREATE
        $this->post('/menus', [
            'title' => 'Soto Ayam Lamongan',
            'stand' => 'Kantin Pak Budi - Stand 04',
            'price_num' => 13000,
            'stock' => 12,
            'category' => 'makanan-berat',
            'img' => 'Assets/images/nasiGoreng.jpg',
            'is_available' => '1',
        ])->assertRedirect('/menus');

        $this->assertDatabaseHas('menu_items', [
            'key' => 'soto-ayam-lamongan',
            'title' => 'Soto Ayam Lamongan',
            'price_num' => 13000,
        ]);

        // READ
        $this->get('/menus')
            ->assertStatus(200)
            ->assertSee('Soto Ayam Lamongan');

        $menu = MenuItem::where('key', 'soto-ayam-lamongan')->firstOrFail();

        // UPDATE
        $this->put("/menus/{$menu->id}", [
            'title' => 'Soto Ayam Spesial',
            'stand' => 'Kantin Pak Budi - Stand 04',
            'price_num' => 16000,
            'stock' => 8,
            'category' => 'makanan-berat',
            'img' => 'Assets/images/nasiGoreng.jpg',
            'is_available' => '1',
        ])->assertRedirect('/menus');

        $this->assertDatabaseHas('menu_items', [
            'id' => $menu->id,
            'title' => 'Soto Ayam Spesial',
            'price_num' => 16000,
        ]);

        // DELETE
        $this->delete("/menus/{$menu->id}")
            ->assertRedirect('/menus');

        $this->assertDatabaseMissing('menu_items', [
            'id' => $menu->id,
        ]);
    }
}
