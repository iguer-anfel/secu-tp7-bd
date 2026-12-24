
<?php
// parametres de connexion au SGBD ( slide 81)
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "";
$db   = "db_persons";

// connexion au serveur mysql avec mysqli ( slides 77 et 82)
$conn = new mysqli($host, $user, $pass, $db, $port);


if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// construction et execution de la requete de lecture ( slides 83-84)
$result = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

// recuperation des resultats dans un tableau associatif ( slide 84)
$persons = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();

$lignes = count($persons);
$points = array_sum(array_column($persons, 'points'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP7 PHP - Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="table_container">

    <table>
        <tr>
            <th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th>
        </tr>

        <?php
        // parcours des donne pour les afficher dans un tableau html ( slides 84-85)
        foreach ($persons as $p): ?>
            <tr class="row">
                <td class="col_number"><?= $p['id'] ?></td>
                <td class="col_text"><?= htmlspecialchars($p['nom']) ?></td>
                <td class="col_text"><?= htmlspecialchars($p['prenom']) ?></td>
                <td class="col_number"><?= $p['points'] ?></td>
                <td class="col_chkbox"><input type="checkbox"></td>
            </tr>
        <?php endforeach; ?>
    </table>

  
    <div id="container_summary">
        <p id="p1"><?= $lignes ?> ligne(s)</p>
        <p id="p3">Total point(s)= <?= $points ?></p>
    </div>

    
    <!-- lecture, insertion, mise a jour et suppression ( slide 104) -->
    <div id="container_btn">
        <form action="dataJson.php" method="get">
            <button type="submit" class="btn-consol">Console Tableau</button>
        </form>
        <form action="formDelete.php" method="get">
            <button type="submit" class="btn-del">Supprimer</button>
        </form>
        <form action="formUpdate.php" method="get">
            <button type="submit" class="btn-edit">Modifier</button>
        </form>
        <form action="formAdd.php" method="get">
            <button type="submit" class="btn-add">Ajouter</button>
        </form>
    </div>

</div>

</body>
</html>
