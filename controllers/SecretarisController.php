<?php

declare(strict_types=1);

class SecretarisController
{
    private FamilieModel $familieModel;
    private ContributieModel $contributieModel;

    public function __construct(FamilieModel $familieModel, ContributieModel $contributieModel)
    {
        $this->familieModel = $familieModel;
        $this->contributieModel = $contributieModel;
    }

    public function toonFamilies(): void
    {
        $familie_tabel = $this->familieModel->haalEenFamilieOp();

        $families = [];

        foreach ($familie_tabel as $rij) {
            $familie_id = $rij["familie_id"];

            if (!isset($families[$familie_id])) {
                $families[$familie_id] = [
                    "familie_id" => $rij["familie_id"],
                    "adres" => $rij["adres"],
                    "leden" => []
                ];
            }

            if ($rij["familielid_id"] != null) {
                $families[$familie_id]["leden"][] = $rij;
            }
        }

        $boekjaren = $this->contributieModel->haalAlleBoekjarenOp();

        if (isset($_GET["boekjaar"])) {
            $geselecteerd = $_GET["boekjaar"];
        } else {
            $geselecteerd = "";
        }

        require __DIR__ . "/../views/SecretarisDashboard.php";
    }

    public function berekeningContributie(): void
    {
        $contributie_totaal = 0;
        $basisbedrag = (float)$rij["basisbedrag"];
        $korting = (float)$rij["korting"];
        $contributie = $basisbedrag * (1 - $korting / 100);
        $contributie_totaal += $contributie;

        require __DIR__ . "/../views/SecretarisDashboard.php";
    }
}
