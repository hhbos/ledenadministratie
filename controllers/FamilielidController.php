<?php

declare(strict_types=1);

class FamilielidController
{
    private FamilielidModel $familielidModel;

    public function __construct(FamilielidModel $familielidModel)
    {
        $this->familielidModel = $familielidModel;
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
        $geboortedatum_input = trim((string) ($_POST["geboortedatum"] ?? ""));

        if (
            $voornaam === "" ||
            $achternaam === "" ||
            !$adres ||
            $geboortedatum_input == ""
        ) {
            $this->toonFout(400, "Vul alle verplichte velden in.");
            return;
        }

        $geboortedatum = new DateTime($geboortedatum_input);
        $vandaag = new DateTime("now");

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

        $this->familielidModel->toevoegen($voornaam, $achternaam, $geboortedatum_input, $soortLid, $adres);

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