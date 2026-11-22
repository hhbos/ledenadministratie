<?php

declare(strict_types=1);

class SoortLid {
    private int $id;
    private string $omschrijving;

    public function __construct(int $id, string $omschrijving)
    {
        $this->id = $id;
        $this->omschrijving = $omschrijving;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getOmschrijving(): string {
        return $this->omschrijving;
    }
}