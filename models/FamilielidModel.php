<?php

declare(strict_types=1);

class FamilielidModel
{
    private PDO $verbinding;

    public function __construct(PDO $verbinding)
    {
        $this->verbinding = $verbinding;
    }

    public function toevoegen(
        string $voornaam,
        string $achternaam,
        string $geboortedatum,
        int $soortLid,
        int $familie
    ): void {
        $sql = "INSERT INTO familielid (voornaam, achternaam, geboortedatum, soort_lid_id, familie_id)
        VALUES (:voornaam, :achternaam, :geboortedatum, :soort_lid_id, :familie_id);";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute([":voornaam" => $voornaam, ":achternaam" => $achternaam, ":geboortedatum" => $geboortedatum, ":soort_lid_id" => $soortLid, ":familie_id" => $familie]);
    }

    public function haalLidOp(int $id): ?Familielid
    {
        foreach ($this->haalAlleOp() as $lid) {
            if ($lid->getId() === $id) {
                return $lid;
            }
        }
        return null;
    }

    public function haalAlleOp(): array
    {
        $sql = "SELECT familielid.id, familielid.voornaam, familielid.achternaam, familielid.geboortedatum,
        soort_lid.id AS soort_lid_id, soort_lid.omschrijving,
        familie.id AS familie_id, familie.adres,
        boekjaar.id AS boekjaar_id, boekjaar.jaar,
        contributie.id AS contributie_id, contributie.basisbedrag, contributie.korting
        FROM familielid
        JOIN soort_lid ON familielid.soort_lid_id = soort_lid.id
        JOIN familie ON familielid.familie_id = familie.id
        JOIN contributie ON contributie.soort_lid_id = soort_lid.id
        JOIN boekjaar ON contributie.boekjaar_id = boekjaar.id;";

        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute();

        $familieleden = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $rij) {
            $soortLid = new SoortLid(
                id: (int) $rij["soort_lid_id"],
                omschrijving: (string) $rij["omschrijving"]
            );

            $familie = new Familie(
                id: (int) $rij["familie_id"],
                adres: (string) $rij["adres"]
            );

            $boekjaar = new Boekjaar(
                id: (int) $rij["boekjaar_id"],
                jaar: (int) $rij["jaar"]
            );

            $contributie = new Contributie(
                id: (int) $rij["contributie_id"],
                basisbedrag: (float) $rij["basisbedrag"],
                korting: (float) $rij["korting"],
                boekjaar: $boekjaar,
                soortLid: $soortLid
            );

            $sleutel = (int) $rij["id"] . "-" . (int) $rij["jaar"];

            $familieleden[$sleutel] = new Familielid(
                id: (int) $rij["id"],
                voornaam: (string) $rij["voornaam"],
                achternaam: (string) $rij["achternaam"],
                geboortedatum: (string) $rij["geboortedatum"],
                soortLid: $soortLid,
                familie: $familie,
                contributie: $contributie
            );
        }
        return $familieleden;
    }

    public function wijzig(int $id, string $voornaam, string $achternaam, string $geboortedatum, int $soortLid, int $familieId): void
    {
        $sql = "UPDATE familielid SET voornaam = :voornaam, achternaam = :achternaam,
            geboortedatum = :geboortedatum, soort_lid_id = :soort_lid_id, familie_id = :familie_id WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute([":id" => $id, ":voornaam" => $voornaam, ":achternaam" => $achternaam, ":geboortedatum" => $geboortedatum, ":soort_lid_id" => $soortLid, ":familie_id" => $familieId]);
    }

    public function verwijder(int $id): void
    {
        $sql = "DELETE FROM familielid WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute([":id" => $id]);
    }
}
