// Éditeur d'articles de l'administration du blog.

const form      = document.getElementById('article-form');
const editor    = document.getElementById('editor');
const status    = document.getElementById('upload-status');
const token     = form.querySelector('[name="jeton"]').value;
const coverIn   = document.getElementById('f-image');
const coverImg  = document.getElementById('cover-preview');
const coverFile = document.getElementById('cover-file');
const coverDel  = document.getElementById('cover-remove');
const attachFile = document.getElementById('attach-file');
const linkButton = document.getElementById('link-button');

// Chaque retour à la ligne crée un vrai paragraphe
document.execCommand('defaultParagraphSeparator', false, 'p');

// ---------- Barre d'outils ----------
document.querySelectorAll('.editor-toolbar button').forEach((button) => {
    // Garde la sélection dans le texte quand on clique sur un bouton
    button.addEventListener('mousedown', (e) => e.preventDefault());

    button.addEventListener('click', () => {
        editor.focus();
        if (button.dataset.cmd) {
            document.execCommand(button.dataset.cmd);
        } else if (button.dataset.block) {
            document.execCommand('formatBlock', false, button.dataset.block);
        } else if (button.dataset.action === 'link') {
            toggleLink();
        } else if (button.dataset.action === 'file') {
            attachFile.click();
        }
    });
});

// ---------- Collage : on ne garde que le texte, sans la mise en forme de Word ou d'un site ----------
editor.addEventListener('paste', (e) => {
    e.preventDefault();
    const text = (e.clipboardData || window.clipboardData).getData('text/plain');
    const escape = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const lines = text.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);

    if (lines.length <= 1) {
        document.execCommand('insertText', false, text.trim());
    } else {
        document.execCommand('insertHTML', false, lines.map((l) => '<p>' + escape(l) + '</p>').join(''));
    }
});

// ---------- Images ----------
// Les photos sont réduites dans le navigateur avant l'envoi (1600 px au plus) :
// une photo de téléphone de 6 Mo devient un fichier de quelques centaines de Ko.
function shrink(file) {
    return new Promise((resolve) => {
        if (!/^image\/(jpeg|png|webp)$/.test(file.type)) return resolve(file); // GIF, AVIF… envoyés tels quels

        const img = new Image();
        img.onload = () => {
            const max = 1600;
            const ratio = Math.min(1, max / Math.max(img.width, img.height));
            if (ratio === 1 && file.size < 500 * 1024) return resolve(file);

            const canvas = document.createElement('canvas');
            canvas.width  = Math.round(img.width * ratio);
            canvas.height = Math.round(img.height * ratio);
            canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);

            const type = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
            canvas.toBlob((blob) => {
                if (!blob || blob.size >= file.size) return resolve(file);
                const ext = type === 'image/png' ? '.png' : '.jpg';
                resolve(new File([blob], file.name.replace(/\.[^.]+$/, '') + ext, { type }));
            }, type, 0.85);
        };
        img.onerror = () => resolve(file);
        img.src = URL.createObjectURL(file);
    });
}

// Envoie un fichier au serveur ; `field` vaut 'image' ou 'document'
async function send(field, file, label) {
    status.textContent = 'Envoi ' + label + '…';
    const fallback = "L'envoi a échoué : le fichier est sans doute trop lourd pour le serveur.";
    try {
        const data = new FormData();
        data.append('jeton', token);
        data.append(field === 'image' ? 'upload' : 'upload_doc', '1');
        data.append(field, file);

        const response = await fetch('admin/actions.php', { method: 'POST', body: data });
        let result;
        try { result = await response.json(); } catch (e) { throw new Error(fallback); }
        if (result.error) throw new Error(result.error);

        status.textContent = '';
        return result;
    } catch (error) {
        status.textContent = '';
        alert(error.message || fallback);
        return null;
    }
}

async function upload(file) {
    const result = await send('image', await shrink(file), "de l'image");
    return result ? result.path : null;
}

// Insère du HTML là où se trouvait le curseur dans le texte
function insertAtCursor(html) {
    editor.focus();
    if (savedRange) {
        const selection = window.getSelection();
        selection.removeAllRanges();
        selection.addRange(savedRange);
    }
    document.execCommand('insertHTML', false, html);
}

const escapeHtml = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

// Adresse d'une vidéo → adresse de son lecteur ('' si rien n'a été saisi, null si non reconnue)
function videoEmbed(url) {
    url = url.trim();
    if (!url) return '';
    let m = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
    if (m) return 'https://www.youtube-nocookie.com/embed/' + m[1];
    m = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
    if (m) return 'https://player.vimeo.com/video/' + m[1];
    return null;
}

// Image de couverture
coverFile.addEventListener('change', async () => {
    if (!coverFile.files[0]) return;
    const path = await upload(coverFile.files[0]);
    coverFile.value = '';
    if (!path) return;
    coverIn.value = path;
    coverImg.src = path;
    coverImg.hidden = false;
    coverDel.hidden = false;
});

coverDel.addEventListener('click', () => {
    coverIn.value = '';
    coverImg.hidden = true;
    coverDel.hidden = true;
});

// Mémorise l'endroit du curseur, pour y insérer images et documents
let savedRange = null;
document.addEventListener('selectionchange', () => {
    const selection = window.getSelection();
    if (selection.rangeCount && editor.contains(selection.anchorNode)) {
        savedRange = selection.getRangeAt(0).cloneRange();
    }
});

