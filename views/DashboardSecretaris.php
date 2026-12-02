<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard secretaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</head>

<body>
    <div class="row">
        <div class="col-12 mx-auto">
            <h3 class="ms-3 my-3">Ledenoverzicht</h3>
            <a href="index.php?actie=paginaFamilieToevoegen" type="button" class="btn-solid theme-secondary hover-lift ms-3">Familie toevoegen</a>
            <form method="get" class="ms-3 my-3">
                <input type="hidden" name="actie" value="secretarisDashboard">
                <select name="boekjaar" class="form-control" onchange="this.form.submit()">
                    <option value="">Kies boekjaar...</option>
                    <?php foreach ($boekjaren as $boekjaar): ?>
                        <option value="<?= $boekjaar->getJaar(); ?>"
                            <?= $geselecteerdJaar === $boekjaar->getJaar() ? "selected" : ""; ?>>
                            <?= $boekjaar->getJaar(); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
            <?php if (!empty($families)): ?>
                <?php foreach ($families as $familie): ?>
                    <?php $ledenVanFamilie = $ledenPerFamilie[$familie->getId()] ?? []; ?>
                    <div class="container-fluid m-3 mx-auto table-responsive table-card">
                        <h4 class="my-3"><?= "Familie: " . htmlspecialchars($familie->getAdres(), ENT_QUOTES, "UTF-8"); ?></h4>
                        <div class="d-flex gap-1 my-3">
                            <a href="index.php?actie=paginaLidToevoegen" type="button" class="btn-solid theme-secondary hover-lift">Lid toevoegen</a>
                            <form method="post" action="index.php?actie=paginaFamilieWijzigen">
                                <input type="hidden" name="familieIdWijzigen" value="<?= (int) $familie->getId(); ?>">
                                <button type="submit" class="btn-solid theme-primary hover-lift">Familie wijzigen</button>
                            </form>
                            <form method="post" action="index.php?actie=verwijderFamilie">
                                <input type="hidden" name="familieId" value="<?= (int) $familie->getId(); ?>">
                                <button type="submit" class="btn-solid theme-danger hover-lift">Familie verwijderen</button>
                            </form>
                        </div>
                        <?php if (!empty($ledenVanFamilie)): ?>
                            <table class="table table-sm my-5 table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Voornaam</th>
                                        <th>Achternaam</th>
                                        <th>Geboortedatum</th>
                                        <th>Soort lid</th>
                                        <th>Basisbedrag</th>
                                        <th>Korting</th>
                                        <th>Contributie</th>
                                        <th>Boekjaar</th>
                                        <th>Actie</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $totale_contributie = 0.0; ?>
                                    <?php foreach ($ledenVanFamilie as $lid): ?>
                                        <?php $netto_bedrag = $lid->getContributie()->getNettoBedrag();
                                        $totale_contributie += $netto_bedrag;
                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($lid->getVoornaam(), ENT_QUOTES, "UTF-8"); ?></td>
                                            <td><?= htmlspecialchars($lid->getAchternaam(), ENT_QUOTES, "UTF-8"); ?></td>
                                            <td><?= htmlspecialchars($lid->getGeboortedatum(), ENT_QUOTES, "UTF-8"); ?></td>
                                            <td><?= htmlspecialchars($lid->getSoortLid()->getOmschrijving(), ENT_QUOTES, "UTF-8"); ?></td>
                                            <td><?= "&euro;" . number_format($lid->getContributie()->getBasisBedrag(), 2, ",", "."); ?></td>
                                            <td><?= number_format($lid->getContributie()->getKorting(), 2, ",", ".") . "%"; ?></td>
                                            <td><?= "&euro;" . number_format($netto_bedrag, 2, ",", "."); ?></td>
                                            <td><?= $lid->getContributie()->getBoekjaar()->getJaar(); ?></td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <form method="post" action="index.php?actie=paginaLidWijzigen">
                                                        <input type="hidden" name="lidIdWijzigen" value="<?= (int) $lid->getId(); ?>">
                                                        <button type="submit" class="btn-solid btn-xs theme-primary hover-lift">Wijzig</button>
                                                    </form>
                                                    <form method="post" action="index.php?actie=verwijderLid">
                                                        <input type="hidden" name="lidIdVerwijderen" value="<?= (int) $lid->getId(); ?>">
                                                        <button type="submit" class="btn-solid btn-xs theme-danger hover-lift">Verwijder</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-end">Totale contributie:</th>
                                        <th colspan="3"><?= "&euro;" . number_format($totale_contributie, 2, ",", "."); ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        <?php else: ?>
                            <p class="text-muted">Geen leden voor deze familie gevonden...</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Geen families gevonden...</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>