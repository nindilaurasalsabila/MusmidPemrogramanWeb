<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    protected $fillable = [
        'key',
        'title',
        'stand',
        'price_num',
        'stock',
        'category',
        'img',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price_num' => 'integer',
            'stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    /**
     * Membuat key unik berbasis slug dari judul menu.
     */
    public static function generateUniqueKey(string $title): string
    {
        $baseKey = Str::slug($title) ?: 'menu';
        $key = $baseKey;
        $counter = 1;

        while (self::where('key', $key)->exists()) {
            $key = $baseKey . '-' . $counter++;
        }

        return $key;
    }

    /**
     * Mengubah koleksi object MenuItem menjadi array asosiatif keyed by menu key.
     *
     * @param  iterable<int, self>  $items
     * @return array<string, array<string, mixed>>
     */
    public static function toDatabaseMap(iterable $items): array
    {
        $map = [];
        foreach ($items as $item) {
            $map[$item->getKeyValue()] = $item->toCartArray();
        }

        return $map;
    }

    public function getKeyValue(): string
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
        return (int) $this->price_num;
    }

    public function getStock(): int
    {
        return (int) $this->stock;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getImg(): string
    {
        return $this->img;
    }

    public function getImageUrl(): string
    {
        if (str_starts_with($this->img, 'Assets/') || str_starts_with($this->img, 'http')) {
            return asset($this->img);
        }

        return asset('storage/' . ltrim($this->img, '/'));
    }

    /**
     * Menghapus file gambar yang diupload di public disk (bukan asset bawaan).
     */
    public function deleteStoredImageIfOwned(): void
    {
        if ($this->img && !str_starts_with($this->img, 'Assets/') && !str_starts_with($this->img, 'http')) {
            Storage::disk('public')->delete($this->img);
        }
    }

    public function isAvailable(): bool
    {
        return (bool) $this->is_available && $this->getStock() > 0;
    }

    public function getFormattedPrice(): string
    {
        return 'Rp ' . number_format($this->getPriceNum(), 0, ',', '.');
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

        if ($this->getStock() < 5) {
            return 'low';
        }

        return 'available';
    }

    public function toCartArray(): array
    {
        return [
            'key' => $this->key,
            'title' => $this->title,
            'stand' => $this->stand,
            'priceNum' => $this->getPriceNum(),
            'price' => $this->getFormattedPrice(),
            'stock' => $this->getStock(),
            'category' => $this->category,
            'img' => $this->img,
            'isAvailable' => $this->isAvailable(),
        ];
    }
}
