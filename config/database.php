<?php

declare(strict_types=1);

$dsn = "mysql:host=localhost;dbname=ledenadministratie";
$gebruikersnaam = "root";
$wachtwoord = "root";

try {
    $verbinding = new PDO($dsn, $gebruikersnaam, $wachtwoord);
    $verbinding->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Verbinding met database niet gelukt: " . $e->getMessage();
}

return $verbinding;