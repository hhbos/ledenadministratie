<?php

declare(strict_types=1);

class Contributie
{
    private int $id;
    private float $basisbedrag;
    private float $korting;
    private Boekjaar $boekjaar;
    private SoortLid $soortLid;

    public function __construct(int $id, float $basisbedrag, float $korting, Boekjaar $boekjaar, SoortLid $soortLid)
    {
        $this->id = $id;
        $this->basisbedrag = $basisbedrag;
        $this->korting = $korting;
        $this->boekjaar = $boekjaar;
        $this->soortLid = $soortLid;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getBasisbedrag(): float
    {
        return $this->basisbedrag;
    }

    public function setBasisbedrag(float $nieuwBasisbedrag): void {
        $this->basisbedrag = $nieuwBasisbedrag;
    }

    public function getKorting(): float
    {
        return $this->korting;
    }

    public function setKorting(float $nieuweKorting): void {
        $this->korting = $nieuweKorting;
    }

    public function getBoekjaar(): Boekjaar
    {
        return $this->boekjaar;
    }

    public function getSoortLid(): SoortLid
    {
        return $this->soortLid;
    }

    public function getNettoBedrag(): float {
        return $this->basisbedrag * (1 - ($this->korting / 100));
    }
}