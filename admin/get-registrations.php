<?php
require '../api/db.php';

$event_id = (int)$_GET['event_id'];

// Récupération des inscriptions
$stmt = $pdo->prepare("SELECT * FROM inscriptions WHERE event_id = ? ORDER BY LOWER(responses->>'$.Nom') ASC, created_at DESC");
$stmt->execute([$event_id]);
$inscriptions = $stmt->fetchAll();

if (empty($inscriptions)) {
    echo "<div style='text-align:center; padding:40px; color:#94a3b8;'>
            <i class='far fa-folder-open' style='font-size:2rem; margin-bottom:10px; opacity:0.5;'></i><br>
            Aucune inscription pour le moment.
          </div>";
    exit;
}

// Récupération dynamique des colonnes
$first = json_decode($inscriptions[0]['responses'], true);
$columns = array_keys($first);
?>

<div class="details-container" style="position: relative;">
    <a href="actions.php?export_csv=1&event_id=<?= $event_id ?>" class="btn-export-csv" title="Exporter en CSV">
        <i class="fas fa-download"></i>
    </a>
    <div class="table-responsive-wrapper">
        <table class="table-inscriptions">
            <thead>
                <tr>
                    <?php foreach($columns as $col): ?>
                        <th><?= htmlspecialchars($col) ?></th>
                    <?php endforeach; ?>
                    <th>Date</th>
                    <th style="text-align:center;"></th>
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
                    
                    <td class="col-date">
                        <?= date('d/m H:i', strtotime($ins['created_at'])) ?>
                    </td>
                    
                    <td class="col-action">
                        <button type="button" class="btn-icon-sm delete" data-inscription-id="<?= $ins['id'] ?>"
                           onclick="deleteInscription(this, <?= $ins['id'] ?>)" title="Supprimer">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>