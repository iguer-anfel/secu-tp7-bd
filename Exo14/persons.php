<?php
// configuration de la connexion au sgbd (slides 80-81)
$host     = "localhost";
$user     = "root";
$password = ""; // mot de passe vide par defaut (slide 81)
$dbname   = "db_persons";
$port     = 3306; // port de mysql sous xampp (slide 81)

// data source name dns (slides 81 et 84)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// creation d'une instance de la classe pdo  (slide 82)
$pdo = new PDO($dsn, $user, $password);

// construire et executer la requete (slides 83-84)
$stmt = $pdo->query("SELECT * FROM person");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>

<h2>Result:</h2>

<!-- affichage des resultats sous forme de tableau HTML (slide 85) -->
<table border="1">
    <tr>
        <th>ID</th>
        <th>NOM</th>
        <th>PRENOM</th>
        <th>POINTS</th>
    </tr>

    <?php
    // recuperer chaque ligne sous forme de tableau associatif et l'afficher (slide 84)
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nom']; ?></td>
            <td><?php echo $row['prenom']; ?></td>
            <td><?php echo $row['points']; ?></td>
        </tr>
    <?php
    }
    ?>

</table>

</body>
</html>