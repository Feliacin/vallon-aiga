<?php
header('Content-Type: application/json');
require 'db.php'; // Contient maintenant la fonction formatDateRange

try {
    $stmt = $pdo->query("SELECT * FROM evenements ORDER BY start_date DESC");
    $events = $stmt->fetchAll();
    
    // On ajoute le champ 'date' formaté pour chaque événement avant l'envoi
    foreach ($events as &$event) {
        $event['date'] = formatDateRange($event['start_date'], $event['end_date']);
    }
    
    echo json_encode($events);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>