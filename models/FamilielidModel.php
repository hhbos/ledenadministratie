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
        $sql = "INSERT INTO familielid
        (voornaam, achternaam, geboortedatum, soort_lid_id, familie_id)
        VALUES (:voornaam, :achternaam, :geboortedatum, :soort_lid_id, :familie_id);";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindParam(":voornaam", $voornaam, PDO::PARAM_STR);
        $stmt->bindParam(":achternaam", $achternaam, PDO::PARAM_STR);
        $stmt->bindParam(":geboortedatum", $geboortedatum, PDO::PARAM_STR);
        $stmt->bindParam(":soort_lid_id", $soortLid, PDO::PARAM_INT);
        $stmt->bindParam(":familie_id", $familie, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function haalAlleOp(): array
    {
        $sql = "SELECT familielid.id,
        familielid.voornaam,
        familielid.achternaam,
        familielid.geboortedatum,
        soort_lid.id AS soort_lid_id,
        soort_lid.omschrijving,
        familie.id AS familie_id,
        familie.adres,
        boekjaar.id AS boekjaar_id,
        boekjaar.jaar,
        contributie.id AS contributie_id,
        contributie.basisbedrag,
        contributie.korting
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
    
    public function wijzig(Familielid $familielid): void
    {
        $sql = "UPDATE familielid SET
            voornaam = :voornaam,
            achternaam = :achternaam,
            geboortedatum = :geboortedatum,
            soort_lid_id = :soort_lid_id,
            familie_id = :familie_id
            WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $familielid->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":voornaam", $familielid->getVoornaam(), PDO::PARAM_STR);
        $stmt->bindValue(":achternaam", $familielid->getAchternaam(), PDO::PARAM_STR);
        $stmt->bindValue(":geboortedatum", $familielid->getGeboortedatum(), PDO::PARAM_STR);
        $stmt->bindValue(":soort_lid_id", $familielid->getSoortLid()->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":familie_id", $familielid->getFamilie()->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }

    public function verwijder(Familielid $familielid): void
    {
        $sql = "DELETE FROM familielid WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $familielid->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }
}