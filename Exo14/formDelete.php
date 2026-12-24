<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>
<body>
    <!-- formulaire : action="deletePerson.php" et Method="POST" (slide 102) -->
    <form action="deletePerson.php" method="POST">
        <p>
            <label for="form_id">id:</label>
            <input type="text" name="valId" id="form_id">
        </p>
        <p>
            <input type="submit" value="Supprimer">
        </p>
    </form>
</body>
</html>