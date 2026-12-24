<?php
// recuperer la valeur du formulaire (slide 103)
$id = $_POST["valId"];

// configuration de la connexion au sgbd (slides 80-81, 103)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// data source name dns (slides 81 et 103)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// creation d une instance de la classe pdo (slides 82 et 103)
$pdo = new PDO($dsn, $user, $password);

// construire la requete parametre  (slide 103)
$sql  = "DELETE FROM person WHERE id=:id";
$stmt = $pdo->prepare($sql);

// execution de la requete (slide 103)
$stmt->execute(["id" => $id]);

// redirection vers persons.php (slide 103 )
header('Location: persons.php');
exit;
?>