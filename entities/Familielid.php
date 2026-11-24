<?php

declare(strict_types=1);

class Familielid
{
    private int $id;
    private string $voornaam;
    private string $achternaam;
    private string $geboortedatum;
    private Familie $familie;
    private SoortLid $soortLid;
    private Contributie $contributie;

    public function __construct(
        int $id,
        string $voornaam,
        string $achternaam,
        string $geboortedatum,
        Familie $familie,
        SoortLid $soortLid,
        Contributie $contributie
    ) {
        $this->id = $id;
        $this->voornaam = trim($voornaam);
        $this->achternaam = trim($achternaam);
        $this->geboortedatum = $geboortedatum;
        $this->familie = $familie;
        $this->soortLid = $soortLid;
        $this->contributie = $contributie;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getVoornaam(): string
    {
        return $this->voornaam;
    }

    public function setVoornaam(string $nieuweVoornaam): void
    {
        $this->voornaam = trim($nieuweVoornaam);
    }

    public function getAchternaam(): string
    {
        return $this->achternaam;
    }

    public function setAchternaam(string $nieuweAchternaam): void
    {
        $this->achternaam = trim($nieuweAchternaam);
    }

    public function getGeboortedatum(): string
    {
        return $this->geboortedatum;
    }

    public function getFamilie(): Familie
    {
        return $this->familie;
    }

    public function getSoortLid(): SoortLid
    {
        return $this->soortLid;
    }

    public function getContributie(): Contributie
    {
        return $this->contributie;
    }
}
