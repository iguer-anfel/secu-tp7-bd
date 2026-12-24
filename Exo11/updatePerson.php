<?php
// recuperer les valeurs du formulaire (slide 98)
$id     = $_POST["valId"];
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// configuration de la connexion au sgbd (slides 80-81, 98)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// data sourc Name dns (slides 81 et 98)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// creation d'une instance de la classe pdo (slides 82 et 98)
$pdo = new PDO($dsn, $user, $password);

// Construire la requete parametre  (slide 98)
$sql  = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);

//execution de la requete (slide 98)
$stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

// redirection vers persons.php (slide 98 : header + exit)
header('Location: persons.php');
exit;
?>