// Le trombone : selon le fichier choisi, une image, un bouton de téléchargement ou un lecteur audio
attachFile.addEventListener('change', async () => {
    const file = attachFile.files[0];
    if (!file) return;
    attachFile.value = '';

    if (file.type.startsWith('image/')) {
        const path = await upload(file);
        if (path) insertAtCursor('<img src="' + path + '" alt=""><p><br></p>');
        return;
    }

    const result = await send('document', file, 'du document (' + Math.max(1, Math.round(file.size / 1048576)) + ' Mo)');
    if (!result) return;

    if (result.kind === 'audio') {
        insertAtCursor('<p><audio controls preload="none" src="' + result.path + '"></audio></p><p><br></p>');
    } else {
        // Le bouton porte le nom du fichier ; son texte se corrige ensuite directement dans l'article
        insertAtCursor('<p><a class="doc-link" href="' + result.path + '" target="_blank">' + escapeHtml(result.name) + '</a></p><p><br></p>');
    }
});

// ---------- Liens : un seul bouton pour poser, corriger ou retirer ----------
// Lien dans lequel se trouve le curseur, s'il y en a un
function currentLink() {
    const selection = window.getSelection();
    if (!selection.rangeCount) return null;
    let node = selection.anchorNode;
    if (node && node.nodeType === Node.TEXT_NODE) node = node.parentNode;
    const link = node && node.closest ? node.closest('a') : null;
    return link && editor.contains(link) ? link : null;
}

// Le champ d'adresse s'ouvre sous la barre d'outils (pas de fenêtre du navigateur, qui peut être bloquée)
const linkPanel  = document.getElementById('link-panel');
const linkUrl    = document.getElementById('link-url');
const linkRemove = document.getElementById('link-remove');
let linkTarget = null;   // lien en cours de modification, s'il y en a un
let linkRange  = null;   // sélection au moment où le champ s'est ouvert

function toggleLink() {
    if (!linkPanel.hidden) return closeLink();

    linkTarget = currentLink();
    linkRange  = savedRange ? savedRange.cloneRange() : null;
    const hasWords = linkRange && !linkRange.collapsed;

    linkUrl.value = linkTarget ? linkTarget.getAttribute('href') : '';
    linkUrl.placeholder = linkTarget || hasWords
        ? 'Adresse du lien : https://…'
        : "Adresse d'une vidéo YouTube ou Vimeo, ou d'une page";
    linkRemove.hidden = !linkTarget;
    linkPanel.hidden = false;
    linkUrl.focus();
    linkUrl.select();
}

function closeLink() {
    linkPanel.hidden = true;
    linkTarget = null;
    editor.focus();
}

function restoreRange(range) {
    editor.focus();
    if (!range) return;
    const selection = window.getSelection();
    selection.removeAllRanges();
    selection.addRange(range);
}

function applyLink() {
    let url = linkUrl.value.trim();
    if (!url) return closeLink();
    // « kpsens.com » → « https://kpsens.com »
    if (!/^(https?:|mailto:|tel:|#|\/|assets\/|\.\/|blog\/|(association|activites|realisations|boite-a-outils|mentions|blog)([#?]|$)|[a-z-]+\.php)/i.test(url)) url = 'https://' + url;

    const target = linkTarget, range = linkRange;
    closeLink();

    if (target) {                                   // correction d'un lien existant
        target.setAttribute('href', url);
    } else if (range && !range.collapsed) {         // lien sur les mots sélectionnés
        restoreRange(range);
        document.execCommand('createLink', false, url);
    } else {                                        // rien de sélectionné : vidéo, ou adresse écrite en clair
        restoreRange(range);
        const embed = videoEmbed(url);
        document.execCommand('insertHTML', false, embed
            ? '<iframe src="' + embed + '" allowfullscreen></iframe><p><br></p>'
            : '<a href="' + escapeHtml(url) + '">' + escapeHtml(url) + '</a>');
    }
    dirty = true;
}

function removeLink() {
    const target = linkTarget;
    closeLink();
    if (!target) return;
    const range = document.createRange();
    range.selectNodeContents(target);
    restoreRange(range);
    document.execCommand('unlink');
    dirty = true;
}

document.getElementById('link-apply').addEventListener('click', applyLink);
document.getElementById('link-cancel').addEventListener('click', closeLink);
linkRemove.addEventListener('click', removeLink);
linkUrl.addEventListener('keydown', (e) => {
    if (e.key === 'Enter')  { e.preventDefault(); applyLink(); }   // sans cela, Entrée enverrait tout le formulaire
    if (e.key === 'Escape') { e.preventDefault(); closeLink(); }
});

// Le bouton s'allume quand le curseur est dans un lien
document.addEventListener('selectionchange', () => {
    const inLink = !!currentLink();
    linkButton.classList.toggle('is-active', inLink);
    linkButton.title = inLink ? 'Modifier ou retirer le lien' : 'Lien sur les mots sélectionnés, ou vidéo YouTube / Vimeo';
});

// ---------- Enregistrement ----------
let saving = false;

form.addEventListener('submit', (e) => {
    const hasText = editor.textContent.trim() !== '' || editor.querySelector('img, iframe, audio');
    if (!hasText) {
        e.preventDefault();
        alert("Le texte de l'article est vide.");
        editor.focus();
        return;
    }
    document.getElementById('f-content').value = editor.innerHTML;
    saving = true;
});

// Prévient avant de quitter la page avec un texte non enregistré
let dirty = false;
editor.addEventListener('input', () => { dirty = true; });
form.addEventListener('input', () => { dirty = true; });
window.addEventListener('beforeunload', (e) => {
    if (dirty && !saving) { e.preventDefault(); e.returnValue = ''; }
});
