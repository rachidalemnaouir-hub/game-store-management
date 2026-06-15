<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "devweb";

$response = ['clientsCount' => 0];

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if (!$conn->connect_error) {
        $sql = "SELECT COUNT(*) as total FROM clients";
        $result = $conn->query($sql);
        
        if ($result && $row = $result->fetch_assoc()) {
            $response['clientsCount'] = (int)$row['total'];
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    // Erreur silencieuse
}

echo json_encode($response);
?>