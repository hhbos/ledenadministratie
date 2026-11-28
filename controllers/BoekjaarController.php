<?php

declare(strict_types=1);

class BoekjaarController {

private BoekjaarModel $boekjaarModel;

public function __construct(BoekjaarModel $boekjaarModel)
{
    $this->boekjaarModel = $boekjaarModel;
}

    public function geselecteerdJaar(): ?int
    {
        if (!isset($_GET["boekjaar"]) || $_GET["boekjaar"] === "") {
            return null;
        }

        $gekozenJaar = (int) $_GET["boekjaar"];
        return $gekozenJaar;
    }

}