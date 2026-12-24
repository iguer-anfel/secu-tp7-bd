<?php
// configuration de la connexion au SGBD ( slide 81)
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "";
$db   = "db_persons";

// connexion au serveur mysql avec msqli slide 82 
$conn = new mysqli($host, $user, $pass, $db, $port);


if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// lecture de toute les personnes ( slide 83)
$result = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

// recuperation des resultats dans un tableau associatif ( slide 84)
$persons = $result->fetch_all(MYSQLI_ASSOC);


$conn->close();


$json = json_encode($persons, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
</head>
<body>

    
    <script>
        const persons = <?= $json ?>;
        console.table(persons);
    </script>


    <a href="index.php">Retour</a>

</body>
</html>