<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "devweb";

$response = [
    'suppliersCount' => 0,
    'countriesCount' => 0,
    'topCountry' => 'Aucun'
];

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if (!$conn->connect_error) {
        // Compter les fournisseurs
        $sql = "SELECT COUNT(*) as total FROM fournisseurs";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $response['suppliersCount'] = (int)$row['total'];
        }
        
        // Compter les pays différents
        $sql = "SELECT COUNT(DISTINCT pays) as countries FROM fournisseurs";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $response['countriesCount'] = (int)$row['countries'];
        }
        
        // Pays le plus représenté
        $sql = "SELECT pays, COUNT(*) as count 
                FROM fournisseurs 
                WHERE pays IS NOT NULL AND pays != ''
                GROUP BY pays 
                ORDER BY count DESC 
                LIMIT 1";
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $response['topCountry'] = $row['pays'];
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    // Erreur silencieuse
}

echo json_encode($response);
?>