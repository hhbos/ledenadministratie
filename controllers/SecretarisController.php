<?php

declare(strict_types=1);

class SecretarisController
{
    private FamilieModel $familieModel;
    private FamilielidModel $familielidModel;
    private ContributieModel $contributieModel;
    private BoekjaarModel $boekjaarModel;
    private BoekjaarController $boekjaarController;

    public function __construct(
        FamilieModel $familieModel,
        FamilielidModel $familielidModel,
        ContributieModel $contributieModel,
        BoekjaarModel $boekjaarModel,
        BoekjaarController $boekjaarController,
    ) {
        $this->familieModel = $familieModel;
        $this->familielidModel = $familielidModel;
        $this->contributieModel = $contributieModel;
        $this->boekjaarModel = $boekjaarModel;
        $this->boekjaarController = $boekjaarController;
    }

    public function toonDashboard(): void
    {
        $contributies = $this->contributieModel->haalAlleOp();
        $boekjaren = $this->boekjaarModel->haalAlleOp();
        $geselecteerdJaar = $this->boekjaarController->geselecteerdJaar();
        $families = $this->familieModel->haalAlleOp();
        $familieleden = $this->familielidModel->haalAlleOp();

        $ledenPerFamilie = $this->groepeerLedenPerFamilie(
            $families,
            $familieleden,
            $geselecteerdJaar
        );

        require __DIR__ . "/../views/DashboardSecretaris.php";
    }

    private function groepeerLedenPerFamilie(
        array $families,
        array $familieleden,
        ?int $geselecteerdJaar
    ): array {
        $ledenPerFamilie = [];
        foreach ($families as $familie) {
            $ledenPerFamilie[$familie->getId()] = [];
        }

        foreach ($familieleden as $lid) {
            if (
                $geselecteerdJaar !== null &&
                $lid->getContributie()->getBoekjaar()->getJaar() !== $geselecteerdJaar
            ) {
                continue;
            }

            $familieId = $lid->getFamilie()->getId();
            if (isset($ledenPerFamilie[$familieId])) {
                $ledenPerFamilie[$familieId][] = $lid;
            }
        }

        return $ledenPerFamilie;
    }

    public function paginaFamilieToevoegen(): void
    {
        require __DIR__ . "/../views/FamilieToevoegen.php";
    }

    public function paginaFamilieWijzigen(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode.");
            return;
        }

        $familieId = filter_input(INPUT_POST, "familieIdWijzigen", FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1]
        ]);

        if ($familieId === false || $familieId === null) {
            $this->toonFout(400, "Ongeldig lid-ID.");
            return;
        }

        $familie = $this->familieModel->haalFamilieOp($familieId);
        if ($familie === null) {
            $this->toonFout(404, "Familielid niet gevonden.");
            return;
        }
        require __DIR__ . "/../views/FamilieWijzigen.php";
    }

    public function paginaLidToevoegen(): void
    {
        $families = $this->familieModel->haalAlleOp();

        require __DIR__ . "/../views/LidToevoegen.php";
    }

    public function paginaLidWijzigen(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->toonFout(405, "Verkeerde verzoekmethode.");
            return;
        }

        $lidId = filter_input(INPUT_POST, "lidIdWijzigen", FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 1]
        ]);

        if ($lidId === false || $lidId === null) {
            $this->toonFout(400, "Ongeldig lid-ID.");
            return;
        }

        $lid = $this->familielidModel->haalLidOp($lidId);
        if ($lid === null) {
            $this->toonFout(404, "Familielid niet gevonden.");
            return;
        }
        $families = $this->familieModel->haalAlleOp();

        require __DIR__ . "/../views/LidWijzigen.php";
    }

    private function toonFout(int $statusCode, string $melding): void
    {
        http_response_code($statusCode);
        echo htmlspecialchars($melding, ENT_QUOTES, "UTF-8");
        exit;
    }
}
