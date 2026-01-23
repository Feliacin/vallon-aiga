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
    <link href="https://fonts.googleapis.com/css2?family=Ephesis&family=Quattrocento:wght@400;700&family=Sora:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <nav class="admin-navbar">
        <div class="brand">
            <i class="fas fa-seedling"></i> 
            Vallon d'Aïga 
            <span class="badge-admin">Admin</span>
        </div>
        <div class="nav-actions">
            <a href="../index.html" class="simple-link">
                <span>Retour au site </span>
            </a>
        </div>
    </nav>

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
            <div class="alert <?= $msgType ?>">
                <i class="fas <?= $msgType == 'success' ? 'fa-check' : 'fa-times' ?>"></i>
                <div><?= htmlspecialchars($msgClean) ?></div>
            </div>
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
                            <input type="file" name="image_file" accept="image/*" <?= $editMode ? '' : 'required' ?>>
                            
                            <?php if ($editMode && !empty($currentEvent['image_path'])): ?>
                                <small style="color:var(--text-muted);">Image actuelle :</small>
                                <img src="../<?= htmlspecialchars($currentEvent['image_path']) ?>" class="current-img-preview" alt="Image actuelle">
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
                                <div class="icon-circle">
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


                    <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 2rem; padding-top: 20px; border-top: 1px solid #eee;">
                        <button type="submit" name="submit_action" value="draft" class="btn-ghost" style="border:1px dashed #ccc;">
                            <i class="fas fa-save"></i> Sauvegarder en brouillon
                        </button>
                        <button type="submit" name="submit_action" value="publish" class="btn-ghost" style="background-color:var(--color-brand); color:white; box-shadow: 0 4px 14px rgba(15, 102, 47, 0.3);">
                            <i class="fas fa-paper-plane"></i> <?= $editMode ? 'Mettre à jour' : 'Publier' ?>
                        </button>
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
                                        <i class="fas fa-users"></i> <?= $event['nb_inscrits'] ?> inscrit(s)
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="event-meta">
                                    <span class="event-title"><?= htmlspecialchars($event['title']) ?></span>
                                    <div>
                                        <span class="event-date">
                                            <i class="far fa-calendar-alt"></i>
                                            <?= htmlspecialchars($event['start_date']) ?>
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
                                    <a href="../inscription.php?id=<?= $event['id'] ?>" target="_blank" class="btn-delete" 
                                    style="color:var(--text-muted); border-color:#e0e0e0;" title="Voir le formulaire"
                                    onclick="event.stopPropagation();"> <i class="fas fa-external-link-alt"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <a href="?edit=<?= $event['id'] ?>#formulaire" class="btn-delete" 
                                    style="color:var(--color-brand); border-color:var(--color-surface-soft);"
                                    onclick="event.stopPropagation();">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="actions.php?delete=<?= $event['id'] ?>" class="btn-delete" 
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
                fetch(`get_inscriptions.php?event_id=${eventId}`)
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