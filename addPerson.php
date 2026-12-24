
<?php
// parametres de connexion au SGBD (slide 81)
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "";
$db   = "db_persons";

// traitement uniquement si le formulaire a ete envoye en POST ( slides 90-91)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // recuperation des valeurs du formulaire ( slide 91)
    $nom    = trim($_POST['valNom'] ?? '');
    $prenom = trim($_POST['valPrenom'] ?? '');
    $points = $_POST['valPoints'] ?? '';

    
    if ($nom !== '' && $prenom !== '' && is_numeric($points)) {

        // connexion au sgbd avec mysql ( slides 77 et 82 )
        $conn = new mysqli($host, $user, $pass, $db, $port);

        
        if ($conn->connect_error) {
            die("Connexion échouée : " . $conn->connect_error);
        }

        // recherche du plus grand id pour calculer le prochain ( slide 83 )
        $res = $conn->query("SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM person");
        $id  = $res->fetch_assoc()['next_id'];

        $points = (float) $points;

        // construction de la requete parametre( slide 91)
        $stmt = $conn->prepare("INSERT INTO person (id, nom, prenom, points) VALUES (?, ?, ?, ?)");

        // association des parametres aux variable ( slide 91
        $stmt->bind_param("issd", $id, $nom, $prenom, $points);

        // execution de la requete d'insertion slides 91-92
        $stmt->execute();

        
        $stmt->close();
        $conn->close();
    }
}

// redirection vers la page principale ( slide 93)
header('Location: index.php');
exit;
?>
