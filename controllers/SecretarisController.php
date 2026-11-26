<?php

declare(strict_types=1);

class SecretarisController
{
    private FamilieModel $familieModel;
    private FamilielidModel $familielidModel;
    private ContributieModel $contributieModel;
    private BoekjaarModel $boekjaarModel;

    public function __construct(FamilieModel $familieModel, FamilielidModel $familielidModel, ContributieModel $contributieModel, BoekjaarModel $boekjaarModel)
    {
        $this->familieModel = $familieModel;
        $this->familielidModel = $familielidModel;
        $this->contributieModel = $contributieModel;
        $this->boekjaarModel = $boekjaarModel;
    }

    public function toonDashboard(): void
    {
        $contributies = $this->contributieModel->haalAlleOp();
        $boekjaren = $this->boekjaarModel->haalAlleOp();
        $geselecteerdJaar = $this->geselecteerdJaar();
        $families = $this->familieModel->haalAlleOp();
        $familieleden = $this->familielidModel->haalAlleOp();
        $contributieFamilie = $this->contributieFamilie();

        require __DIR__ . "/../views/DashboardSecretaris.php";
    }

    private function geselecteerdJaar(): ?int
    {
        if (!isset($_GET["boekjaar"]) || $_GET["boekjaar"] === "") {
            return null;
        }

        $gekozenJaar = (int) $_GET["boekjaar"];
        return $gekozenJaar;
    }

    private function contributieFamilie(): array
    {
        $familieleden = $this->familielidModel->haalAlleOp();

        $contributieFamilie = [];

        foreach ($familieleden as $lid) {
            $familie = $lid->getFamilie();
            $contributie = $lid->getContributie();
            $boekjaar = $contributie->getBoekjaar()->getJaar();
            $familie_id = $lid->getFamilie()->getId();

            if ($contributieFamilie[$familie_id][$boekjaar]) {
                $contributieFamilie[$familie_id][$boekjaar] = [
                    "id" => $familie_id,
                    "adres" => $familie->getAdres(),
                    "boekjaar" => $lid->getContributie()->getBoekjaar()->getJaar(),
                    "aantal_leden" => 0,
                    "totale_contributie" => 0.00
                ];
            }
            $contributieFamilie[$familie_id][$boekjaar]["aantal_leden"]++;
            $contributieFamilie[$familie_id][$boekjaar]["totale_contributie"]+= $contributie->getNettoBedrag();
        }
        return $contributieFamilie;
    }
}
