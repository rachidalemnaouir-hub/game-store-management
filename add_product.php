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
$categorie = $conn->real_escape_string($_POST['categorie'] ?? '');
$prix = floatval($_POST['prix'] ?? 0);
$quantite = intval($_POST['quantite'] ?? 0);
$age = $conn->real_escape_string($_POST['age_recommande'] ?? '');
$fournisseur_id = intval($_POST['fournisseur_id'] ?? 0);
$description = $conn->real_escape_string($_POST['description'] ?? '');
$image_url = $conn->real_escape_string($_POST['image_url'] ?? '');

// Validation
if (empty($nom) || empty($categorie) || $prix <= 0 || $quantite < 0) {
    echo "<script>
            alert('Veuillez remplir tous les champs obligatoires correctement');
            window.history.back();
          </script>";
    exit;
}

// Insertion dans la base de données
$sql = "INSERT INTO produits (nom, categorie, prix, quantite, age_recommande, fournisseur_id, description, image_url) 
        VALUES ('$nom', '$categorie', $prix, $quantite, '$age', $fournisseur_id, '$description', '$image_url')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('✅ Produit ajouté avec succès !');
            window.location.href = 'produits.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Erreur: " . addslashes($conn->error) . "');
            window.history.back();
          </script>";
}

// Fermer la connexion
$conn->close();
?>