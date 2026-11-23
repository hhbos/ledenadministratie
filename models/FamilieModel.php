<?php

declare(strict_types=1);

class FamilieModel
{
    private PDO $verbinding;

    public function __construct(PDO $verbinding)
    {
        $this->verbinding = $verbinding;
    }

    public function toevoegen(string $adres): void
    {
        $sql = "INSERT INTO familie (adres) values (:adres);";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindParam(":adres", $adres, PDO::PARAM_STR);
        $stmt->execute();
    }

    public function haalAlleOp(): array
    {
        $sql = "SELECT * FROM familie;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute();

        $families = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $rij) {
            $families[(int) $rij["id"]] = new Familie(
                id: (int) $rij["id"],
                adres: (string) $rij["adres"]
            );
        }
        return $families;
    }

    public function wijzig(Familie $familie): void
    {
        $sql = "UPDATE familie SET adres = :adres WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $familie->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":adres", $familie->getAdres(), PDO::PARAM_STR);
        $stmt->execute();
    }

    public function verwijder(Familie $familie): void
    {
        $sql = "DELETE FROM familie WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $familie->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }
}
