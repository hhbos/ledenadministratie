<?php

declare(strict_types=1);

class SoortLidModel {
    private PDO $verbinding;

    public function __construct(PDO $verbinding) {
        $this->verbinding = $verbinding;
    }

    public function toevoegen(string $omschrijving): void {
        $sql = "INSERT INTO soort_lid (omschrijving) VALUES (:omschrijving);";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindParam(":omschrijving", $omschrijving, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function haalAlleOp(): array {
        $sql = "SELECT * FROM soort_lid;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute();

        $soortLeden = [];
        foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $rij) {
            $soortLeden[(int) $rij["id"]] = new SoortLid(
                id: (int) $rij["id"],
                omschrijving: (string) $rij["omschrijving"]
            );
        }
        return $soortLeden;
    }

    public function wijzig(SoortLid $soortLid): void {
        $sql = "UPDATE soort_lid SET omschrijving = :omschrijving WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $soortLid->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":omschrijving", $soortLid->getOmschrijving(), PDO::PARAM_STR);
        $stmt->execute();
    }

    public function verwijder(SoortLid $soortLid): void {
        $sql = "DELETE FROM soort_lid WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $soortLid->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }
}