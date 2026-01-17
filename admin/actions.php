<?php
session_start(); // On garde la session pour les messages flash (succès/erreur)
require '../api/db.php';

// --- LOGIQUE DE SUPPRESSION (GET) ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // 1. Récupérer l'image pour la supprimer du dossier
    $stmt = $pdo->prepare("SELECT image_path FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    $eventToDelete = $stmt->fetch();
    
    if ($eventToDelete && !empty($eventToDelete['image_path'])) {
        $fullPath = '../' . $eventToDelete['image_path'];
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    // 2. Supprimer de la BDD
    $pdo->prepare("DELETE FROM evenements WHERE id = ?")->execute([$id]);
    
    header("Location: index.php?msg=deleted");
    exit;
}

// --- LOGIQUE D'AJOUT / MODIFICATION (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isUpdate = !empty($_POST['event_id']);
    $status = $_POST['submit_action'] === 'draft' ? 'brouillon' : 'publie';
    $imagePath = $_POST['current_image'] ?? ''; 
    $formConfig = isset($_POST['has_form']) ? ($_POST['form_config'] ?? null) : null;
    
    // Upload Image
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        // Sécurité basique sur l'extension
        if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $newName = uniqid('evt_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], '../assets/uploads/' . $newName)) {
                if (!empty($imagePath) && file_exists('../' . $imagePath)) unlink('../' . $imagePath);
                $imagePath = 'assets/uploads/' . $newName;
            }
        }
    }

    try {
        if ($isUpdate) {
            $sql = "UPDATE evenements SET title=?, start_date=?, end_date=?, image_path=?, summary=?, description=?, status=?, form_config=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST['title'], $_POST['start_date'], $_POST['end_date'] ?: $_POST['start_date'], $imagePath, $_POST['summary'], $_POST['description'], $status, $formConfig, $_POST['event_id']]);
            $msg = "success|Événement mis à jour";
        } else {
            $sql = "INSERT INTO evenements (title, start_date, end_date, image_path, summary, description, status, form_config) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST['title'], $_POST['start_date'], $_POST['end_date'] ?: $_POST['start_date'], $imagePath, $_POST['summary'], $_POST['description'], $status, $formConfig]);
            $msg = "success|Événement créé";
        }
    } catch (Exception $e) {
        $msg = "error|Erreur SQL : " . $e->getMessage();
    }

    header("Location: index.php?msg=" . urlencode($msg));
    exit;
}