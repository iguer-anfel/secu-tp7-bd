
<?php
// recuperation de la valeur du formulaire ( slide 103)
$id = $_POST["valId"];

// configuration de la connexion au sgbd ( slides 81 et 103)
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "";
$db   = "db_persons";

// connexion au serveur mysql avec mysqli(slides 77 et 82)
$conn = new mysqli($host, $user, $pass, $db, $port);


if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// construction de la requete parametre ( slide 103)
$stmt = $conn->prepare("DELETE FROM person WHERE id=?");

$stmt->bind_param("i", $id);

// execution de la requete de suppression ( slide 103)
$stmt->execute();

$stmt->close();
$conn->close();

// redirection vers la page principale ( slide 103)
header('Location: index.php');
exit;
?>
