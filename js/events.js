document.addEventListener('DOMContentLoaded', () => {
    const eventsContainer = document.getElementById('events-container');
    
    // --- PARTIE MODALE (Code existant conservé) ---
    const modal = document.getElementById('event-modal');
    const closeModalBtn = document.querySelector('.close-modal');
    const modalImg = document.getElementById('modal-img');
    const modalDate = document.getElementById('modal-date');
    const modalTitle = document.getElementById('modal-title');
    const modalRegisterBtn = document.getElementById('modal-register-btn');
    const modalDesc = document.getElementById('modal-desc');

    // Fonction pour rendre les liens cliquables
    function autoLink(text) {
        const escapeHtml = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        const escaped = escapeHtml(String(text || ''));
        const urlPattern = /(\b(?:https?:\/\/|ftp:\/\/|file:\/\/)[-A-Za-z0-9+&@#\/%?=~_|!:,.;]*[-A-Za-z0-9+&@#\/%=~_|])/gi;
        const emailPattern = /([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9._-]+)/gi;
        return escaped
            .replace(urlPattern, '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>')
            .replace(emailPattern, '<a href="mailto:$1">$1</a>');
    }

    // --- NOUVEAU : CHARGEMENT DEPUIS LA BASE DE DONNÉES ---
    fetch('api/get-events.php')
        .then(response => {
            if (!response.ok) { throw new Error('Erreur réseau'); }
            return response.json();
        })
        .then(data => {
            // C'est ici qu'on fait la "traduction" SQL -> JS
            const formattedEvents = data.map(event => ({
                id: event.id,
                title: event.title,
                date: event.date,
                image: event.image_path,
                document: event.document_path,
                summary: event.summary,
                description: event.description,
                form_config: event.form_config,
            }));

            renderEvents(formattedEvents);
        })
        .catch(error => {
            console.error('Erreur:', error);
            eventsContainer.innerHTML = '<p style="text-align:center">Impossible de charger les événements pour le moment.</p>';
        });

    function renderEvents(events) {
        eventsContainer.innerHTML = '';
        events.forEach(event => {
            const card = document.createElement('article');
            card.className = 'visual-card'; 
            card.setAttribute('data-aos', 'fade-up');
            const eventImage = event.image ? event.image : 'assets/images/default-event.avif';

            card.innerHTML = `
                <img src="${eventImage}" alt="${event.title}" class="card-image">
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
        if (event.image) {
            modalImg.src = event.image;
            modalImg.style.display = 'block'; // On affiche l'image
        } else {
            modalImg.style.display = 'none';  // On cache l'image si elle n'existe pas
        }
        modalDate.textContent = event.date;
        modalTitle.textContent = event.title;
        modalDesc.innerHTML = autoLink(event.description);

        modalRegisterBtn.innerHTML = ''; // On vide le conteneur de boutons

        // 1. Bouton Brochure (si présent)
        if (event.document) {
            const docLink = document.createElement('a');
            docLink.href = event.document;
            docLink.target = '_blank';
            docLink.className = 'btn-ghost';
            docLink.textContent = 'Brochure';
            docLink.style.marginTop = '1.5rem';
            docLink.style.marginRight = '10px'; // Espace avec le bouton suivant
            modalRegisterBtn.appendChild(docLink);
        }

        if (event.form_config) {
            const formButton = document.createElement('button');
            formButton.className = 'btn-ghost';
            formButton.textContent = 'S\'inscrire';
            formButton.style.marginTop = '1.5rem';
            formButton.addEventListener('click', () => {
                window.location.href = `registration.php?id=${event.id}`;
            });
            modalRegisterBtn.appendChild(formButton);
        }

        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }

    if(closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if(modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });
});