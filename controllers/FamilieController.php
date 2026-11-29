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

        $familieId = filter_input(INPUT_POST, "familie_id", FILTER_VALIDATE_INT, ["options" => ["min_range => 1"]]);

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
            $familie = new Familie(0, $familieAdres);
            $this->familieModel->toevoegen($familie);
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
