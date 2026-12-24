
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>
<body>

    <!-- formulaire de suppression d'une personne ( slide 102) -->
    <form action="deletePerson.php" method="POST">

        <!-- saisie de l'id de la personne a supprimer ( slide 102) -->
        <p>
            <label for="form_id">id:</label>
            <input type="text" name="valId" id="form_id">
        </p>

        <p>
            <input type="submit" value="Supprimer">
        </p>

    </form>

    <a href="index.php">Annuler</a>
</body>
</html>
