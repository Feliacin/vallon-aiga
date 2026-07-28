<?php
session_start(); // On garde la session pour les messages flash (succès/erreur)
require '../api/db.php';

// --- LOGIQUE D'EXPORT CSV ---
if (isset($_GET['export_csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="inscriptions_' . date('Y-m-d_H-i') . '.csv"');
    
    $event_id = (int)$_GET['event_id'];
    $stmt = $pdo->prepare("SELECT * FROM inscriptions WHERE event_id = ? ORDER BY LOWER(responses->>'$.Nom') ASC, created_at DESC");
    $stmt->execute([$event_id]);
    $inscriptions = $stmt->fetchAll();
    
    if (empty($inscriptions)) {
        exit;
    }
    
    // Récupération dynamique des colonnes
    $first = json_decode($inscriptions[0]['responses'], true);
    $columns = array_keys($first);
    
    // En-têtes CSV
    $output = fopen('php://output', 'w');
    fputcsv($output, array_merge($columns, ['Date']), ';');
    
    // Données
    foreach($inscriptions as $ins) {
        $data = json_decode($ins['responses'], true);
        $row = [];
        foreach($columns as $col) {
            $row[] = $data[$col] ?? '-';
        }
        $row[] = date('d/m/Y H:i', strtotime($ins['created_at']));
        fputcsv($output, $row, ';');
    }
    
    fclose($output);
    exit;
}

// --- LOGIQUE DE SUPPRESSION D'INSCRIPTIONS (AJAX) ---
if (isset($_GET['delete_inscription'])) {
    header('Content-Type: application/json');
    
    $inscription_id = (int)$_GET['delete_inscription'];
    
    try {
        $pdo->prepare("DELETE FROM inscriptions WHERE id = ?")->execute([$inscription_id]);
        echo json_encode(['success' => true, 'message' => 'Inscription supprimée']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
    exit;
}

// --- LOGIQUE DE SUPPRESSION (GET) ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // 1. Récupérer l'image pour la supprimer du dossier
    $stmt = $pdo->prepare("SELECT image_path, document_path FROM evenements WHERE id = ?");
    $stmt->execute([$id]);
    $eventToDelete = $stmt->fetch();
    
    if ($eventToDelete) {
        if (!empty($eventToDelete['image_path']) && file_exists('../' . $eventToDelete['image_path'])) unlink('../' . $eventToDelete['image_path']);
        if (!empty($eventToDelete['document_path']) && file_exists('../' . $eventToDelete['document_path'])) unlink('../' . $eventToDelete['document_path']);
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
    $docPath = $_POST['current_document'] ?? '';
    $formConfig = isset($_POST['has_form']) ? ($_POST['form_config'] ?? null) : null;
    $adminEmail = !empty($_POST['admin_email']) ? trim($_POST['admin_email']) : null;
    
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

    // Upload Document
    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['document_file']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'])) {
            $newName = uniqid('doc_') . '.' . $ext;
            if (move_uploaded_file($_FILES['document_file']['tmp_name'], '../assets/uploads/' . $newName)) {
                if (!empty($docPath) && file_exists('../' . $docPath)) unlink('../' . $docPath);
                $docPath = 'assets/uploads/' . $newName;
            }
        }
    }

    try {
        if ($isUpdate) {
            $sql = "UPDATE evenements SET title=?, start_date=?, end_date=?, image_path=?, document_path=?, summary=?, description=?, status=?, form_config=?, admin_email=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST['title'], $_POST['start_date'], $_POST['end_date'] ?: $_POST['start_date'], $imagePath, $docPath,  $_POST['summary'], $_POST['description'], $status, $formConfig, $adminEmail, $_POST['event_id']]);
            $msg = "success|Événement mis à jour";
        } else {
            $sql = "INSERT INTO evenements (title, start_date, end_date, image_path, document_path, summary, description, status, form_config, admin_email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_POST['title'], $_POST['start_date'], $_POST['end_date'] ?: $_POST['start_date'], $imagePath, $docPath, $_POST['summary'], $_POST['description'], $status, $formConfig, $adminEmail]);
            $msg = "success|Événement créé";
        }
    } catch (Exception $e) {
        $msg = "error|Erreur SQL : " . $e->getMessage();
    }

    header("Location: index.php?msg=" . urlencode($msg));
    exit;
}