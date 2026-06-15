<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "devweb";

$response = [
    'productsCount' => 0,
    'totalValue' => 0,
    'topCategory' => 'Aucune'
];

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if (!$conn->connect_error) {
        // Compter les produits
        $sql = "SELECT COUNT(*) as total FROM produits";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $response['productsCount'] = (int)$row['total'];
        }
        
        // Valeur totale du stock
        $sql = "SELECT SUM(prix * quantite) as total_value FROM produits";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $response['totalValue'] = (float)($row['total_value'] ?? 0);
        }
        
        // Catégorie la plus populaire
        $sql = "SELECT categorie, COUNT(*) as count 
                FROM produits 
                WHERE categorie IS NOT NULL AND categorie != ''
                GROUP BY categorie 
                ORDER BY count DESC 
                LIMIT 1";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $response['topCategory'] = $row['categorie'];
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    // Erreur silencieuse
}

echo json_encode($response);
?>