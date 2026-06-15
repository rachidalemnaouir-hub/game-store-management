<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📦 Produits - Magasin de Jeux</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="stars"></div>
    <div class="clouds"></div>
    
    <header>
        <div class="header-content">
            <button class="back-btn" onclick="window.location.href='index.html'">← Retour</button>
            <h1>📦 Gestion des Produits</h1>
        </div>
    </header>

    <main class="container">
        <div class="form-card">
            <h2>➕ Ajouter un Produit</h2>
            <form id="productForm" action="add_product.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom du Produit *</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>
                    <div class="form-group">
                        <label for="categorie">Catégorie *</label>
                        <select id="categorie" name="categorie" required>
                            <option value="">Choisir...</option>
                            <option value="Construction">Construction</option>
                            <option value="Puzzle">Puzzle</option>
                            <option value="Board Game">Jeu de Société</option>
                            <option value="Doll">Poupée</option>
                            <option value="Action">Action</option>
                            <option value="Creative">Créatif</option>
                            <option value="Racing">Course</option>
                            <option value="Outdoor">Extérieur</option>
                            <option value="Card Game">Jeu de Cartes</option>
                            <option value="Plush">Peluche</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prix">Prix (€) *</label>
                        <input type="number" id="prix" name="prix" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="quantite">Quantité *</label>
                        <input type="number" id="quantite" name="quantite" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="age_recommande">Âge Recommandé *</label>
                        <input type="text" id="age_recommande" name="age_recommande" placeholder="ex: 6+" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="fournisseur_id">Fournisseur</label>
                        <select id="fournisseur_id" name="fournisseur_id">
                            <option value="0">Aucun</option>
                            <option value="1">Lego Group</option>
                            <option value="2">Ravensburger</option>
                            <option value="3">Hasbro</option>
                            <option value="4">Mattel</option>
                            <option value="5">Spin Master</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="image_url">URL de l'image</label>
                        <input type="text" id="image_url" name="image_url" placeholder="https://...">
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <div class="form-buttons">
                    <button type="submit" class="btn-primary">💾 Enregistrer</button>
                    <button type="reset" class="btn-secondary">🔄 Réinitialiser</button>
                </div>
            </form>
        </div>

        <!-- Barre de filtrage -->
        <div class="filter-bar">
            <input type="text" id="searchProducts" placeholder="🔍 Rechercher par nom ou catégorie..." 
                   onkeyup="filterProducts()">
            <select id="categoryFilter" onchange="filterProducts()">
                <option value="">Toutes les catégories</option>
                <?php
                // Charger les catégories depuis la base de données
                $conn = new mysqli("localhost", "root", "", "devweb");
                if (!$conn->connect_error) {
                    $sql = "SELECT DISTINCT categorie FROM produits ORDER BY categorie";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($row['categorie']) . '">' . 
                                 htmlspecialchars($row['categorie']) . '</option>';
                        }
                    }
                    $conn->close();
                }
                ?>
            </select>
        </div>

        <!-- Grille des produits -->
        <div class="products-grid" id="productsGrid">
            <?php
            // Afficher les produits depuis la base de données
            $conn = new mysqli("localhost", "root", "", "devweb");
            
            if ($conn->connect_error) {
                echo '<p style="color: white; text-align: center;">Erreur de connexion à la base de données</p>';
            } else {
                $sql = "SELECT * FROM produits ORDER BY date_ajout DESC";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $image_url = !empty($row['image_url']) ? $row['image_url'] : '';
                        $fournisseur_nom = '';
                        
                        // Récupérer le nom du fournisseur si disponible
                        if ($row['fournisseur_id'] > 0) {
                            $fournisseurs = [
                                1 => 'Lego Group',
                                2 => 'Ravensburger',
                                3 => 'Hasbro',
                                4 => 'Mattel',
                                5 => 'Spin Master'
                            ];
                            $fournisseur_nom = $fournisseurs[$row['fournisseur_id']] ?? 'Inconnu';
                        }
                        
                        echo '
                        <div class="product-card" data-category="' . htmlspecialchars($row['categorie']) . '">
                            <div class="product-image" style="background: ' . 
                                ($image_url ? 'url(' . htmlspecialchars($image_url) . ') center/cover' : 
                                'linear-gradient(135deg, #667eea, #764ba2)') . '">
                            </div>
                            <div class="product-content">
                                <div class="product-header">
                                    <div class="product-name">' . htmlspecialchars($row['nom']) . '</div>
                                    <div class="product-category">' . htmlspecialchars($row['categorie']) . '</div>
                                </div>
                                <div class="product-details">
                                    <div class="product-detail">
                                        <span>Prix:</span>
                                        <span style="font-weight: bold; color: #667eea;">' . 
                                        number_format($row['prix'], 2) . ' €</span>
                                    </div>
                                    <div class="product-detail">
                                        <span>Quantité:</span>
                                        <span>' . $row['quantite'] . ' unités</span>
                                    </div>
                                    <div class="product-detail">
                                        <span>Âge:</span>
                                        <span>' . htmlspecialchars($row['age_recommande']) . '</span>
                                    </div>';
                        
                        if ($fournisseur_nom) {
                            echo '<div class="product-detail">
                                    <span>Fournisseur:</span>
                                    <span>' . htmlspecialchars($fournisseur_nom) . '</span>
                                  </div>';
                        }
                        
                        if (!empty($row['description'])) {
                            echo '<div style="margin-top: 10px; color: #666; font-size: 0.9rem;">
                                    ' . htmlspecialchars(substr($row['description'], 0, 100)) . 
                                    (strlen($row['description']) > 100 ? '...' : '') . '
                                  </div>';
                        }
                        
                        echo '</div>
                                <div class="product-actions">
                                    <button class="btn-edit" onclick="editProduct(' . $row['id'] . ')">✏️ Modifier</button>
                                    <button class="btn-delete" onclick="deleteProduct(' . $row['id'] . ')">🗑️ Supprimer</button>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<p style="color: white; text-align: center; grid-column: 1/-1;">Aucun produit trouvé.</p>';
                }
                $conn->close();
            }
            ?>
        </div>
    </main>

    <div id="messageBox" class="message-box"></div>

    <footer>
        <p>🎨 Magasin de Jeux pour Enfants - 2025</p>
    </footer>

    <script>
        // Fonction de filtrage
        function filterProducts() {
            const search = document.getElementById('searchProducts').value.toLowerCase();
            const category = document.getElementById('categoryFilter').value;
            const cards = document.querySelectorAll('.product-card');
            
            cards.forEach(card => {
                const name = card.querySelector('.product-name').textContent.toLowerCase();
                const cardCategory = card.getAttribute('data-category');
                const categoryText = card.querySelector('.product-category').textContent.toLowerCase();
                
                const matchesSearch = !search || name.includes(search) || categoryText.includes(search);
                const matchesCategory = !category || cardCategory === category;
                
                card.style.display = (matchesSearch && matchesCategory) ? 'block' : 'none';
            });
        }
        
        // Fonctions d'édition et suppression (à implémenter)
        function editProduct(id) {
            alert('Modification du produit #' + id + ' - À implémenter');
        }
        
        function deleteProduct(id) {
            if (confirm('Voulez-vous vraiment supprimer ce produit ?')) {
                // À implémenter: appel AJAX pour supprimer
                alert('Suppression du produit #' + id + ' - À implémenter');
            }
        }
        
        // Vérifier si un message de succès est dans l'URL
        if (window.location.search.includes('message=success')) {
            alert('✅ Produit ajouté avec succès !');
            // Nettoyer l'URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>