<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;

class MenuApiController extends Controller
{
    /**
     * GET /api/menus — Mengambil semua data menu (200).
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => MenuItem::all(),
        ], 200);
    }

    /**
     * POST /api/menus — Membuat data menu baru dengan validasi (201 / 422).
     */
    public function store(MenuRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $menu = MenuItem::create([
            'key' => MenuItem::generateUniqueKey($validated['title']),
            'title' => $validated['title'],
            'stand' => $validated['stand'],
            'price_num' => (int) $validated['price_num'],
            'stock' => (int) $validated['stock'],
            'category' => $validated['category'],
            'img' => $validated['img'] ?? 'Assets/images/nasiGoreng.jpg',
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : true,
        ]);

        return response()->json([
            'message' => 'Berhasil',
            'data' => $menu,
        ], 201);
    }

    /**
     * GET /api/menus/{menu} — Mengambil detail menu berdasarkan ID (200 / 404).
     */
    public function show(MenuItem $menu): JsonResponse
    {
        return response()->json([
            'data' => $menu,
        ], 200);
    }

    /**
     * PUT/PATCH /api/menus/{menu} — Memperbarui data menu (200 / 422 / 404).
     */
    public function update(MenuRequest $request, MenuItem $menu): JsonResponse
    {
        $validated = $request->validated();

        $menu->update([
            'title' => $validated['title'],
            'stand' => $validated['stand'],
            'price_num' => (int) $validated['price_num'],
            'stock' => (int) $validated['stock'],
            'category' => $validated['category'],
            'img' => $validated['img'] ?? $menu->img,
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : $menu->is_available,
        ]);

        return response()->json([
            'message' => 'Menu berhasil diperbarui.',
            'data' => $menu->fresh(),
        ], 200);
    }

    /**
     * DELETE /api/menus/{menu} — Menghapus data menu (200 / 404).
     */
    public function destroy(MenuItem $menu): JsonResponse
    {
        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus.',
        ], 200);
    }
}
