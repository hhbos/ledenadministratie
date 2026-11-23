<?php

declare(strict_types=1);

class Boekjaar {
    private int $id;
    private int $jaar;

    public function __construct(int $id, int $jaar) {
        $this->id = $id;
        $this->jaar = $jaar;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getJaar(): int {
        return $this->jaar;
    }

    public function setJaar(int $nieuwJaar): void {
        $this->jaar = $nieuwJaar;
    }
}