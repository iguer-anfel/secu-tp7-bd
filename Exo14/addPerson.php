<?php
// recuperer les valeurs du formulaire (slide 93)
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// configuration de la connexion au SGBD (slides 80-81, 93)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// data source name dns (slides 81 et 93)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Creation d'une instance de la classe pdo (slides 82 et 93)
$pdo = new PDO($dsn, $user, $password);

$id = $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM person")->fetchColumn();

// construire la requete parametre  (slide 93)
$sql  = "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);

// execution de la requete (slide 93)
$stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

// redirection vers une autre page php (slide 93) 
header('Location: persons.php');
exit;
?>