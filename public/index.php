<?php

declare(strict_types=1);

$verbinding = require __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/FamilieModel.php";
require_once __DIR__ . "/../models/Familie.php";

require_once __DIR__ . "/../models/BoekjaarModel.php";
require_once __DIR__ . "/../models/Boekjaar.php";

require_once __DIR__ . "/../models/ContributieModel.php";
require_once __DIR__ . "/../models/Contributie.php";

$familieModel = new FamilieModel($verbinding);
$boekjaarModel = new BoekjaarModel($verbinding);
$contributieModel = new ContributieModel($verbinding);


var_dump($contributieModel->HaalAlleOp());