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
    <form method="get" class="m-5">
        <select name="boekjaar" class="form-control" onchange="this.form.submit()">
            <option value="">Kies je boekjaar...</option>
            <?php foreach ($boekjaren as $boekjaar): ?>
                <option value="<?php echo $boekjaar->getJaar(); ?>"
                    <?php if ($geselecteerdJaar == $boekjaar->getJaar()) {
                        echo "selected";
                    } else {
                        echo "";
                    } ?>>
                    <?php echo htmlspecialchars($boekjaar->getJaar()); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if (!empty($families)):
        foreach ($families as $familie): ?>

            <div class="container-fluid m-5 mx-auto table-responsive table-card">
                <table class="table table-sm table-hover table-bordered" id="">
                    <div class="my-3">
                        <h4><?php echo "Familie: " . htmlspecialchars($familie->getAdres()); ?></h4>
                        <a href="verwijder_familie.php?familie_id=<?php echo htmlspecialchars($familie->getId()); ?>" type="button" class="btn-solid theme-danger hover-lift">Familie verwijderen</a>
                    </div>
                </table>
            </div>

            <?php if (!empty($families)): ?>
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
                        <?php foreach ($familieleden as $lid):
                            if ($lid->getFamilie()->getId() === $familie->getId()): ?>
                                <?php if ($geselecteerdJaar != $lid->getContributie()->getBoekjaar()->getJaar() && $geselecteerdJaar != "") {
                                    continue;
                                } ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($lid->getVoornaam()); ?></td>
                                    <td><?php echo htmlspecialchars($lid->getAchternaam()); ?></td>
                                    <td><?php echo htmlspecialchars($lid->getGeboortedatum()); ?></td>
                                    <td><?php echo htmlspecialchars($lid->getSoortLid()->getOmschrijving()); ?></td>
                                    <td><?php echo htmlspecialchars($lid->getContributie()->getBasisbedrag()); ?></td>
                                    <td><?php echo htmlspecialchars($lid->getContributie()->getKorting()); ?></td>
                                    <td><?php echo htmlspecialchars($lid->getContributie()->getBoekjaar()->getJaar()); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-xs">
                                            <a href="wijzig.php?id=<?php echo htmlspecialchars($lid->getId()); ?>" type="button" class="btn-solid theme-primary hover-lift">Wijzig</a>
                                            <a href="verwijder_familielid.php?id=<?php echo htmlspecialchars($lid->getId()); ?>" type="button" class="btn-solid theme-danger hover-lift">Verwijder</a>
                                        </div>
                                    </td>
                                </tr>
                        <?php endif;
                        endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
    <?php endforeach;
    endif; ?>
</body>

</html>