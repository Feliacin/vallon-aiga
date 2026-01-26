// 0. GESTION DES TOASTS DE NOTIFICATION

function showToast(message, type = 'success') {
    // Créer la structure du toast
    const toast = document.createElement('div');
    toast.className = `toast-success ${type === 'error' ? 'toast-error' : ''}`;
    
    // Icône basée sur le type
    const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    // Contenu du toast
    toast.innerHTML = `
        <div class="toast-content">
            <i class="fas ${iconClass} toast-icon"></i>
            <div class="toast-body">${message}</div>
        </div>
    `;
    
    // Ajouter au DOM
    document.body.appendChild(toast);
    
    // Déclencher l'animation d'entrée
    setTimeout(() => {
        toast.style.animation = 'slideIn 0.5s ease-out';
    }, 10);
    
    // Disparition après 4 secondes
    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 500);
    }, 4000);
}

// 0. SUPPRESSION D'INSCRIPTIONS VIA AJAX

function deleteInscription(button, inscriptionId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette inscription ? Cette action est irréversible.')) {
        return;
    }
    
    fetch(`actions.php?delete_inscription=${inscriptionId}`, {
        method: 'GET'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Trouver et supprimer la ligne du tableau
            const row = button.closest('tr');
            if (row) {
                row.style.transition = 'opacity 0.3s ease';
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300);
            }
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression');
    });
}

// 1. GESTION DE L'AFFICHAGE (Show/Hide)

function toggleEditor(isChecked) {
    const wrapper = document.getElementById('form-editor-wrapper');
    // On retire la gestion de 'form-disabled-msg' car on l'a supprimé du HTML pour épurer
    
    if (isChecked) {
        // Ajoute la classe pour déclencher l'animation CSS
        wrapper.classList.add('open');
        // Optionnel : Scroller légèrement vers le bas si nécessaire
    } else {
        wrapper.classList.remove('open');
    }
}

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', () => {
    const checkbox = document.getElementById('toggleFormBuilder');
    if(checkbox) toggleEditor(checkbox.checked);
    
    // Afficher le toast de notification s'il existe
    const notificationToast = document.getElementById('notification-toast');
    if (notificationToast) {
        const message = notificationToast.getAttribute('data-message');
        const type = notificationToast.getAttribute('data-type');
        if (message) {
            showToast(message, type);
        }
    }
});


// 2. MOTEUR DU FORM BUILDER
// Initialisation avec les champs de contact par défaut
let config = [
    { label: "Contact", type: "header", required: false },
    { label: "Prénom", type: "open", required: true },
    { label: "Nom", type: "open", required: true },
    { label: "E-mail", type: "open", required: true },
    { label: "Téléphone", type: "open", required: true }
];
    
// 2. Récupération des données existantes
const rawData = (typeof SERVER_EVENT_CONFIG !== 'undefined') ? SERVER_EVENT_CONFIG : '';

try {
    if (rawData && rawData !== 'null' && rawData.trim() !== '') {
        const parsed = JSON.parse(rawData);
        if (parsed) {
            config = parsed;
        }
    }
} catch(e) {
    console.error("Erreur de parsing config:", e);
}

function renderAll() {
    const container = document.getElementById('fields-container');
    if (!container) return;
    container.innerHTML = '';

    config.forEach((field, index) => {
        const row = document.createElement('div');
        row.className = `field-row type-${field.type}`;
        row.dataset.index = index; // Stocker l'index pour savoir quoi déplacer

        // Événements pour le Drag & Drop
        row.ondragover = (e) => e.preventDefault(); // Autorise le dépôt
        row.ondrop = (e) => {
            e.preventDefault();
            const oldIndex = e.dataTransfer.getData('text/plain');
            const newIndex = index;
            handleDrop(parseInt(oldIndex), newIndex);
        };
        
        const isOptionsType = (field.type === 'radio' || field.type === 'checkbox');
        const isHeader = field.type === 'header';

        row.innerHTML = `
            <div class="drag-handle" draggable="true" title="Déplacer" style="cursor: grab;">☰</div>
            <div class="type-indicator">
                <span>${getName(field.type)}</span>
            </div>

            <div style="flex: 2; display: flex; align-items: center; gap: 10px;">
                <input type="text" 
                       style="width: 100%;"
                       value="${field.label}" 
                       oninput="updateData(${index}, 'label', this.value)" 
                       placeholder="${getPlaceholder(field.type)}">
            </div>

            ${isOptionsType ? `
                <div style="flex: 1.5;">
                    <input type="text" 
                           style="font-size: 0.8rem; color: #64748b; font-style: italic;"
                           value="${field.options || ''}" 
                           oninput="updateData(${index}, 'options', this.value)"
                           placeholder="Options: Oui, Non...">
                </div>
            ` : ''}

            ${!isHeader && field.type !== 'info' ? `
                <div style="width: 40px; text-align: center;">
                    <button type="button" 
                            class="btn-minimal-req ${field.required ? 'is-active' : ''}" 
                            onclick="toggleRequired(${index}, this)" 
                            title="Rendre obligatoire">
                        <i class="fas fa-asterisk"></i>
                    </button>
                </div>
            ` : '<div style="width: 40px;"></div>'}

                        <div class="row-actions">
                            <button type="button" class="btn-icon-sm delete" onclick="removeField(${index})" title="Supprimer"><i class="fas fa-times"></i></button>
                        </div>
        `;
        container.appendChild(row);

        const handle = row.querySelector('.drag-handle');

        handle.addEventListener('dragstart', (e) => {
        e.dataTransfer.setData('text/plain', index);

        // Image de drag = la ligne entière (au lieu du handle)
        const r = row.getBoundingClientRect();
        const x = e.clientX - r.left;
        const y = e.clientY - r.top;
        e.dataTransfer.setDragImage(row, x, y);

        e.stopPropagation();
        });
    });
  
updateHiddenInput();
}

// Helpers pour le rendu
function handleDrop(oldIndex, newIndex) {
    if (oldIndex === newIndex) return;
    
    // On extrait l'élément déplacé
    const movedItem = config.splice(oldIndex, 1)[0];
    // On l'insère à sa nouvelle position
    config.splice(newIndex, 0, movedItem);
    
    renderAll();
}

function getName(type) {
    const labels = {
        'header': 'Section',
        'info': 'Note',
        'open': 'Question',
        'radio': 'Unique',
        'checkbox': 'Multi'
    };
    return labels[type] || type;
}

function getPlaceholder(type) {
    if (type === 'header') return "Titre de la section...";
    if (type === 'info') return "Texte informatif ou consigne...";
    return "Votre question...";
}

    // --- ACTIONS DONNÉES ---

function updateData(index, key, value) {
    config[index][key] = value;
    updateHiddenInput();
}

function toggleRequired(index, btn) {
    config[index].required = !config[index].required;
    updateHiddenInput();
    if (btn) btn.classList.toggle('is-active', config[index].required);
}

function addField(type) {
    config.push({ label: "", type: type, required: false, options: "" });
    renderAll();
}

function removeField(index) {
    if(confirm('Supprimer cet élément ?')) {
        config.splice(index, 1);
        renderAll();
    }
}

function updateHiddenInput() {
    const input = document.getElementById('form_config_input');
    if(input) input.value = JSON.stringify(config);
}

// Lancement initial
renderAll();