<?php

/**
 * Class MenuItem
 * Merepresentasikan data dan perilaku setiap item menu kantin pada TapEat.
 */
class MenuItem
{
    private string $key;
    private string $title;
    private string $stand;
    private int $priceNum;
    private int $stock;
    private string $category;
    private string $img;
    private bool $isAvailable;

    public function __construct(
        string $key,
        string $title,
        string $stand,
        int $priceNum,
        int $stock,
        string $category,
        string $img,
        bool $isAvailable = true
    ) {
        $this->key = $key;
        $this->title = $title;
        $this->stand = $stand;
        $this->priceNum = $priceNum;
        $this->stock = $stock;
        $this->category = $category;
        $this->img = $img;
        $this->isAvailable = $isAvailable;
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

    public function renderStockBadge(): string
    {
        if (!$this->isAvailable || $this->stock <= 0) {
            return '<span class="stock" style="background:#fee2e2; color:#dc2626;">Stok Habis</span>';
        }

        if ($this->stock < 5) {
            return '<span class="stock" style="background:#fef3c7; color:#d97706;">Stok Menipis (' . $this->stock . ')</span>';
        }

        return '<span class="stock">Stok: ' . $this->stock . '</span>';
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

    public function renderCard(): string
    {
        $safeKey = htmlspecialchars($this->key, ENT_QUOTES, 'UTF-8');
        $safeTitle = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');
        $safeLowerTitle = htmlspecialchars(strtolower($this->title), ENT_QUOTES, 'UTF-8');
        $safeStand = htmlspecialchars($this->stand, ENT_QUOTES, 'UTF-8');
        $safeCategory = htmlspecialchars($this->category, ENT_QUOTES, 'UTF-8');
        $safeCategoryLabel = htmlspecialchars($this->getCategoryLabel(), ENT_QUOTES, 'UTF-8');
        $safeImg = htmlspecialchars($this->img, ENT_QUOTES, 'UTF-8');
        $formattedPrice = htmlspecialchars($this->getFormattedPrice(), ENT_QUOTES, 'UTF-8');
        $stockBadge = $this->renderStockBadge();

        $disabledAttr = $this->isAvailable() ? '' : ' disabled style="opacity:0.55; cursor:not-allowed;"';
        $buttonText = $this->isAvailable() ? '+ Keranjang' : 'Stok Habis';

        return <<<HTML
                <article class="food-card" data-name="{$safeLowerTitle}" data-category="{$safeCategory}">
                    <div class="food-image">
                        <img src="{$safeImg}" alt="{$safeTitle}">
                        <span class="food-badge">{$safeCategoryLabel}</span>
                    </div>
                    <div class="food-details">
                        <h4>{$safeTitle}</h4>
                        <div class="stand-name">{$safeStand}</div>
                        <div class="food-pricing">
                            <span class="price">{$formattedPrice}</span>
                            {$stockBadge}
                        </div>
                    </div>
                    <div class="food-actions">
                        <a href="src/html/detailMakanan.html?menu={$safeKey}" class="btn-detail">Detail</a>
                        <button type="button" class="btn-cart" onclick="addToCart('{$safeKey}')"{$disabledAttr}>{$buttonText}</button>
                    </div>
                </article>
HTML;
    }
}
