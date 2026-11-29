<?php

declare(strict_types=1);

class SecretarisController
{
    private FamilieModel $familieModel;
    private FamilielidModel $familielidModel;
    private ContributieModel $contributieModel;
    private BoekjaarModel $boekjaarModel;
    private BoekjaarController $boekjaarController;
    private FamilieController $familieController;
    private FamilielidController $familielidController;

    public function __construct(
        FamilieModel $familieModel,
        FamilielidModel $familielidModel,
        ContributieModel $contributieModel,
        BoekjaarModel $boekjaarModel,
        BoekjaarController $boekjaarController,
        FamilieController $familieController,
        FamilielidController $familielidController
    ) {
        $this->familieModel = $familieModel;
        $this->familielidModel = $familielidModel;
        $this->contributieModel = $contributieModel;
        $this->boekjaarModel = $boekjaarModel;
        $this->boekjaarController = $boekjaarController;
        $this->familieController = $familieController;
        $this->familielidController = $familielidController;
    }

    public function toonDashboard(): void
    {
        $contributies = $this->contributieModel->haalAlleOp();
        $boekjaren = $this->boekjaarModel->haalAlleOp();
        $geselecteerdJaar = $this->boekjaarController->geselecteerdJaar();
        $families = $this->familieModel->haalAlleOp();
        $familieleden = $this->familielidModel->haalAlleOp();
        // $contributieFamilielid = $this->contributieFamilielid();

        require __DIR__ . "/../views/DashboardSecretaris.php";
    }

    public function paginaFamilieToevoegen(): void
    {
        require __DIR__ . "/../views/FamilieToevoegen.php";
    }

    public function paginaLidToevoegen(): void
    {
        $families = $this->familieModel->haalAlleOp();

        require __DIR__ . "/../views/LidToevoegen.php";
    }

    /*     private function contributieFamilielid(): array
    {
        $familieleden = $this->familielidModel->haalAlleOp();

        $contributieFamilielid = [];

        foreach ($familieleden as $lid) {
            $familie = $lid->getFamilie();
            $contributie = $lid->getContributie();
            $boekjaar = $contributie->getBoekjaar()->getJaar();
            $familie_id = $lid->getFamilie()->getId();

            if (!isset($contributieFamilielid[$familie_id][$boekjaar])) {
                $contributieFamilielid[$familie_id][$boekjaar] = [
                    "id" => $familie_id,
                    "adres" => $familie->getAdres(),
                    "boekjaar" => $lid->getContributie()->getBoekjaar()->getJaar(),
                    "aantal_leden" => 0,
                    "totale_contributie" => 0.00,
                    "totale_contributie_familie" => 0.00
                ];
            }
            $contributieFamilielid[$familie_id][$boekjaar]["aantal_leden"]++;
            $contributieFamilielid[$familie_id][$boekjaar]["totale_contributie"] += $contributie->getNettoBedrag();
        }
        return $contributieFamilielid;
    } */
}
