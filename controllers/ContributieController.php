<?php

class ContributieController
{
    private ContributieModel $contributieModel;

    public function __construct(ContributieModel $contributieModel)
    {
        $this->contributieModel = $contributieModel;
    }

    public function ToonAlleBoekjaren(): void
    {

        require __DIR__ . "/../views/SecretarisDashboard.php";
    }
}
