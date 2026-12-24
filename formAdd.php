
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
</head>
<body>

    <!-- formulaire d'ajout d'une personne (slide 90) -->
    <form action="addPerson.php" method="POST">

        <!-- saisie du nom ( slide 90) -->
        <p>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom">
        </p>

        <!-- saisie du prenom ( slide 90) -->
        <p>
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom">
        </p>

        <!-- Saisie des points (Cours, slide 90) -->
        <p>
            <label for="form_points">Points:</label>
            <input type="text" name="valPoints" id="form_points">
        </p>

        <p>
            <input type="submit" value="Insérer">
        </p>

    </form>
    <a href="index.php">Annuler</a>
</body>
</html>
