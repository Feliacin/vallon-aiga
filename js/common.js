// Accès ninja admin
const ninjaLogo = document.getElementById('ninja-logo');

if (ninjaLogo) {
    ninjaLogo.addEventListener('dblclick', function() {
        // Redirection vers le dossier admin
        window.location.href = 'admin/';
    });
    
    // Pour éviter que le texte ne se sélectionne quand on double-clique
    ninjaLogo.addEventListener('mousedown', function(e){ e.preventDefault(); });
}

// Gestion des notifications globales via URL
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('status') === 'success') {
        // 1. On définit les messages possibles
        const headers = {
            'event': "Inscription réussie !",
            'contact': "Message envoyé !",
            'newsletter': "Merci !",
            'default': "Tout est bon !"
        };
        const messages = {
            'event': "Vous recevrez bientôt un email de confirmation.",
            'contact': "Nous vous répondrons bientôt.",
            'newsletter': "Vous êtes bien inscrit à la newsletter.",
            'default': "Vos informations ont été enregistrées."
        };

        // 2. On récupère le type ou on utilise 'default'
        const type = urlParams.get('type') || 'default';
        const header = headers[type] || headers['default'];
        const message = messages[type] || messages['default'];

        // 3. Création de la notification
        const alertBox = document.createElement('div');
        alertBox.className = 'toast-success';
        alertBox.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-check-circle toast-icon"></i>
                <div class="toast-body">
                    <strong>${header}</strong>
                    <span>${message}</span>
                </div>
            </div>
        `;

        document.body.appendChild(alertBox);

        // 4. Auto-destruction
        setTimeout(() => {
            alertBox.classList.add('hide');
            setTimeout(() => alertBox.remove(), 1000);
        }, 5000);
    }
});