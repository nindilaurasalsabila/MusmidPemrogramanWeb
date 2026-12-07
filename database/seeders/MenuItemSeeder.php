<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'key' => 'nasi-goreng',
                'title' => 'Nasi Goreng Ayam',
                'stand' => 'Kantin Ibu Siti - Stand 01',
                'price_num' => 12000,
                'stock' => 15,
                'category' => 'makanan-berat',
                'img' => 'Assets/images/nasiGoreng.jpg',
                'is_available' => true,
            ],
            [
                'key' => 'mie-ayam',
                'title' => 'Mie Ayam Spesial',
                'stand' => 'Kantin Mie Sedap - Stand 02',
                'price_num' => 10000,
                'stock' => 0,
                'category' => 'makanan-berat',
                'img' => 'Assets/images/nasiKuning.jpg',
                'is_available' => false,
            ],
            [
                'key' => 'ayam-geprek',
                'title' => 'Ayam Geprek Sambal Matah',
                'stand' => 'Kantin Mbak Rini - Stand 03',
                'price_num' => 15000,
                'stock' => 20,
                'category' => 'makanan-berat',
                'img' => 'Assets/images/nasiAyamKatsu.jpg',
                'is_available' => true,
            ],
            [
                'key' => 'jus-buah',
                'title' => 'Jus Alpukat / Mangga',
                'stand' => 'Depot Juice Segar - Stand 07',
                'price_num' => 8000,
                'stock' => 30,
                'category' => 'minuman',
                'img' => 'Assets/images/EstehManis.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(['key' => $item['key']], $item);
        }
    }
}
