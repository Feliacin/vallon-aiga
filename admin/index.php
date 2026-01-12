<?php
session_start();
require '../api/db.php';

$message = "";
$editMode = false;
$currentEvent = [];

// Ajout d'un événement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isUpdate = !empty($_POST['event_id']);
    $status = $_POST['submit_action'] === 'draft' ? 'brouillon' : 'publie';
    $imagePath = $_POST['current_image'] ?? ''; // On garde l'ancienne image par défaut
    
    // 1. Upload de l'image
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $newName = uniqid('evt_') . '.' . $ext;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], '../assets/uploads/' . $newName)) {
            if (!empty($imagePath) && file_exists('../' . $imagePath)) {
                unlink('../' . $imagePath);
            }
            $imagePath = 'assets/uploads/' . $newName;
        }
    }

    try {
        if ($isUpdate) {
            // --- MODE UPDATE ---
            $sql = "UPDATE evenements SET title=?, start_date=?, end_date=?, image_path=?, summary=?, description=?, status=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $_POST['title'], $_POST['start_date'], $_POST['end_date'] ?: $_POST['start_date'], 
                $imagePath, $_POST['summary'], $_POST['description'], $status, $_POST['event_id']
            ]);
            $message = "success|Événement mis à jour !";
        } else {
            // --- MODE INSERT ---
            $sql = "INSERT INTO evenements (title, start_date, end_date, image_path, summary, description, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $_POST['title'], $_POST['start_date'], $_POST['end_date'] ?: $_POST['start_date'], 
                $imagePath, $_POST['summary'], $_POST['description'], $status
            ]);
            $message = "success|Événement créé avec succès !";
        }
    } catch (Exception $e) {
        $message = "error|Erreur : " . $e->getMessage();
    }
}

// --- 3. PRÉPARATION DU MODE ÉDITION ---
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    $currentEvent = $stmt->fetch();
    if ($currentEvent) {
        $editMode = true;
    }
}

// Suppression
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // a. On récupère le chemin de l'image AVANT de supprimer
    $stmt = $pdo->prepare("SELECT image_path FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    $eventToDelete = $stmt->fetch();
    
    // b. Si une image existe et que le fichier est là, on le supprime du serveur
    if ($eventToDelete && !empty($eventToDelete['image_path'])) {
        $fullPath = '../' . $eventToDelete['image_path'];
        if (file_exists($fullPath)) {
            unlink($fullPath); // Suppression physique
        }
    }

    // c. Suppression en base
    $pdo->prepare("DELETE FROM evenements WHERE id = ?")->execute([$id]);
    header("Location: index.php?msg=deleted");
    exit;
}

