<?php

require_once __DIR__ . '/CanteenApp.php';
require_once __DIR__ . '/MenuItem.php';

// Instansiasi Object Aplikasi TapEat
$app = new CanteenApp(
    'TapEat',
    'Smart Campus Canteen',
    'Kantin Utama UMM',
    'active'
);

// Instansiasi Array of MenuItem Objects (OOP PHP Data Source)
$menuItems = [
    new MenuItem(
        'nasi-goreng',
        'Nasi Goreng Ayam',
        'Kantin Ibu Siti - Stand 01',
        12000,
        15,
        'makanan-berat',
        'Assets/images/nasiGoreng.jpg',
        true
    ),
    new MenuItem(
        'mie-ayam',
        'Mie Ayam Spesial',
        'Kantin Mie Sedap - Stand 02',
        10000,
        0,
        'makanan-berat',
        'Assets/images/nasiKuning.jpg',
        false
    ),
    new MenuItem(
        'ayam-geprek',
        'Ayam Geprek Sambal Matah',
        'Kantin Mbak Rini - Stand 03',
        15000,
        20,
        'makanan-berat',
        'Assets/images/nasiAyamKatsu.jpg',
        true
    ),
    new MenuItem(
        'jus-buah',
        'Jus Alpukat / Mangga',
        'Depot Juice Segar - Stand 07',
        8000,
        30,
        'minuman',
        'Assets/images/EstehManis.jpg',
        true
    ),
];

// Mapping data object ke array asosiatif untuk kebutuhan keranjang di sisi klien (JS)
$menuDatabase = [];
foreach ($menuItems as $item) {
    $menuDatabase[$item->getKey()] = $item->toArray();
}
