<?php

namespace App\Http\Controllers;

use App\Models\CanteenApp;
use App\Models\MenuItem;
use Illuminate\View\View;

class CanteenController extends Controller
{
    /**
     * Menampilkan halaman utama katalog menu TapEat dari database.
     */
    public function index(): View
    {
        $app = CanteenApp::current();
        $menuItems = MenuItem::all();
        $menuDatabase = MenuItem::toDatabaseMap($menuItems);

        return view('canteen.index', [
            'app' => $app,
            'menuItems' => $menuItems,
            'menuDatabase' => $menuDatabase,
        ]);
    }

    /**
     * Menampilkan detail satu item menu berdasarkan key dari database.
     */
    public function show(string $key): View
    {
        $app = CanteenApp::current();
        $item = MenuItem::where('key', $key)->firstOrFail();

        return view('canteen.detail', [
            'app' => $app,
            'item' => $item,
        ]);
    }
}
