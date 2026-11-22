<?php

declare(strict_types=1);

$verbinding = require __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/FamilieModel.php";
require_once __DIR__ . "/../models/Familie.php";

$familieModel = new FamilieModel($verbinding);