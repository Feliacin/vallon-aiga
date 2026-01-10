document.addEventListener('DOMContentLoaded', () => {
    const eventsContainer = document.getElementById('events-container');
    const modal = document.getElementById('event-modal');
    const closeModalBtn = document.querySelector('.close-modal');
    
    // Éléments de la modale
    const modalImg = document.getElementById('modal-img');
    const modalDate = document.getElementById('modal-date');
    const modalTitle = document.getElementById('modal-title');
    const modalDesc = document.getElementById('modal-desc');
    const modalLink = document.getElementById('modal-link');

    // Petite fonction utilitaire pour rendre les emails et liens cliquables dans le texte brut
    function autoLink(text) {
        // Échapper le HTML pour éviter l'injection
        const escapeHtml = (s) =>
            s
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    
        const escaped = escapeHtml(String(text || ''));
    
        // Patterns améliorés et sûrs
        const urlPattern = /(\b(?:https?:\/\/|ftp:\/\/|file:\/\/)[-A-Za-z0-9+&@#\/%?=~_|!:,.;]*[-A-Za-z0-9+&@#\/%=~_|])/gi;
        const emailPattern = /([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})/gi;
    
        // Remplacements : target + rel pour les URLs, mailto pour les emails
        const withUrls = escaped.replace(urlPattern, "<a href='$1' target='_blank' rel='noopener noreferrer' style='color:var(--color-brand); text-decoration:underline;'>$1</a>");
        const withEmails = withUrls.replace(emailPattern, "<a href='mailto:$1' style='color:var(--color-brand);'>$1</a>");
    
        return withEmails;
    }

    // 1. On lance directement l'affichage (plus de fetch nécessaire)
    // La variable 'eventsData' vient du fichier data/events.js inclus dans le HTML
    if (typeof eventsData !== 'undefined') {
        renderEvents(eventsData);
    } else {
        console.error("Le fichier data/events.js n'est pas chargé correctement.");
    }

    function renderEvents(events) {
        eventsContainer.innerHTML = '';
        
        events.forEach(event => {
            const card = document.createElement('article');
            card.className = 'visual-card'; 
            card.setAttribute('data-aos', 'fade-up');
            
            card.innerHTML = `
                <img src="${event.image}" alt="${event.title}" class="card-image">
                <div class="card-content">
                    <span class="card-meta">${event.date}</span>
                    <h3>${event.title}</h3>
                    <p>${event.summary}</p>
                    <button class="card-btn" data-id="${event.id}">En savoir plus</button>
                </div>
            `;
            
            const btn = card.querySelector('.card-btn');
            btn.addEventListener('click', () => openModal(event));
            
            eventsContainer.appendChild(card);
        });
    }

    function openModal(event) {
        modalImg.src = event.image;
        modalDate.textContent = event.date + ' • ' + event.category;
        modalTitle.textContent = event.title;
        
        // On injecte le texte avec la conversion des liens
        modalDesc.innerHTML = autoLink(event.description);
        
        if(event.link && event.link !== "#") {
            modalLink.style.display = 'inline-block';
            modalLink.href = event.link;
            modalLink.textContent = "Je m'inscris"; // Texte du bouton
        } else {
            modalLink.style.display = 'none';
        }

        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }

    closeModalBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
    });
});