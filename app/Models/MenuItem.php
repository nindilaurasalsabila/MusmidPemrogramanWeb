<?php

namespace App\Models;

class MenuItem
{
    public function __construct(
        private string $key,
        private string $title,
        private string $stand,
        private int $priceNum,
        private int $stock,
        private string $category,
        private string $img,
        private bool $isAvailable = true
    ) {
    }

    /**
     * Mengambil seluruh data menu kantin.
     *
     * @return array<int, self>
     */
    public static function all(): array
    {
        return [
            new self(
                'nasi-goreng',
                'Nasi Goreng Ayam',
                'Kantin Ibu Siti - Stand 01',
                12000,
                15,
                'makanan-berat',
                'Assets/images/nasiGoreng.jpg',
                true
            ),
            new self(
                'mie-ayam',
                'Mie Ayam Spesial',
                'Kantin Mie Sedap - Stand 02',
                10000,
                0,
                'makanan-berat',
                'Assets/images/nasiKuning.jpg',
                false
            ),
            new self(
                'ayam-geprek',
                'Ayam Geprek Sambal Matah',
                'Kantin Mbak Rini - Stand 03',
                15000,
                20,
                'makanan-berat',
                'Assets/images/nasiAyamKatsu.jpg',
                true
            ),
            new self(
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
    }

    /**
     * Mencari satu item menu berdasarkan key.
     */
    public static function findByKey(string $key): ?self
    {
        foreach (self::all() as $item) {
            if ($item->key === $key) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Mengubah daftar object MenuItem menjadi array asosiatif keyed by menu key.
     *
     * @param  array<int, self>  $items
     * @return array<string, array<string, mixed>>
     */
    public static function toDatabaseMap(array $items): array
    {
        $map = [];
        foreach ($items as $item) {
            $map[$item->getKey()] = $item->toArray();
        }

        return $map;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStand(): string
    {
        return $this->stand;
    }

    public function getPriceNum(): int
    {
        return $this->priceNum;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getImg(): string
    {
        return $this->img;
    }

    public function isAvailable(): bool
    {
        return $this->isAvailable && $this->stock > 0;
    }

    public function getFormattedPrice(): string
    {
        return 'Rp ' . number_format($this->priceNum, 0, ',', '.');
    }

    public function getCategoryLabel(): string
    {
        return strtoupper(str_replace('-', ' ', $this->category));
    }

    public function getStockStatus(): string
    {
        if (!$this->isAvailable()) {
            return 'out';
        }

        if ($this->stock < 5) {
            return 'low';
        }

        return 'available';
    }

    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'title' => $this->title,
            'stand' => $this->stand,
            'priceNum' => $this->priceNum,
            'price' => $this->getFormattedPrice(),
            'stock' => $this->stock,
            'category' => $this->category,
            'img' => $this->img,
            'isAvailable' => $this->isAvailable(),
        ];
    }
}
