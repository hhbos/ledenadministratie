<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</head>

<body>
    <div class="row">
        <div class="col-12 mx-auto">
            <h3 class="m-5">Ledenoverzicht</h3>
            <div class="btn-group ms-5">
                <a href="lid_toevoegen.php" type="button" class="btn-solid theme-primary hover-lift">Lid toevoegen</a>
                <a href="familie_toevoegen.php" type="button" class="btn-solid theme-secondary hover-lift">Familie toevoegen</a>
            </div>
            <form method="get" class="m-5">
                <select name="boekjaar" class="form-control" onchange="this.form.submit()">
                    <option value="">Kies je boekjaar...</option>
                    <?php foreach ($boekjaren as $boekjaar): ?>
                        <option value="<?= (int) $boekjaar->getJaar() ?>"
                            <?= $geselecteerdJaar === (int) $boekjaar->getJaar() ? "selected" : "" ?>>
                            <?= htmlspecialchars((string) $boekjaar->getJaar(), ENT_QUOTES, "UTF-8") ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <?php if (!empty($families)): ?>
                <?php foreach ($families as $familie): ?>
                    <div class="container-fluid m-5 mx-auto table-responsive table-card">
                        <div class="my-3">
                            <h4><?= "Familie: " . htmlspecialchars($familie->getAdres(), ENT_QUOTES, "UTF-8") ?></h4>
                            <a href="verwijder_familie.php?familie_id=<?= (int) $familie->getId() ?>" class="btn-solid theme-danger hover-lift">Familie verwijderen</a>
                        </div>
                        <?php if (!empty($familieleden)): ?>
                            <table class="table table-sm table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Voornaam</th>
                                        <th>Achternaam</th>
                                        <th>Geboortedatum</th>
                                        <th>Soort lid</th>
                                        <th>Basisbedrag</th>
                                        <th>Korting</th>
                                        <th>Boekjaar</th>
                                        <th>Actie</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php foreach ($familieleden as $lid): ?>
                                        <?php if ($lid->getFamilie()->getId() === $familie->getId()): ?>
                                            <?php
                                            if ($geselecteerdJaar !== null && $geselecteerdJaar !== (int) $lid->getContributie()->getBoekjaar()->getJaar()) {
                                                continue;
                                            }
                                            ?>
                                            <tr>
                                                <td><?= htmlspecialchars($lid->getVoornaam(), ENT_QUOTES, "UTF-8") ?></td>
                                                <td><?= htmlspecialchars($lid->getAchternaam(), ENT_QUOTES, "UTF-8") ?></td>
                                                <td><?= htmlspecialchars($lid->getGeboortedatum(), ENT_QUOTES, "UTF-8") ?></td>
                                                <td><?= htmlspecialchars($lid->getSoortLid()->getOmschrijving(), ENT_QUOTES, "UTF-8") ?></td>
                                                <td><?= htmlspecialchars((string) $lid->getContributie()->getBasisbedrag(), ENT_QUOTES, "UTF-8") ?></td>
                                                <td><?= htmlspecialchars((string) $lid->getContributie()->getKorting(), ENT_QUOTES, "UTF-8") ?></td>
                                                <td><?= htmlspecialchars((string) $lid->getContributie()->getBoekjaar()->getJaar(), ENT_QUOTES, "UTF-8") ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-xs">
                                                        <a href="wijzig.php?id=<?= (int) $lid->getId() ?>" class="btn-solid theme-primary hover-lift">Wijzig</a>
                                                        <a href="verwijder_familielid.php?id=<?= (int) $lid->getId() ?>" class="btn-solid theme-danger hover-lift">Verwijder</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-muted">Geen leden gevonden voor deze familie binnen het gekozen boekjaar.</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="m-5 text-muted">Er zijn nog geen families gevonden.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>