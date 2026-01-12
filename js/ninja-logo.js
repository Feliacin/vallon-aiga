// --- ACCÈS NINJA ADMIN ---
const ninjaLogo = document.getElementById('ninja-logo');

if (ninjaLogo) {
    ninjaLogo.addEventListener('dblclick', function() {
        // Redirection vers le dossier admin
        window.location.href = 'admin/';
    });
    
    // Pour éviter que le texte ne se sélectionne quand on double-clique
    ninjaLogo.addEventListener('mousedown', function(e){ e.preventDefault(); });
}