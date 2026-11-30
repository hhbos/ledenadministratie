<?php

declare(strict_types=1);

class FamilielidController
{
    private FamilielidModel $familielidModel;

    public function __construct(FamilielidModel $familielidModel)
    {
        $this->familielidModel = $familielidModel;
    }

    public function lidWijzigen(): void {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode.");
            return;
        }

        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if (!$id) {
            $this->toonFout(400, "familielid niet gevonden.");
            return;
        }

        $voornaam = trim((string) ($_POST["voornaam"] ?? ""));
        $achternaam = trim((string) ($_POST["achternaam"] ?? ""));
        $adres = filter_input(INPUT_POST, "familie_id", FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1]
        ]);
        $geboortedatumInput = trim((string) ($_POST["geboortedatum"] ?? ""));

                if (
            $voornaam === "" ||
            $achternaam === "" ||
            !$adres ||
            $geboortedatumInput == ""
        ) {
            $this->toonFout(400, "Vul alle verplichte velden in.");
            return;
        }

        $geboortedatum = new DateTime($geboortedatumInput);
        $vandaag = new DateTime("now");

        if ($geboortedatum > $vandaag) {
            $this->toonFout(400, "Vul een geldige geboortedatum in.");
        }

        $leeftijd = $vandaag->diff($geboortedatum)->y;

        if ($leeftijd < 8) {
            $soortLid = 1;
        } elseif ($leeftijd >= 8 && $leeftijd <= 12) {
            $soortLid = 2;
        } elseif ($leeftijd >= 13 && $leeftijd <= 17) {
            $soortLid = 3;
        } elseif ($leeftijd >= 18 && $leeftijd <= 50) {
            $soortLid = 4;
        } else {
            $soortLid = 5;
        }

        $this->familielidModel->wijzig($id, $voornaam, $achternaam, $geboortedatumInput, $soortLid, $adres);

        header("Location: index.php?actie=secretarisDashboard");
        exit;
    }

    public function verwijderLid(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode.");
            return;
        }

        $id = filter_input(INPUT_POST, "lidIdVerwijderen", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if (!$id) {
            $this->toonFout(400, "familie niet gevonden.");
            return;
        }

        try {
            $this->familielidModel->verwijder($id);
            header("Location: index.php?actie=secretarisDashboard");
            exit;
        } catch (PDOException) {
            $this->toonFout(500, "Familie verwijderen niet gelukt.");
        }
    }

    public function lidToevoegen(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode");
            return;
        }

        $voornaam = trim((string) ($_POST["voornaam"] ?? ""));
        $achternaam = trim((string) ($_POST["achternaam"] ?? ""));
        $adres = filter_input(INPUT_POST, "familie_id", FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1]
        ]);
        $geboortedatumInput = trim((string) ($_POST["geboortedatum"] ?? ""));

        if (
            $voornaam === "" ||
            $achternaam === "" ||
            !$adres ||
            $geboortedatumInput == ""
        ) {
            $this->toonFout(400, "Vul alle verplichte velden in.");
            return;
        }

        $geboortedatum = new DateTime($geboortedatumInput);
        $vandaag = new DateTime("now");

        if ($geboortedatum > $vandaag) {
            $this->toonFout(400, "Vul een geldige geboortedatum in.");
        }

        $leeftijd = $vandaag->diff($geboortedatum)->y;

        if ($leeftijd < 8) {
            $soortLid = 1;
        } elseif ($leeftijd >= 8 && $leeftijd <= 12) {
            $soortLid = 2;
        } elseif ($leeftijd >= 13 && $leeftijd <= 17) {
            $soortLid = 3;
        } elseif ($leeftijd >= 18 && $leeftijd <= 50) {
            $soortLid = 4;
        } else {
            $soortLid = 5;
        }

        $this->familielidModel->toevoegen($voornaam, $achternaam, $geboortedatumInput, $soortLid, $adres);

        header("Location: index.php?actie=secretarisDashboard");
        exit;
    }

    private function toonFout(int $statusCode, string $melding): void
    {
        http_response_code($statusCode);
        echo htmlspecialchars($melding, ENT_QUOTES, "UTF-8");
        exit;
    }
}
