<?php

namespace App\Models;

class CanteenApp
{
    public function __construct(
        private string $appName = 'TapEat',
        private string $tagline = 'Smart Campus Canteen',
        private string $canteenLocation = 'Kantin Utama UMM',
        private string $statusSystem = 'active'
    ) {
    }

    public static function current(): self
    {
        return new self();
    }

    public function getAppName(): string
    {
        return $this->appName;
    }

    public function getTagline(): string
    {
        return $this->tagline;
    }

    public function getCanteenLocation(): string
    {
        return $this->canteenLocation;
    }

    public function getStatusSystem(): string
    {
        return $this->statusSystem;
    }
}
