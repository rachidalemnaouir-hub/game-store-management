// Fonction de navigation
function navigateTo(page) {
  window.location.href = page;
}

// Fonction pour afficher les messages
function showMessage(message, type = "success") {
  const messageBox = document.getElementById("messageBox");
  if (!messageBox) {
    // Créer la boîte de message si elle n'existe pas
    const newMessageBox = document.createElement("div");
    newMessageBox.id = "messageBox";
    newMessageBox.className = "message-box";
    document.body.appendChild(newMessageBox);
  }
  
  const box = document.getElementById("messageBox");
  box.textContent = message;
  box.className = `message-box show ${type}`;

  setTimeout(() => {
    box.classList.remove("show");
  }, 3000);
}

// Obtenir le nom du fournisseur par ID
function getSupplierName(supplierId) {
  const suppliers = JSON.parse(localStorage.getItem("suppliers") || "[]");
  const supplier = suppliers.find((s) => s.id == supplierId);
  return supplier ? supplier.name : "Inconnu";
}

// Fonction pour formater le prix
function formatPrice(price) {
  return parseFloat(price).toFixed(2) + ' €';
}

// Fonction pour valider un email
function isValidEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

// Fonction pour valider un téléphone
function isValidPhone(phone) {
  const re = /^[\+]?[0-9\s\-\(\)]{8,20}$/;
  return re.test(phone);
}

// Fonction pour sauvegarder les données avec timestamp
function saveWithTimestamp(key, data) {
  const toSave = {
    data: data,
    lastUpdated: new Date().toISOString()
  };
  localStorage.setItem(key, JSON.stringify(toSave));
}

// Fonction pour charger les données avec vérification
function loadWithTimestamp(key) {
  const stored = localStorage.getItem(key);
  if (!stored) return [];
  
  try {
    const parsed = JSON.parse(stored);
    return parsed.data || [];
  } catch (e) {
    console.error('Erreur de chargement des données:', e);
    return [];
  }
}

// Fonction pour réinitialiser un formulaire
function resetForm(formId) {
  const form = document.getElementById(formId);
  if (form) {
    form.reset();
    // Réinitialiser également les messages d'erreur
    const errorElements = form.querySelectorAll('.error-message');
    errorElements.forEach(el => el.remove());
    
    const inputElements = form.querySelectorAll('input, select, textarea');
    inputElements.forEach(el => el.classList.remove('error'));
  }
}

// Fonction pour générer un ID unique
function generateId() {
  return Date.now().toString(36) + Math.random().toString(36).substr(2);
}

// Fonction pour afficher/masquer le chargement
function showLoading(show = true) {
  const loadingElement = document.getElementById('loadingIndicator');
  if (!loadingElement && show) {
    const loader = document.createElement('div');
    loader.id = 'loadingIndicator';
    loader.className = 'loading-indicator';
    loader.innerHTML = '⏳ Chargement...';
    loader.style.cssText = `
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      z-index: 9999;
    `;
    document.body.appendChild(loader);
  } else if (loadingElement && !show) {
    loadingElement.remove();
  }
}

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
  // Ajouter une boîte de message au DOM si elle n'existe pas
  if (!document.getElementById('messageBox')) {
    const messageBox = document.createElement('div');
    messageBox.id = 'messageBox';
    messageBox.className = 'message-box';
    document.body.appendChild(messageBox);
  }
  
  // Mettre à jour les compteurs sur le dashboard
  if (window.location.pathname.includes('index.html') || 
      window.location.pathname === '/') {
    updateDashboardCounts();
  }
});

// Fonction pour mettre à jour les compteurs du dashboard
function updateDashboardCounts() {
  // Clients depuis la base de données
  fetch('get_stats.php')
    .then(response => response.json())
    .then(data => {
      const clientsCount = document.getElementById('clientsCount');
      if (clientsCount) {
        clientsCount.textContent = data.clientsCount + ' clients';
      }
    })
    .catch(error => {
      console.error('Erreur de chargement des clients:', error);
      // Fallback sur localStorage
      const clients = loadWithTimestamp('clients');
      const clientsCount = document.getElementById('clientsCount');
      if (clientsCount) {
        clientsCount.textContent = clients.length + ' clients';
      }
    });
  
  // Produits — depuis PHP (pas localStorage)
fetch('get_products_stats.php')
  .then(response => response.json())
  .then(data => {
    const productsCount = document.getElementById('productsCount');
    if (productsCount) productsCount.textContent = data.productsCount + ' produits';
  });

// Fournisseurs — depuis PHP (pas localStorage)
fetch('get_suppliers_stats.php')
  .then(response => response.json())
  .then(data => {
    const suppliersCount = document.getElementById('suppliersCount');
    if (suppliersCount) suppliersCount.textContent = data.suppliersCount + ' fournisseurs';
  });
}