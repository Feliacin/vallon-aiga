<?php
session_start();
require '../api/db.php';

// Récupération de la liste avec le nombre d'inscrits
$events = $pdo->query("SELECT e.*, COUNT(i.id) as nb_inscrits 
    FROM evenements e 
    LEFT JOIN inscriptions i ON e.id = i.event_id 
    GROUP BY e.id 
    ORDER BY e.id DESC
")->fetchAll();

// Récupérer le dernier email de notification utilisé pour pré-remplir
$lastAdminEmail = '';
$stmt = $pdo->prepare("SELECT admin_email FROM evenements WHERE admin_email IS NOT NULL ORDER BY id DESC LIMIT 1");
$stmt->execute();
$lastEmail = $stmt->fetch();
if ($lastEmail && !empty($lastEmail['admin_email'])) {
    $lastAdminEmail = $lastEmail['admin_email'];
}

// Préparation Mode Édition (Pré-remplissage du formulaire)
$editMode = false;
$currentEvent = [];

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    $currentEvent = $stmt->fetch();
    if ($currentEvent) {
        $editMode = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration</title>
    
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header class="admin-header">
        <div class="container">
            <img src="../assets/images/logo.avif" alt="Logo du Vallon d'Aïga">
            <div class="nav-container">
                <h2>Administration</h2>
                <nav>
                    <ul>
                        <li><a href="../accueil">Accueil</a></li>
                        <li><a href="../services">Nos services</a></li>
                        <li><a href="../ethique">Notre éthique</a></li>
                        <li><a href="../alentours">Autour du centre</a></li>
                        <li><a href="../evenements">Événements</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div class="admin-container">
        
        <?php if (isset($_GET['msg'])): 
            $msgRaw = $_GET['msg'];
            if ($msgRaw == 'deleted') { 
                $msgType = 'success'; 
                $msgClean = "Événement supprimé"; 
            } else {
                $parts = explode('|', $msgRaw);
                $msgType = (isset($parts[0]) && $parts[0] == 'success') ? 'success' : 'error';
                $msgClean = $parts[1] ?? $msgRaw;
            }
        ?>
            <div id="notification-toast" data-type="<?= $msgType ?>" data-message="<?= htmlspecialchars($msgClean) ?>"></div>
        <?php endif; ?>

        <div class="admin-card" id="formulaire">
            <div class="card-header">
                <i class="fas <?= $editMode ? 'fa-edit' : 'fa-pen-nib' ?>" style="color:var(--color-brand)"></i>
                <h2><?= $editMode ? 'Modifier l\'événement' : 'Ajouter un nouvel événement' ?></h2>
                <?php if($editMode): ?>
                    <a href="index.php" style="margin-left:auto; font-size:0.9rem; color:var(--text-muted);">Annuler l'édition</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <form action="actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="event_id" value="<?= $editMode ? $currentEvent['id'] : '' ?>">
                    <input type="hidden" name="current_image" value="<?= $editMode ? $currentEvent['image_path'] : '' ?>">
                    
                    <div class="form-grid">
                        <div class="full-width">
                            <label>Titre de l'événement</label>
                            <input type="text" name="title" required value="<?= $editMode ? htmlspecialchars($currentEvent['title']) : '' ?>">
                       </div>
                        
                        <div>
                            <label>Date de début</label>
                            <input type="date" name="start_date" required value="<?= $editMode ? $currentEvent['start_date'] : '' ?>">
                        </div>

                        <div>
                            <label>Date de fin</label>
                            <input type="date" name="end_date" required value="<?= $editMode ? $currentEvent['end_date'] : '' ?>">
                        </div>

                        <div class="full-width">
                            <label>Image de couverture</label>
                            <input type="file" name="image_file" accept="image/*">
                            
                            <?php if ($editMode && !empty($currentEvent['image_path'])): ?>
                                <small style="color:var(--text-muted);">Image actuelle :</small>
                                <img src="../<?= htmlspecialchars($currentEvent['image_path']) ?>" class="current-img-preview" alt="Image actuelle">
                            <?php endif; ?>
                        </div>

                        <input type="hidden" name="current_document" value="<?= $editMode ? $currentEvent['document_path'] : '' ?>">

                        <div class="full-width">
                            <label>Brochure</label>
                            <input type="file" name="document_file" accept=".pdf,.jpg,.jpeg,.png">
                            
                            <?php if ($editMode && !empty($currentEvent['document_path'])): ?>
                                <input type="hidden" name="existing_doc" value="<?= htmlspecialchars($currentEvent['document_path']) ?>">
                                
                                <div class="file-preview">
                                    <a href="../<?= $currentEvent['document_path'] ?>" target="_blank" class="current-file-badge">
                                        <i class="fas fa-file-pdf"></i>
                                        Voir la brochure actuelle
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="full-width">
                            <label>Accroche</label>
                            <input type="text" name="summary" value="<?= $editMode ? htmlspecialchars($currentEvent['summary']) : '' ?>">
                        </div>

                        <div class="full-width">
                            <label>Description</label>
                            <textarea name="description" rows="5"><?= $editMode ? htmlspecialchars($currentEvent['description']) : '' ?></textarea>
                        </div>
                        
                    </div>

                    <div class="admin-card form-builder-card" style="margin-top: 25px;">
                        
                        <div class="card-header toggle-header">
                            <div class="header-text">
                                <div class="icon-form">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <div>
                                    <h3>Formulaire de réservation</h3>
                                </div>
                            </div>

                            <label class="switch">
                                <input type="checkbox" 
                                    id="toggleFormBuilder" 
                                    name="has_form" 
                                    value="1" 
                                    <?= !empty($currentEvent['form_config']) ? 'checked' : '' ?>
                                    onchange="toggleEditor(this.checked)">
                                <span class="slider round"></span>
                            </label>
                        </div>

                        <div id="form-editor-wrapper" class="anim-panel">
                            <div class="card-body builder-content">
                                
                                <div id="fields-container" class="fields-list"></div>

                                <div class="builder-toolbar">
                                    <span class="toolbar-label">Ajouter un élément :</span>
                                    <div class="btns-group">
                                        <button type="button" class="btn-tool" onclick="addField('header')">
                                            <i class="fas fa-heading"></i> Section
                                        </button>
                                        <button type="button" class="btn-tool" onclick="addField('open')">
                                            <i class="fas fa-comments"></i> Question
                                        </button>
                                        <button type="button" class="btn-tool" onclick="addField('radio')">
                                            <i class="fas fa-dot-circle"></i> Choix unique
                                        </button>
                                        <button type="button" class="btn-tool" onclick="addField('checkbox')">
                                            <i class="fas fa-check-square"></i> Choix multiples
                                        </button>
                                        <button type="button" class="btn-tool" onclick="addField('info')">
                                            <i class="fas fa-info-circle"></i> Note
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="form_config" id="form_config_input">
                    </div>


                    <div class="form-actions-bar">
                        <div id="notification-section" class="notification-row" style="display: <?= !empty($currentEvent['form_config']) ? 'flex' : 'none' ?>; align-items: center; gap: 15px;">
                            
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <label class="switch">
                                    <input type="checkbox" 
                                        id="admin_email_checkbox" 
                                        <?= ($editMode && !empty($currentEvent['admin_email'])) ? 'checked' : '' ?>
                                        onchange="toggleNotificationEmail()">
                                    <span class="slider round"></span>
                                </label>
                                
                                <label for="admin_email_checkbox" style="cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 500; color: var(--text-main);">
                                    <i class="fas fa-bell" style="color: var(--color-brand);"></i>
                                    <span>Notifier</span>
                                </label>
                            </div>

                            <input type="email" 
                                name="admin_email" 
                                placeholder="votre@email.com"
                                value="<?= $editMode ? htmlspecialchars($currentEvent['admin_email'] ?? '') : htmlspecialchars($lastAdminEmail) ?>"
                                id="admin_email_input"
                                style="display: <?= ($editMode && !empty($currentEvent['admin_email'])) ? 'block' : 'none' ?>; width: 250px; padding: 8px 12px; border-radius: var(--radius-sm); border: 1px solid #dcdcdc;">
                        </div>
                        
                        <div>
                            <button type="submit" name="submit_action" value="draft" class="btn-ghost">
                                <i class="fas fa-save"></i> Sauvegarder en brouillon
                            </button>
                            <button type="submit" name="submit_action" value="publish" class="btn-ghost inverted">
                                <i class="fas fa-paper-plane"></i> Publier
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <div class="admin-card">
            <div class="card-header">
                <i class="fas fa-stream" style="color:var(--color-brand)"></i>
                <h2>Événements programmés (<?= count($events) ?>)</h2>
            </div>
            
            <div style="overflow-x: auto;"> 
                <table>
                    <tbody>
                        <?php foreach ($events as $event): 
                            $hasForm = !empty($event['form_config']);
                        ?>
                        <tr class="event-main-row <?= $hasForm ? 'is-clickable' : '' ?>" <?= $hasForm ? 'onclick="toggleInscriptions('.$event['id'].')"' : '' ?>>
                            <td>
                                <div class="thumbnail-wrapper">
                                    <?php if (!empty($event['image_path'])): ?>
                                        <img src="../<?= htmlspecialchars($event['image_path']) ?>" class="thumbnail" alt="Aperçu">
                                    <?php else: ?>
                                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#ccc;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if($hasForm): ?>
                                    <div class="registrations-count">
                                        <i class="fas fa-users"></i> <?= $event['nb_inscrits'] ?> <?= $event['nb_inscrits'] <= 1 ? 'inscrit' : 'inscrits' ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="event-meta">
                                    <span class="event-title"><?= htmlspecialchars($event['title']) ?></span>
                                    <div>
                                        <span class="event-date">
                                            <i class="far fa-calendar-alt"></i>
                                            <?= htmlspecialchars(formatDateRange($event['start_date'])) ?>
                                        </span>
                                    </div>
                                    <?php if (!empty($event['summary'])): ?>
                                        <span class="event-desc"><?= htmlspecialchars($event['summary']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge status-<?= $event['status'] ?? 'publie' ?>">
                                    <?= $event['status'] ?? 'publie' ?>
                                </span>
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <?php if ($hasForm): ?>
                                    <a href="../registration.php?id=<?= $event['id'] ?>" target="_blank" class="btn-action" 
                                    title="Voir le formulaire" onclick="event.stopPropagation();"> 
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <a href="?edit=<?= $event['id'] ?>#formulaire" class="btn-action" 
                                    onclick="event.stopPropagation();">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="actions.php?delete=<?= $event['id'] ?>" class="btn-action btn-delete" 
                                    onclick="event.stopPropagation(); return confirm('Supprimer définitivement ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <?php if ($hasForm): ?>
                            <tr id="details-<?= $event['id'] ?>" class="details-row">
                                <td colspan="4" style="padding: 0; border:none;">
                                    <div class="details-wrapper" id="content-<?= $event['id'] ?>">
                                        </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php endforeach; ?>
                        
                        <?php if (empty($events)): ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding: 60px 20px; color:var(--text-muted);">
                                    <i class="fas fa-wind" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i><br>
                                    C'est calme par ici... Ajoutez votre premier événement !
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <script>
        const SERVER_EVENT_CONFIG = <?= json_encode($currentEvent['form_config'] ?? '') ?>;

        // Gérer la visibilité de la section notifications
        const notifyCheckbox = document.getElementById('admin_email_checkbox');
        const notificationSection = document.getElementById('notification-section');
        const emailInput = document.getElementById('admin_email_input');
        const toggleFormBuilder = document.getElementById('toggleFormBuilder');

        function toggleNotificationEmail() {
            if (notifyCheckbox.checked) {
                emailInput.style.display = 'block';
                emailInput.focus();
            } else {
                emailInput.style.display = 'none';
                emailInput.value = '';
            }
        }

        if (notifyCheckbox && notificationSection) {
            // Ajuster l'affichage des notifications selon le formulaire
            function updateNotificationSection() {
                if (toggleFormBuilder.checked) {
                    notificationSection.style.display = 'flex';
                } else {
                    notificationSection.style.display = 'none';
                    notifyCheckbox.checked = false;
                    emailInput.style.display = 'none';
                    emailInput.value = '';
                }
            }

            // Écoute du toggle du formulaire
            toggleFormBuilder.addEventListener('change', updateNotificationSection);
        }
    </script>
    <script src="../js/admin.js"></script>

    <script>
    function toggleInscriptions(eventId) {
        const wrapper = document.getElementById('content-' + eventId);
        const isOpen = wrapper.classList.contains('is-open');

        // Fermer les autres lignes ouvertes (optionnel mais propre)
        document.querySelectorAll('.details-wrapper.is-open').forEach(el => {
            if(el.id !== 'content-' + eventId) el.classList.remove('is-open');
        });

        if (!isOpen) {
            // Charger si vide
            if (wrapper.innerHTML.trim() === "") {
                wrapper.innerHTML = "<div class='details-container' style='padding:20px;'><i class='fas fa-spinner fa-spin'></i> Chargement...</div>";
                fetch(`get-registrations.php?event_id=${eventId}`)
                    .then(r => r.text())
                    .then(html => {
                        wrapper.innerHTML = html;
                        wrapper.classList.add('is-open');
                    });
            } else {
                wrapper.classList.add('is-open');
            }
        } else {
            wrapper.classList.remove('is-open');
        }
    }
</script>
</body>
</html>