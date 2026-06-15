<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>👥 Clients - Magasin de Jeux</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="stars"></div>
    <div class="clouds"></div>
    
    <header>
        <div class="header-content">
            <button class="back-btn" onclick="window.location.href='index.html'">← Retour</button>
            <h1>👥 Liste des Clients</h1>
        </div>
    </header>

    <main class="container">
        <!-- Formulaire d'ajout -->
        <div class="form-section">
            <h2>➕ Ajouter un Nouveau Client</h2>
            <form id="clientForm" action="add_client.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom :</label>
                        <input type="text" id="nom" name="nom" required placeholder="Entrez le nom">
                    </div>
                    <div class="form-group">
                        <label for="prenom">Prénom :</label>
                        <input type="text" id="prenom" name="prenom" required placeholder="Entrez le prénom">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email :</label>
                        <input type="email" id="email" name="email" required placeholder="Entrez l'email">
                    </div>
                    <div class="form-group">
                        <label for="telephone">Téléphone :</label>
                        <input type="tel" id="telephone" name="telephone" required placeholder="Entrez le téléphone">
                    </div>
                </div>

                <div class="form-group">
                    <label for="adresse">Adresse :</label>
                    <input type="text" id="adresse" name="adresse" required placeholder="Entrez l'adresse complète">
                </div>

                <div class="form-group">
                    <label for="ville">Ville :</label>
                    <input type="text" id="ville" name="ville" required placeholder="Entrez la ville">
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn-primary">💾 Enregistrer</button>
                    <button type="reset" class="btn-secondary">Réinitialiser</button>
                </div>
            </form>
        </div>

        <!-- Barre de filtrage -->
        <div class="filter-bar">
            <input type="text" id="searchClients" placeholder="🔍 Rechercher par nom, prénom ou email..." 
                   onkeyup="filterClients()">
            <select id="cityFilter" onchange="filterClients()">
                <option value="">Toutes les villes</option>
                <?php
                // Charger les villes depuis la base de données
                $conn = new mysqli("localhost", "root", "", "devweb");
                if (!$conn->connect_error) {
                    $sql = "SELECT DISTINCT ville FROM clients ORDER BY ville";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<option value="' . $row['ville'] . '">' . $row['ville'] . '</option>';
                        }
                    }
                    $conn->close();
                }
                ?>
            </select>
        </div>

        <!-- Grille des clients -->
        <div class="clients-grid" id="clientsGrid">
            <?php
            // Inclure le fichier qui charge les clients
            include 'load_clients.php';
            ?>
        </div>
    </main>

    <footer>
        <p>🎨 Magasin de Jeux pour Enfants - 2025</p>
    </footer>

    <script src="clients.js"></script>
</body>
</html>