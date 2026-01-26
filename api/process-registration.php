<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)$_POST['event_id'];

    // 1. Récupérer la config du formulaire et les paramètres de notification
    $stmt = $pdo->prepare("SELECT title, form_config, admin_email FROM evenements WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if (!$event) die("Événement invalide.");

    $formConfig = json_decode($event['form_config'], true);
    $userResponses = [];
    $userEmail = '';

    // 2. Associer les réponses du POST aux labels du JSON
    foreach ($formConfig as $index => $field) {
        if ($field['type'] === 'header' || $field['type'] === 'info') continue;

        $key = "field_" . $index;
        $label = $field['label'];
        $value = isset($_POST[$key]) ? $_POST[$key] : '';

        // Si c'est un tableau (checkboxes), on l'aplatit en chaîne
        if (is_array($value)) {
            $value = implode(', ', $value);
        }

        $userResponses[$label] = $value;

        // On tente de détecter l'email pour l'envoi de confirmation
        if (strtolower($label) === 'email') {
            $userEmail = $value;
        }
    }

    // 3. Sauvegarde en base de données
    $jsonResponses = json_encode($userResponses, JSON_UNESCAPED_UNICODE);
    $ins = $pdo->prepare("INSERT INTO inscriptions (event_id, user_email, responses) VALUES (?, ?, ?)");
    $ins->execute([$event_id, $userEmail, $jsonResponses]);
    $inscriptionId = $pdo->lastInsertId();

    // 4. Envoi de l'email de confirmation
    if (!empty($userEmail)) {
        $subject = "Confirmation d'inscription : " . $event['title'];
        $message = "Bonjour,\n\nMerci pour votre inscription à l'événement : " . $event['title'] . ".\n\nVoici un récapitulatif de vos informations :\n";
        
        foreach ($userResponses as $lbl => $val) {
            $message .= "- $lbl : $val\n";
        }
        
        $message .= "\nÀ bientôt au Vallon d'Aïga !";
        $headers = "From: contact@vallon-daiga.fr\r\nContent-Type: text/plain; charset=UTF-8";

        mail($userEmail, $subject, $message, $headers);
    }

    // 5. Envoi de la notification à l'admin si l'email est renseigné
    if (!empty($event['admin_email'])) {
        $adminEmailAddr = $event['admin_email'];
        $adminSubject = "[Nouvelle inscription] " . $event['title'];
        
        $adminMessage = "Une nouvelle inscription a été reçue pour l'événement : " . $event['title'] . "\n\n";
        $adminMessage .= "Détails :\n";
        $adminMessage .= str_repeat("─", 40) . "\n";
        
        foreach ($userResponses as $label => $value) {
            $adminMessage .= "$label : $value\n";
        }
        
        $adminMessage .= str_repeat("─", 40) . "\n";
        $adminMessage .= "Date : " . date('d/m/Y à H:i') . "\n";
        $adminMessage .= "ID : #" . $inscriptionId;
        
        $adminHeaders = "From: no-reply@vallon-daiga.fr\r\nContent-Type: text/plain; charset=UTF-8";
        
        mail($adminEmailAddr, $adminSubject, $adminMessage, $adminHeaders);
    }

    // 6. Redirection
    header("Location: ../events.php?status=success&type=event", true, 303);
    exit();
}
?>