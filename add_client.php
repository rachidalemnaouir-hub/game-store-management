<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "devweb";

// Créer la connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données");
}

// Récupérer et nettoyer les données
$nom = $conn->real_escape_string($_POST['nom']);
$prenom = $conn->real_escape_string($_POST['prenom']);
$email = $conn->real_escape_string($_POST['email']);
$telephone = $conn->real_escape_string($_POST['telephone']);
$adresse = $conn->real_escape_string($_POST['adresse']);
$ville = $conn->real_escape_string($_POST['ville']);

// Insertion dans la base de données
$sql = "INSERT INTO clients (nom, prenom, email, telephone, adresse, ville) 
        VALUES ('$nom', '$prenom', '$email', '$telephone', '$adresse', '$ville')";

if ($conn->query($sql) === TRUE) {
    // Rediriger vers la page clients avec un message de succès
    header("Location: clients.html?message=success");
    exit();
} else {
    echo "Erreur: " . $conn->error;
    echo "<br><a href='clients.html'>Retour</a>";
}

// Fermer la connexion
$conn->close();
?>