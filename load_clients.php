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
    die("Erreur de connexion");
}

// Récupérer tous les clients
$sql = "SELECT * FROM clients ORDER BY date_inscription DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $initials = strtoupper(substr($row['prenom'], 0, 1) . substr($row['nom'], 0, 1));
        ?>
        <div class="client-card">
            <div class="client-header">
                <div class="client-avatar"><?php echo $initials; ?></div>
                <div>
                    <div class="client-name"><?php echo $row['prenom'] . ' ' . $row['nom']; ?></div>
                    <div style="color: #666;">📍 <?php echo $row['ville']; ?></div>
                </div>
            </div>
            <div class="client-info">📧 <?php echo $row['email']; ?></div>
            <div class="client-info">📱 <?php echo $row['telephone']; ?></div>
            <div class="client-info">🏠 <?php echo $row['adresse']; ?></div>
            <div class="client-stats">
                <div class="client-stat">
                    <div class="stat-number">0</div>
                    <div class="stat-text">Achats</div>
                </div>
                <div class="client-stat">
                    <div class="stat-number">0.00 €</div>
                    <div class="stat-text">Total dépensé</div>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo '<p style="color: white; text-align: center; grid-column: 1/-1;">Aucun client trouvé.</p>';
}

$conn->close();
?>