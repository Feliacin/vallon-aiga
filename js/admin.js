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
    // 1. GESTION DE L'AFFICHAGE (Show/Hide)


    // Initialisation au chargement de la page
    document.addEventListener('DOMContentLoaded', () => {
        const checkbox = document.getElementById('toggleFormBuilder');
        if(checkbox) toggleEditor(checkbox.checked);
    });


    // 2. MOTEUR DU FORM BUILDER
    let config = { accommodation: [], catering: [] };
    
    // On récupère la variable globale définie dans index.php
    const rawData = (typeof SERVER_EVENT_CONFIG !== 'undefined') ? SERVER_EVENT_CONFIG : '';

    try {
        if (rawData && rawData !== 'null') {
            const parsed = JSON.parse(rawData);
            // Compatibilité ancienne version (si c'était un tableau simple)
            config = Array.isArray(parsed) ? { accommodation: parsed, catering: [] } : parsed;
        }
    } catch(e) {
        console.log("Configuration vide ou invalide, initialisation par défaut.");
    }

    function renderAll() {
        renderSection('accommodation');
        renderSection('catering');
        updateHiddenInput();
    }

    function renderSection(section) {
        const container = document.getElementById(`container-${section}`);
        const emptyMsg = document.getElementById(`empty-${section}`);
        const items = config[section];

        container.innerHTML = '';
        emptyMsg.style.display = items.length === 0 ? 'block' : 'none';

        items.forEach((field, index) => {
            const card = document.createElement('div');
            card.className = 'field-card';
            
            const showOptions = (field.type === 'radio' || field.type === 'checkbox');
            // Placeholder dynamique selon le type
            let placeholder = 'Intitulé de la question (ex: Régime spécial)';
            if (field.type === 'info') placeholder = 'Texte à afficher (ex: Le repas est servi à 20h)';

            card.innerHTML = `
                <div style="display:flex; justify-content:space-between; margin-bottom:15px; align-items:center;">
                    <div class="toggle-wrapper" onclick="toggleRequired('${section}', ${index})">
                        <input type="checkbox" ${field.required ? 'checked' : ''} style="display:none;">
                        <div class="toggle-switch"></div>
                        <span class="toggle-label">${field.required ? 'Obligatoire' : 'Facultatif'}</span>
                    </div>

                    <div class="actions-group">
                        <button type="button" class="btn-icon" onclick="moveField('${section}', ${index}, -1)" title="Monter">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button type="button" class="btn-icon" onclick="moveField('${section}', ${index}, 1)" title="Descendre">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                        <button type="button" class="btn-icon delete" onclick="removeField('${section}', ${index})" title="Supprimer">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <div class="form-row">
                    <div>
                        <input type="text"
                               value="${field.label}" 
                               oninput="updateData('${section}', ${index}, 'label', this.value)" 
                               placeholder="${placeholder}">
                               
                        ${showOptions ? `
                            <div style="margin-top:10px;">
                                <input type="text"
                                    style="background:#fafafa; font-size:0.9em; border:1px dashed #ccc;"
                                    value="${field.options || ''}" 
                                    oninput="updateData('${section}', ${index}, 'options', this.value)"
                                    placeholder="Options séparées par des virgules (ex: Oui, Non, Peut-être)">
                            </div>
                        ` : ''}
                    </div>

                    <div>
                        <select onchange="changeType('${section}', ${index}, this.value)">
                            <option value="open" ${field.type === 'open' ? 'selected' : ''}>✍️ Question ouverte</option>
                            <option value="radio" ${field.type === 'radio' ? 'selected' : ''}>🔘 Choix unique</option>
                            <option value="checkbox" ${field.type === 'checkbox' ? 'selected' : ''}>☑️ Choix multiples</option>
                            <option value="info" ${field.type === 'info' ? 'selected' : ''}>ℹ️ Texte informatif</option>
                        </select>
                    </div>
                </div>
            `;
            container.appendChild(card);
        });
    }

    // --- ACTIONS DONNÉES ---

    function updateData(section, index, key, value) {
        config[section][index][key] = value;
        updateHiddenInput();
    }

    function changeType(section, index, newType) {
        config[section][index].type = newType;
        // Reset options si pas nécessaire
        if (newType === 'open' || newType === 'info') {
            config[section][index].options = "";
        }
        renderAll();
    }

    function toggleRequired(section, index) {
        config[section][index].required = !config[section][index].required;
        renderAll();
    }

    function addField(section) {
        config[section].push({ label: "", type: "open", options: "", required: false });
        renderAll();
    }

    function removeField(section, index) {
        if(confirm('Supprimer ce champ ?')) {
            config[section].splice(index, 1);
            renderAll();
        }
    }

    function moveField(section, index, dir) {
        const newIndex = index + dir;
        if (newIndex >= 0 && newIndex < config[section].length) {
            [config[section][index], config[section][newIndex]] = [config[section][newIndex], config[section][index]];
            renderAll();
        }
    }

    function updateHiddenInput() {
        document.getElementById('form_config_input').value = JSON.stringify(config);
    }

    // Lancement initial
    renderAll();