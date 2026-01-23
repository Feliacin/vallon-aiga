<?php
require '../api/db.php';

$event_id = (int)$_GET['event_id'];

// Récupération des inscriptions pour cet événement
$stmt = $pdo->prepare("SELECT * FROM inscriptions WHERE event_id = ? ORDER BY created_at DESC");
$stmt->execute([$event_id]);
$inscriptions = $stmt->fetchAll();

if (empty($inscriptions)) {
    echo "<p style='text-align:center; padding:20px; color:#999;'>Aucune inscription pour le moment.</p>";
    exit;
}

// Récupération dynamique des colonnes depuis le JSON de la première ligne
$first = json_decode($inscriptions[0]['responses'], true);
$columns = array_keys($first);
?>

<div class="details-container">
    <h3 style="margin-bottom:15px; font-size:1rem; color:var(--color-brand);">
        <i class="fas fa-users-cog"></i> Inscriptions enregistrées
    </h3>

    <div class="table-responsive-wrapper">
        <table class="table-inscriptions">
            <thead>
                <tr>
                    <?php foreach($columns as $col): ?>
                        <th><?= htmlspecialchars($col) ?></th>
                    <?php endforeach; ?>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($inscriptions as $ins): 
                    $data = json_decode($ins['responses'], true);
                ?>
                <tr>
                    <?php foreach($columns as $col): ?>
                        <td><?= htmlspecialchars($data[$col] ?? '-') ?></td>
                    <?php endforeach; ?>
                    <td style="color:#888; white-space:nowrap; font-size:0.75rem;">
                        <?= date('d/m/y H:i', strtotime($ins['created_at'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>