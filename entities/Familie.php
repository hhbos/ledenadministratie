<?php

declare(strict_types=1);

class Familie
{
    private int $id;
    private string $adres;

    public function __construct(int $id, string $adres)
    {
        $this->id = $id;
        $this->adres = trim($adres);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAdres(): string
    {
        return $this->adres;
    }

    public function setAdres(string $nieuwAdres): void
    {
        $this->adres = trim($nieuwAdres);
    }
}