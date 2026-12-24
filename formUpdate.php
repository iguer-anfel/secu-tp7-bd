
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
</head>
<body>

    <!--formulaire de modification d'une personne ( slide 97) -->
    <form action="updatePerson.php" method="POST">

        <!-- saisie de l'id de la personne a modifier ( slide 97) -->
        <p>
            <label for="form_id">id:</label>
            <input type="text" name="valId" id="form_id">
        </p>

        <!-- saisie du nouveau nom ( slide 97) -->
        <p>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom">
        </p>

        <!-- saisie du nouveau prenom ( slide 97) -->
        <p>
            <label for="form_prenom">Prenom:</label>
            <input type="text" name="valPrenom" id="form_prenom">
        </p>

        <!-- saisie des nouveaux points ( slide 97) -->
        <p>
            <label for="form_points">Points:</label>
            <input type="text" name="valPoints" id="form_points">
        </p>

        <!-- envoi du formulaire pour modifier la personne -->
        <p>
            <input type="submit" value="Edit">
        </p>

    </form>

   
    <a href="index.php">Annuler</a>
</body>
</html>