// Récupération de la liste
$events = $pdo->query("SELECT * FROM evenements ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Vallon d'Aïga</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ephesis&family=Quattrocento:wght@400;700&family=Sora:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    
    <style>
        /* --- HEADER --- */
        .admin-navbar {
            background-color: var(--bg-card);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 0 2rem;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }

        .brand {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-brand);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .badge-admin {
            font-family: var(--font-body);
            background-color: var(--color-surface-soft);
            color: var(--color-brand-dark);
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        /* --- LAYOUT --- */
        .admin-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* --- ALERTES --- */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: var(--radius-sm);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.4s ease-out;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .alert.success { 
            background-color: #dcfce7; 
            color: #14532d; 
            border-left: 4px solid #16a34a;
        }
        .alert.error { 
            background-color: #fee2e2; 
            color: #7f1d1d; 
            border-left: 4px solid #dc2626;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- CARTES --- */
        .admin-card {
            background: var(--bg-card);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-card);
            margin-bottom: 3rem;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .card-header {
            padding: 25px 30px;
            background: var(--color-surface-pale);
            border-bottom: 1px solid rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header h2 {
            font-family: var(--font-heading);
            margin: 0;
            font-size: 1.4rem;
            color: var(--color-brand);
            letter-spacing: 0.5px;
        }
        
        .card-body {
            padding: 30px;
        }

        /* --- FORMULAIRE --- */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        
        .full-width { grid-column: 1 / -1; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-main);
            letter-spacing: 0.3px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #dcdcdc; /* Gris doux */
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            font-family: 'Sora', sans-serif;
            box-sizing: border-box;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--color-brand);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(15, 102, 47, 0.1);
        }

        /* Input file stylisé */
        input[type="file"] {
            background: white;
            padding: 10px;
            border: 1px dashed var(--color-brand);
            cursor: pointer;
        }

        /* --- TABLEAU --- */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 18px 24px;
            background-color: var(--color-surface-pale);
            color: var(--color-brand-dark);
            font-family: var(--font-heading); /* Serif pour les entêtes */
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        td {
            padding: 20px 24px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #fcfcfc; }

        .thumbnail-wrapper {
            width: 90px;
            height: 60px;
            border-radius: var(--radius-sm);
            overflow: hidden;
            background: #e0e0e0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-meta {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .event-title { 
            font-family: var(--font-heading);
            font-weight: 700; 
            color: var(--text-main); 
            font-size: 1.1rem; 
        }
        
        .event-date { 
            font-size: 0.85rem; 
            color: var(--color-brand); 
            font-weight: 600; 
            display: flex; 
            align-items: center; 
            gap: 6px;
            background: var(--color-surface-pale);
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            width: fit-content;
        }
        
        .event-desc { 
            font-size: 0.9rem; 
            color: var(--text-muted); 
            font-style: italic;
        }

        .btn-delete {
            color: var(--text-muted);
            background: transparent;
            border: 1px solid #e0e0e0;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-delete:hover {
            color: var(--danger);
            border-color: var(--danger);
            background: #fff5f5;
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-publie { background: #dcfce7; color: #166534; }
        .status-brouillon { background: #fef9c3; color: #854d0e; }
        
        /* Style pour l'image actuelle en mode édition */
        .current-img-preview {
            max-width: 100px;
            border-radius: 8px;
            margin-top: 10px;
            display: block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .admin-navbar { padding: 0 1rem; height: 70px; }
            th, td { padding: 12px 15px; }
            .thumbnail-wrapper { display: none; }
        }
    </style>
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
        
        <?php if ($message || isset($_GET['msg'])): 
            $msgRaw = $_GET['msg'] ?? $message;
            if ($msgRaw == 'deleted') { $msgType = 'success'; $msgClean = "Événement supprimé"; }
            else {
                $msgType = (strpos($msgRaw, 'success') !== false) ? 'success' : 'error';
                $msgClean = explode('|', $msgRaw)[1] ?? $msgRaw;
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
                <form action="index.php" method="POST" enctype="multipart/form-data">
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

                    <div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 1.5rem;">
                        <button type="submit" name="submit_action" value="draft" class="btn-ghost" style="border-style:dashed; margin-top:0;">
                            <i class="fas fa-save"></i> Sauvegarder en brouillon
                        </button>
                        <button type="submit" name="submit_action" value="publish" class="btn-ghost" style="background-color:var(--color-brand); color:white; margin-top:0;">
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
                        <?php foreach ($events as $event): ?>
                        <tr>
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
                            </td>
                            <td>
                                <div class="event-meta">
                                    <span class="event-title"><?= htmlspecialchars($event['title']) ?></span>
                                    
                                    <div>
                                        <span class="event-date">
                                            <i class="far fa-calendar-alt"></i>
                                            <?php 
                                                if (function_exists('formatDateRange')) {
                                                    echo htmlspecialchars(formatDateRange($event['start_date'], $event['end_date']));
                                                } else {
                                                    echo htmlspecialchars($event['start_date']);
                                                }
                                            ?>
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
                                <a href="?edit=<?= $event['id'] ?>#formulaire" class="btn-delete" style="color:var(--color-brand); border-color:var(--color-surface-soft);">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?delete=<?= $event['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer définitivement ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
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

</body>
</html>