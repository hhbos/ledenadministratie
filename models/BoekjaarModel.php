<?php

declare(strict_types=1);

class BoekjaarModel {
    private PDO $verbinding;

    public function __construct(PDO $verbinding)
    {
        $this->verbinding = $verbinding;
    }

    public function toevoegen(int $jaar): void {
        $sql = "INSERT INTO boekjaar (jaar) VALUES (:jaar);";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindParam(":jaar", $jaar, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function haalAlleOp(): array {
        $sql = "SELECT * FROM boekjaar ORDER BY jaar DESC;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->execute();

        $boekjaren = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $rij) {
            $boekjaren[(int) $rij["id"]] = new Boekjaar(
                id: (int) $rij["id"],
                jaar: (int) $rij["jaar"]
            );
        }
        return $boekjaren;
    }

    public function wijzig(Boekjaar $boekjaar): void {
        $sql = "UPDATE boekjaar SET jaar = :jaar WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $boekjaar->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":jaar", $boekjaar->getJaar(), PDO::PARAM_INT);
        $stmt->execute();
    }

    public function verwijder(Boekjaar $boekjaar): void {
        $sql = "DELETE FROM boekjaar WHERE id = :id;";
        $stmt = $this->verbinding->prepare($sql);
        $stmt->bindValue(":id", $boekjaar->getId(), PDO::PARAM_INT);
        $stmt->execute();
    }
}