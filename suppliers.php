<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏭 Fournisseurs - Magasin de Jeux</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .country-flag {
            margin-right: 5px;
        }
        
        .supplier-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .supplier-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="stars"></div>
    <div class="clouds"></div>
    
    <header>
        <div class="header-content">
            <button class="back-btn" onclick="window.location.href='index.html'">← Retour</button>
            <h1>🏭 Gestion des Fournisseurs</h1>
        </div>
    </header>

    <main class="container">
        <div class="form-card">
            <h2>➕ Ajouter un Fournisseur</h2>
            <form id="supplierForm" action="add_supplier.php" method="POST">
                <div class="form-group">
                    <label for="nom">Nom du Fournisseur *</label>
                    <input type="text" id="nom" name="nom" required placeholder="Ex: Lego Group">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pays">Pays *</label>
                        <select id="pays" name="pays" required>
                            <option value="">Choisir un pays</option>
                            <option value="Denmark">Danemark 🇩🇰</option>
                            <option value="Germany">Allemagne 🇩🇪</option>
                            <option value="USA">États-Unis 🇺🇸</option>
                            <option value="Canada">Canada 🇨🇦</option>
                            <option value="France">France 🇫🇷</option>
                            <option value="UK">Royaume-Uni 🇬🇧</option>
                            <option value="Japan">Japon 🇯🇵</option>
                            <option value="China">Chine 🇨🇳</option>
                            <option value="Morocco">Maroc 🇲🇦</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="ville">Ville *</label>
                        <input type="text" id="ville" name="ville" required placeholder="Ex: Billund">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required placeholder="contact@exemple.com">
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone *</label>
                        <input type="tel" id="telephone" name="telephone" placeholder="+212 6XX XX XX XX" required>
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn-primary">💾 Enregistrer</button>
                    <button type="reset" class="btn-secondary">🔄 Réinitialiser</button>
                </div>
            </form>
        </div>

        <!-- Barre de filtrage -->
        <div class="filter-bar">
            <input type="text" id="searchSuppliers" placeholder="🔍 Rechercher par nom ou pays..." 
                   onkeyup="filterSuppliers()">
            <select id="countryFilter" onchange="filterSuppliers()">
                <option value="">Tous les pays</option>
                <?php
                // Charger les pays depuis la base de données
                $conn = new mysqli("localhost", "root", "", "devweb");
                if (!$conn->connect_error) {
                    $sql = "SELECT DISTINCT pays FROM fournisseurs ORDER BY pays";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($row['pays']) . '">' . 
                                 htmlspecialchars($row['pays']) . '</option>';
                        }
                    }
                    $conn->close();
                }
                ?>
            </select>
        </div>

        <!-- Grille des fournisseurs -->
        <div class="suppliers-grid" id="suppliersGrid">
            <?php
            // Afficher les fournisseurs depuis la base de données
            $conn = new mysqli("localhost", "root", "", "devweb");
            
            if ($conn->connect_error) {
                echo '<p style="color: white; text-align: center;">Erreur de connexion à la base de données</p>';
            } else {
                $sql = "SELECT * FROM fournisseurs ORDER BY date_ajout DESC";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    $countryIcons = [
                        'Denmark' => '🇩🇰',
                        'Germany' => '🇩🇪',
                        'USA' => '🇺🇸',
                        'Canada' => '🇨🇦',
                        'France' => '🇫🇷',
                        'UK' => '🇬🇧',
                        'Japan' => '🇯🇵',
                        'China' => '🇨🇳',
                        'Morocco' => '🇲🇦'
                    ];
                    
                    while($row = $result->fetch_assoc()) {
                        $countryIcon = $countryIcons[$row['pays']] ?? '🌍';
                        
                        echo '
                        <div class="supplier-card" data-country="' . htmlspecialchars($row['pays']) . '">
                            <div class="supplier-header">
                                <div class="supplier-icon">🏭</div>
                                <div>
                                    <div class="supplier-name">' . htmlspecialchars($row['nom']) . '</div>
                                </div>
                            </div>
                            <div class="supplier-country">' . $countryIcon . ' ' . 
                            htmlspecialchars($row['pays']) . ' - ' . 
                            htmlspecialchars($row['ville']) . '</div>
                            
                            <div class="supplier-info-grid">
                                <div class="supplier-info">📧 ' . htmlspecialchars($row['email']) . '</div>
                                <div class="supplier-info">📱 ' . htmlspecialchars($row['telephone']) . '</div>
                            </div>
                            
                            <div class="supplier-actions">
                                <button class="btn-edit" onclick="editSupplier(' . $row['id'] . ')">
                                    ✏️ Modifier
                                </button>
                                <button class="btn-delete" onclick="deleteSupplier(' . $row['id'] . ')">
                                    🗑️ Supprimer
                                </button>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<p style="color: white; text-align: center; grid-column: 1/-1;">Aucun fournisseur trouvé.</p>';
                }
                $conn->close();
            }
            ?>
        </div>
    </main>

    <footer>
        <p>🎨 Magasin de Jeux pour Enfants - 2025</p>
    </footer>

    <script>
        // Fonction de filtrage
        function filterSuppliers() {
            const search = document.getElementById('searchSuppliers').value.toLowerCase();
            const country = document.getElementById('countryFilter').value;
            const cards = document.querySelectorAll('.supplier-card');
            
            cards.forEach(card => {
                const name = card.querySelector('.supplier-name').textContent.toLowerCase();
                const countryText = card.querySelector('.supplier-country').textContent.toLowerCase();
                const cardCountry = card.getAttribute('data-country');
                
                const matchesSearch = !search || name.includes(search) || countryText.includes(search);
                const matchesCountry = !country || cardCountry === country;
                
                card.style.display = (matchesSearch && matchesCountry) ? 'block' : 'none';
            });
        }
        
        // Fonctions d'édition et suppression (à implémenter)
        function editSupplier(id) {
            alert('Modification du fournisseur #' + id + ' - À implémenter');
        }
        
        function deleteSupplier(id) {
            if (confirm('Voulez-vous vraiment supprimer ce fournisseur ?')) {
                // À implémenter: appel AJAX pour supprimer
                alert('Suppression du fournisseur #' + id + ' - À implémenter');
            }
        }
        
        // Vérifier si un message de succès est dans l'URL
        if (window.location.search.includes('message=success')) {
            alert('✅ Fournisseur ajouté avec succès !');
            // Nettoyer l'URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>