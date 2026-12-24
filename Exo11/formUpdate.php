<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
</head>
<body>
    <!-- formulaire : action="updatePerson.php" et Method="POST" (slides 97-98) -->
    <form action="updatePerson.php" method="POST">
        <p>
            <label for="form_id">id:</label>
            <input type="text" name="valId" id="form_id">
        </p>
        <p>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom">
        </p>
        <p>
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom">
        </p>
        <p>
            <label for="form_points">Points:</label>
            <input type="text" name="valPoints" id="form_points">
        </p>
        <p>
            <input type="submit" value="Edit">
        </p>
    </form>
</body>
</html>