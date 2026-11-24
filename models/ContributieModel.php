<?php

declare(strict_types=1);

class ContributieModel
{
    private PDO $verbinding;

    public function __construct(PDO $verbinding)
    {
        $this->verbinding = $verbinding;
    }

    public function toevoegen(
        float $basisbedrag,
        float $korting,
        int $boekjaar,
        int $soortLid
    ): void {
        $sql = "INSERT INTO contributie (basisbedrag, korting, boekjaar_id, soort_lid_id) 
        VALUES (:basisbedrag, :korting, :boekjaar, :soortlid);";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindParam(":basisbedrag", $basisbedrag, PDO::PARAM_STR);
        $stmt->bindParam(":korting", $korting, PDO::PARAM_STR);
        $stmt->bindParam(":boekjaar", $boekjaar, PDO::PARAM_INT);
        $stmt->bindParam(":soortlid", $soortLid, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function haalAlleOp(): array
    {
        $sql = "SELECT contributie.id,
        contributie.basisbedrag,
        contributie.korting,
        boekjaar.id AS boekjaar_id,
        boekjaar.jaar,
        soort_lid.id AS soort_lid_id,
        soort_lid.omschrijving
        FROM contributie
        JOIN boekjaar ON contributie.boekjaar_id = boekjaar.id
        JOIN soort_lid ON contributie.soort_lid_id = soort_lid.id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute();

        $contributies = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $rij) {
            $boekjaar = new Boekjaar(
                (int) $rij["boekjaar_id"],
                (int) $rij["jaar"]
            );

            $soortLid = new SoortLid(
                (int) $rij["soort_lid_id"],
                (string) $rij["omschrijving"]
            );

            $contributies[(int) $rij["id"]] = new Contributie(
                id: (int) $rij["id"],
                basisbedrag: (float) $rij["basisbedrag"],
                korting: (float) $rij["korting"],
                boekjaar: $boekjaar,
                soortLid: $soortLid
            );
        }
        return $contributies;
    }

    public function wijzig(Contributie $contributie): void {
        $sql = "UPDATE contributie
        SET basisbedrag = :basisbedrag,
        korting = :korting,
        boekjaar_id = :jaar,
        soort_lid_id = :omschrijving
        WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $contributie->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":basisbedrag", $contributie->getBasisbedrag(), PDO::PARAM_STR);
        $stmt->bindValue(":korting", $contributie->getKorting(), PDO::PARAM_STR);
        $stmt->bindValue(":jaar", $contributie->getBoekjaar()->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":omschrijving", $contributie->getSoortLid()->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }

    public function verwijder(Contributie $contributie): void {
        $sql = "DELETE FROM contributie WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $contributie->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }
}