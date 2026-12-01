<?php

declare(strict_types=1);

class FamilieController
{
    private FamilieModel $familieModel;

    public function __construct(FamilieModel $familieModel)
    {
        $this->familieModel = $familieModel;
    }

    public function verwijderFamilie(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode.");
            return;
        }

        $familieId = filter_input(INPUT_POST, "familieId", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if (!$familieId) {
            $this->toonFout(400, "familie is niet gevonden.");
            return;
        }

        try {
            $this->familieModel->verwijder($familieId);
            header("Location: index.php?actie=secretarisDashboard");
            exit;
        } catch (PDOException) {
            $this->toonFout(500, "Familie verwijderen niet gelukt.");
        }
    }


    public function familieWijzigen(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode.");
            return;
        }

        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        if (!$id) {
            $this->toonFout(400, "familie niet gevonden.");
            return;
        }

        $adres = trim((string) ($_POST["adres"] ?? ""));

        if ($adres === "") {
            $this->toonFout(400, "Vul alle verplichte velden in.");
            return;
        }

        $this->familieModel->wijzig($id, $adres);

        header("Location: index.php?actie=secretarisDashboard");
        exit;
    }

    public function familieToevoegen(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode");
            return;
        }

        if (isset($_POST["adres"])) {
            $familieAdres = trim((string) $_POST["adres"]);
        } else {
            $familieAdres = "";
        }

        if ($familieAdres === "") {
            $this->toonFout(400, "Adres is verplicht");
            return;
        }

        try {
            $this->familieModel->toevoegen($familieAdres);
            header("Location: index.php?actie=secretarisDashboard");
            exit;
        } catch (PDOException) {
            $this->toonFout(500, "Familie toevoegen niet gelukt.");
        }
    }

    private function toonFout(int $statusCode, string $melding): void
    {
        http_response_code($statusCode);
        echo htmlspecialchars($melding, ENT_QUOTES, "UTF-8");
        exit;
    }
}
