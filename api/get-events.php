<?php
header('Content-Type: application/json');
require 'db.php'; // Contient maintenant la fonction formatDateRange

try {
    // Uniquement les événements publiés dont la date de fin n'est pas encore passée
    $stmt = $pdo->query("SELECT * FROM evenements 
                     WHERE status = 'publie' 
                     AND end_date >= CURDATE() 
                     ORDER BY start_date ASC");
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