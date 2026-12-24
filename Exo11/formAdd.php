<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
</head>
<body>
    <!-- formulaire : action="addPerson.php" et Method="POST" (slide 90) -->
    <form action="addPerson.php" method="POST">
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
            <input type="submit" value="Insérer">
        </p>
    </form>
</body>
</html>