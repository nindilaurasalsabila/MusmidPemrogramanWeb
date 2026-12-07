<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\User;
use Database\Seeders\MenuItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MenuApiTest extends TestCase
{
    use RefreshDatabase;

    private function createTestUser(): User
    {
        return User::create([
            'name' => 'User TapEat',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);
    }

    private function obtainJwtToken(): string
    {
        $this->createTestUser();

        $response = $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user'])
            ->assertJsonPath('token_type', 'bearer');

        return (string) $response->json('access_token');
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->createTestUser();

        // Wrong password
        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401);

        // Unknown email
        $this->postJson('/api/login', [
            'email' => 'missing@example.com',
            'password' => 'password',
        ])->assertStatus(401);
    }

    public function test_protected_api_rejects_missing_or_invalid_token(): void
    {
        // No token -> 401 Unauthenticated.
        $this->getJson('/api/menus')
            ->assertStatus(401)
            ->assertJsonPath('message', 'Unauthenticated.');

        // Invalid token -> 401 Token is invalid.
        $this->withHeader('Authorization', 'Bearer invalidtoken')
            ->getJson('/api/menus')
            ->assertStatus(401)
            ->assertJsonPath('message', 'Token is invalid.');
    }

    public function test_authenticated_api_returns_menu_list_and_single_item(): void
    {
        $this->seed(MenuItemSeeder::class);
        $token = $this->obtainJwtToken();

        $this->withToken($token)
            ->getJson('/api/menus')
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'key', 'title', 'stand', 'price_num', 'stock', 'category'],
                ],
            ]);

        $menu = MenuItem::firstOrFail();

        $this->withToken($token)
            ->getJson("/api/menus/{$menu->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $menu->id)
            ->assertJsonPath('data.title', $menu->title);

        $this->withToken($token)
            ->getJson('/api/menus/999999')
            ->assertStatus(404);
    }

    public function test_authenticated_api_crud_and_validation_status_codes(): void
    {
        Storage::fake('public');
        $token = $this->obtainJwtToken();

        // Validation error: empty input (includes image required) -> 422
        $this->withToken($token)
            ->postJson('/api/menus', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'stand', 'price_num', 'stock', 'category', 'image']);

        // Validation error: non-image file (PDF) -> 422
        $this->withToken($token)
            ->post('/api/menus', [
                'title' => 'Bakso Malang',
                'stand' => 'Stand 05',
                'price_num' => 14000,
                'stock' => 10,
                'category' => 'makanan-berat',
                'image' => UploadedFile::fake()->create('menu.pdf', 500, 'application/pdf'),
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image']);

        // Validation error: oversized image (> 2048 KB) -> 422
        $this->withToken($token)
            ->post('/api/menus', [
                'title' => 'Bakso Malang',
                'stand' => 'Stand 05',
                'price_num' => 14000,
                'stock' => 10,
                'category' => 'makanan-berat',
                'image' => UploadedFile::fake()->create('large.jpg', 3072, 'image/jpeg'),
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image']);

        // Valid POST with image upload -> 201
        $createResponse = $this->withToken($token)
            ->post('/api/menus', [
                'title' => 'Bakso Malang',
                'stand' => 'Kantin Bakso - Stand 05',
                'price_num' => 14000,
                'stock' => 25,
                'category' => 'makanan-berat',
                'image' => UploadedFile::fake()->create('bakso.jpg', 500, 'image/jpeg'),
            ], ['Accept' => 'application/json']);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.title', 'Bakso Malang');

        $id = $createResponse->json('data.id');
        $storedPath = $createResponse->json('data.img');
        Storage::disk('public')->assertExists($storedPath);

        // Valid PUT -> 200
        $this->withToken($token)
            ->putJson("/api/menus/{$id}", [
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
        $this->withToken($token)
            ->deleteJson("/api/menus/{$id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Menu berhasil dihapus.');

        $this->assertDatabaseMissing('menu_items', ['id' => $id]);
        Storage::disk('public')->assertMissing($storedPath);
    }
}
