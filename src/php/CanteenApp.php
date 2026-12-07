<?php

/**
 * Class CanteenApp
 * Merepresentasikan informasi profil aplikasi TapEat menggunakan konsep OOP PHP.
 */
class CanteenApp
{
    private string $appName;
    private string $tagline;
    private string $canteenLocation;
    private string $statusSystem;

    public function __construct(
        string $appName,
        string $tagline,
        string $canteenLocation,
        string $statusSystem = 'active'
    ) {
        $this->appName = $appName;
        $this->tagline = $tagline;
        $this->canteenLocation = $canteenLocation;
        $this->statusSystem = $statusSystem;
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

    public function getProfile(): string
    {
        return $this->appName . ' - ' . $this->tagline . ' (' . $this->canteenLocation . ')';
    }
}
