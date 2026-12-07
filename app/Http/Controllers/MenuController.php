<?php

namespace App\Http\Controllers;

use App\Models\CanteenApp;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
     * Menyimpan menu baru ke database (CREATE).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'stand' => ['required', 'string', 'max:255'],
            'price_num' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'in:makanan-berat,camilan,minuman'],
            'img' => ['nullable', 'string', 'max:255'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $baseKey = Str::slug($validated['title']);
        $key = $baseKey ?: 'menu';
        $counter = 1;
        while (MenuItem::where('key', $key)->exists()) {
            $key = $baseKey . '-' . $counter++;
        }

        MenuItem::create([
            'key' => $key,
            'title' => $validated['title'],
            'stand' => $validated['stand'],
            'price_num' => (int) $validated['price_num'],
            'stock' => (int) $validated['stock'],
            'category' => $validated['category'],
            'img' => $validated['img'] ?: 'Assets/images/nasiGoreng.jpg',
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
     * Memperbarui data menu di database (UPDATE).
     */
    public function update(Request $request, MenuItem $menu): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'stand' => ['required', 'string', 'max:255'],
            'price_num' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'in:makanan-berat,camilan,minuman'],
            'img' => ['nullable', 'string', 'max:255'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $menu->update([
            'title' => $validated['title'],
            'stand' => $validated['stand'],
            'price_num' => (int) $validated['price_num'],
            'stock' => (int) $validated['stock'],
            'category' => $validated['category'],
            'img' => $validated['img'] ?: $menu->img,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Menghapus menu dari database (DELETE).
     */
    public function destroy(MenuItem $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus dari database!');
    }
}
