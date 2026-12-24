
<?php
// recuperation des valeurs du formulaire ( slide 98)
$id     = $_POST["valId"];
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// configuration de la connexion au sgbd ( slide 98)
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "";
$db   = "db_persons";

// connexion au serveur mysql avec mysqli ( slides 77 et 98)
$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// construction de la requete parametre (Cours, slide 98)
$stmt = $conn->prepare("UPDATE person SET nom=?, prenom=?, points=? WHERE id=?");

$points = (float) $points;
$stmt->bind_param("ssdi", $nom, $prenom, $points, $id);

// execution de la requete (Cours, slide 98)
$stmt->execute();

$stmt->close();
$conn->close();

// redirection vers la page principale (slide 98)
header('Location: index.php');
exit;
?>

