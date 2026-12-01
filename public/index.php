<?php

declare(strict_types=1);

$verbinding = require __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../entities/Boekjaar.php";
require_once __DIR__ . "/../entities/Contributie.php";
require_once __DIR__ . "/../entities/Familie.php";
require_once __DIR__ . "/../entities/Familielid.php";
require_once __DIR__ . "/../entities/SoortLid.php";

require_once __DIR__ . "/../models/BoekjaarModel.php";
require_once __DIR__ . "/../models/ContributieModel.php";
require_once __DIR__ . "/../models/FamilieModel.php";
require_once __DIR__ . "/../models/FamilielidModel.php";
require_once __DIR__ . "/../models/SoortLidModel.php";

require_once __DIR__ . "/../controllers/SecretarisController.php";
require_once __DIR__ . "/../controllers/BoekjaarController.php";
require_once __DIR__ . "/../controllers/FamilieController.php";
require_once __DIR__ . "/../controllers/FamilielidController.php";

$familieModel = new FamilieModel($verbinding);
$familielidModel = new FamilielidModel($verbinding);
$boekjaarModel = new BoekjaarModel($verbinding);
$contributieModel = new ContributieModel($verbinding);
$soortLidModel = new SoortLidModel($verbinding);

$boekjaarController = new BoekjaarController($boekjaarModel);
$familieController = new FamilieController($familieModel);
$familielidController = new FamilielidController($familielidModel);

$secretarisController = new SecretarisController(
    $familieModel,
    $familielidModel,
    $contributieModel,
    $boekjaarModel,
    $boekjaarController
);

if (isset($_POST["actie"]) && $_POST["actie"] !== "") {
    $actie = (string) $_POST["actie"];
} elseif (isset($_GET["actie"]) && $_GET["actie"] !== "") {
    $actie = (string) $_GET["actie"];
} else {
    $actie = "secretarisDashboard";
}

switch ($actie) {
    case "secretarisDashboard":
        $secretarisController->toonDashboard();
        break;
    case "paginaFamilieToevoegen":
        $secretarisController->paginaFamilieToevoegen();
        break;
    case "paginaFamilieWijzigen":
        $secretarisController->paginaFamilieWijzigen();
        break;
    case "paginaLidToevoegen":
        $secretarisController->paginaLidToevoegen();
        break;
    case "paginaLidWijzigen":
        $secretarisController->paginaLidWijzigen();
        break;
    case "familieWijzigen":
        $familieController->familieWijzigen();
        break;
    case "lidWijzigen":
        $familielidController->lidWijzigen();
        break;
    case "verwijderLid":
        $familielidController->verwijderLid();
        break;
    case "familieToevoegen":
        $familieController->familieToevoegen();
        break;
    case "lidToevoegen":
        $familielidController->lidToevoegen();
        break;
    case "verwijderFamilie":
        $familieController->verwijderFamilie();
        break;
    default:
        http_response_code(400);
        echo "Pagina niet gevonden";
        break;
}
