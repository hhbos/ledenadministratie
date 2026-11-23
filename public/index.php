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
require_once __DIR__ . "/../models/SoortLidModel.php";

$familieModel = new FamilieModel($verbinding);
$boekjaarModel = new BoekjaarModel($verbinding);
$contributieModel = new ContributieModel($verbinding);
$soortLidModel = new SoortLidModel($verbinding);


var_dump($soortLidModel->HaalAlleOp());