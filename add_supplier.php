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
    die("<script>
            alert('Erreur de connexion à la base de données');
            window.history.back();
         </script>");
}

// Récupérer et nettoyer les données
$nom = $conn->real_escape_string($_POST['nom'] ?? '');
$pays = $conn->real_escape_string($_POST['pays'] ?? '');
$ville = $conn->real_escape_string($_POST['ville'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');
$telephone = $conn->real_escape_string($_POST['telephone'] ?? '');

// Validation
if (empty($nom) || empty($pays) || empty($ville) || empty($email) || empty($telephone)) {
    echo "<script>
            alert('Veuillez remplir tous les champs obligatoires');
            window.history.back();
          </script>";
    exit;
}

// Vérifier l'email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>
            alert('Adresse email invalide');
            window.history.back();
          </script>";
    exit;
}

// Insertion dans la base de données
$sql = "INSERT INTO fournisseurs (nom, pays, ville, email, telephone) 
        VALUES ('$nom', '$pays', '$ville', '$email', '$telephone')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('✅ Fournisseur ajouté avec succès !');
            window.location.href = 'suppliers.php?message=success';
          </script>";
} else {
    // Vérifier si c'est une erreur de doublon d'email
    if ($conn->errno == 1062) {
        echo "<script>
                alert('❌ Cette adresse email est déjà utilisée par un autre fournisseur');
                window.history.back();
              </script>";
    } else {
        echo "<script>
                alert('❌ Erreur: " . addslashes($conn->error) . "');
                window.history.back();
              </script>";
    }
}

// Fermer la connexion
$conn->close();
?>