<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenuRequest;
use App\Models\CanteenApp;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu dari database (READ).
     */
    public function index(): View
    {
        return view('menus.index', [
            'app' => CanteenApp::current(),
            'menuItems' => MenuItem::latest()->get(),
        ]);
    }

    /**
     * Menampilkan form tambah menu baru (CREATE).
     */
    public function create(): View
    {
        return view('menus.create', [
            'app' => CanteenApp::current(),
        ]);
    }

    /**
     * Menyimpan menu baru dan file gambar ke storage (CREATE).
     */
    public function store(MenuRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $path = $request->file('image')->store('menus', 'public');

        MenuItem::create([
            'key' => MenuItem::generateUniqueKey($validated['title']),
            'title' => $validated['title'],
            'stand' => $validated['stand'],
            'price_num' => (int) $validated['price_num'],
            'stock' => (int) $validated['stock'],
            'category' => $validated['category'],
            'img' => $path,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan ke database!');
    }

    /**
     * Menampilkan form edit menu (UPDATE).
     */
    public function edit(MenuItem $menu): View
    {
        return view('menus.edit', [
            'app' => CanteenApp::current(),
            'menu' => $menu,
        ]);
    }

    /**
     * Memperbarui data menu dan file gambar (jika diunggah) di database (UPDATE).
     */
    public function update(MenuRequest $request, MenuItem $menu): RedirectResponse
    {
        $validated = $request->validated();
        $path = $menu->img;

        if ($request->hasFile('image')) {
            $menu->deleteStoredImageIfOwned();
            $path = $request->file('image')->store('menus', 'public');
        }

        $menu->update([
            'title' => $validated['title'],
            'stand' => $validated['stand'],
            'price_num' => (int) $validated['price_num'],
            'stock' => (int) $validated['stock'],
            'category' => $validated['category'],
            'img' => $path,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Menghapus menu beserta file gambarnya dari storage dan database (DELETE).
     */
    public function destroy(MenuItem $menu): RedirectResponse
    {
        $menu->deleteStoredImageIfOwned();
        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus dari database!');
    }
}
