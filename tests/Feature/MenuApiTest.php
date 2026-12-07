<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Database\Seeders\MenuItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_menu_list_and_single_item(): void
    {
        $this->seed(MenuItemSeeder::class);

        $this->getJson('/api/menus')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'key', 'title', 'stand', 'price_num', 'stock', 'category'],
                ],
            ]);

        $menu = MenuItem::firstOrFail();

        $this->getJson("/api/menus/{$menu->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $menu->id)
            ->assertJsonPath('data.title', $menu->title);

        $this->getJson('/api/menus/999999')
            ->assertStatus(404);
    }

    public function test_api_crud_and_validation_status_codes(): void
    {
        // Validation error: empty input -> 422
        $this->postJson('/api/menus', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'stand', 'price_num', 'stock', 'category']);

        // Validation error: title > 100 chars -> 422
        $this->postJson('/api/menus', [
            'title' => str_repeat('A', 101),
            'stand' => 'Stand 01',
            'price_num' => 10000,
            'stock' => 5,
            'category' => 'makanan-berat',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title']);

        // Valid POST -> 201
        $createResponse = $this->postJson('/api/menus', [
            'title' => 'Bakso Malang',
            'stand' => 'Kantin Bakso - Stand 05',
            'price_num' => 14000,
            'stock' => 25,
            'category' => 'makanan-berat',
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.title', 'Bakso Malang');

        $id = $createResponse->json('data.id');

        // Valid PUT -> 200
        $this->putJson("/api/menus/{$id}", [
            'title' => 'Bakso Malang Jumbo',
            'stand' => 'Kantin Bakso - Stand 05',
            'price_num' => 18000,
            'stock' => 15,
            'category' => 'makanan-berat',
        ])
            ->assertStatus(200)
            ->assertJsonPath('data.title', 'Bakso Malang Jumbo')
            ->assertJsonPath('data.price_num', 18000);

        // DELETE -> 200
        $this->deleteJson("/api/menus/{$id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Menu berhasil dihapus.');

        $this->assertDatabaseMissing('menu_items', ['id' => $id]);
    }
}
