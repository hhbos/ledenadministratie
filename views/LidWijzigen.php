<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lid wijzigen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</head>

<body>
    <div class="row">
        <div class="col-4 mx-auto">
            <h3 class="m-5">Lid wijzigen</h3>
            <form method="post" action="index.php?actie=lidWijzigen" class="container-fluid mx-auto">
                <input type="hidden" name="id" value="<?= (int) $lid->getId(); ?>">
                <div class="form-field form-floating">
                    <label for="voornaam">Voornaam</label>
                    <input type="text" name="voornaam" class="form-control" id="voornaam" value="<?= htmlspecialchars($lid->getVoornaam(), ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div class="form-field form-floating">
                    <label for="achternaam">Achternaam</label>
                    <input type="text" name="achternaam" class="form-control" id="achternaam" value="<?= htmlspecialchars($lid->getAchternaam(), ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div class="form-field form-floating">
                    <label for="geboortedatum">Geboortedatum</label>
                    <input type="text" name="geboortedatum" class="form-control" id="geboortedatum" value="<?= htmlspecialchars($lid->getGeboortedatum(), ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div class="form-field form-floating">
                    <label for="adres">Adres</label>
                    <select name="familie_id" class="form-control" id="adres">
                        <?php foreach ($families as $familie): ?>
                            <option value="
                            <?= $familie->getId(); ?>"
                                <?php if ($familie->getId() === $lid->getFamilie()->getId()) {
                                    echo "selected";
                                } else {
                                    echo "";
                                } ?>><?= htmlspecialchars($familie->getAdres(), ENT_QUOTES, "UTF-8"); ?></option>"; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="my-3 d-flex gap-1">
                    <button type="submit" name="wijzig" class="btn-solid theme-primary hover-lift">Wijzig</button>
                    <a href="index.php?actie=secretarisDashboard" type="button" class="btn-solid theme-danger hover-lift">Annuleer</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>