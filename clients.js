// Charger les clients depuis PHP au démarrage
window.addEventListener("DOMContentLoaded", () => {
    // Vérifier s'il y a un message de succès dans l'URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('message') === 'success') {
        alert('✅ Client ajouté avec succès !');
        // Retirer le paramètre de l'URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});

// Fonction de filtrage (sera utilisée plus tard)
function filterClients() {
    const searchTerm = document.getElementById("searchClients").value.toLowerCase();
    const cityFilter = document.getElementById("cityFilter").value;
    
    // Pour l'instant, cette fonction est basique
    // Vous pourrez l'améliorer avec AJAX plus tard
    alert('Filtrage à implémenter avec AJAX');
}