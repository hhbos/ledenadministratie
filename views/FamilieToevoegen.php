<?php ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Familie toevoegen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</head>

<body>
    <div class="row">
        <div class="col-4 mx-auto">
            <h3 class="m-5">Familie toevoegen</h3>
            <form method="post" action="index.php?actie=familieToevoegen" class="container-fluid mx-auto">
                <div>
                    <div class="form-field form-floating">
                        <label for="floatingInputValue">Adres</label>
                        <input type="text" name="adres" class="form-control" id="floatingInputValue" value="" required>
                    </div>
                    <div class="btn-group btn-group mt-5">
                        <button type="submit" class="btn-solid theme-primary hover-lift">Toevoegen</button><a href="index.php?actie=secretarisDashboard" type="button" class="btn-solid theme-danger hover-lift">Annuleer</a>
                    </div>
            </form>
        </div>
    </div>
</body>

</html>