<?php
require 'api/db.php'; 

// 1. Récupération de l'événement et sécurisation
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("ID d'événement invalide.");

$stmt = $pdo->prepare("SELECT * FROM evenements WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event || empty($event['form_config'])) {
    die("Événement introuvable ou formulaire non configuré.");
}

$formConfig = json_decode($event['form_config'], true);

// Fonction utilitaire pour deviner le type d'input
function guessInputType($label) {
    $label = mb_strtolower($label);
    if (strpos($label, 'mail') !== false) return 'email';
    if (strpos($label, 'tél') !== false || strpos($label, 'phone') !== false) return 'tel';
    if (strpos($label, 'date') !== false) return 'date';
    return 'text';
}
?>


<?php 
    $pageTitle = "Inscription - {$event['title']}";
    $metaDesc = "Formulaire d'inscription pour l'événement : {$event['title']}";
    $loadAOS = true;
    include 'includes/header.php';
?>

<main>
    <section style="padding-top: 60px; padding-bottom: 20px;">
        <div class="container">
            <div class="text-block intro-fade-in">
                <h1><?= htmlspecialchars($event['title']) ?></h1>
                <?php if (!empty($event['summary'])): ?>
                    <p><?= htmlspecialchars($event['summary']) ?></p>
                <?php endif; ?>
                <div class="separator-horizontal"></div>
            </div>
        </div>
    </section>

    <section>
        <div class="form-container-limit">
            <div style="text-align: center; margin-bottom: 40px;">
                <span class="inscription-badge">Formulaire d'inscription</span>
            </div>
                
            <form action="api/traitement-inscription.php" method="POST">
                <input type="hidden" name="event_id" value="<?= $id ?>">

                <?php foreach ($formConfig as $index => $field): 
                    $fieldId = "field_" . $index;
                    $isRequired = $field['required'] ?? false;
                    $label = htmlspecialchars($field['label']);
                ?>

                    <div class="form-section">
                        <?php switch ($field['type']):
                            
                            case 'header': ?>
                                <div class="section-separator">
                                    <span><?= $label ?></span>
                                </div>
                                <?php break;

                            case 'info': ?>
                                <div class="info-box">
                                    <i class="fas fa-circle-info"></i>
                                    <span><?= $label ?></span>
                                </div>
                                <?php break;

                            case 'open': 
                                $inputType = guessInputType($field['label']);
                                ?>
                                <label class="main-label" for="<?= $fieldId ?>">
                                    <?= $label ?> <?= $isRequired ? '<span class="required-star">*</span>' : '' ?>
                                </label>
                                <input 
                                    type="<?= $inputType ?>" 
                                    id="<?= $fieldId ?>" 
                                    name="<?= $fieldId ?>" 
                                    class="form-control" 
                                    <?= $isRequired ? 'required' : '' ?>
                                >
                                <?php break;

                            case 'radio': ?>
                                <label class="main-label">
                                    <?= $label ?> <?= $isRequired ? '<span class="required-star">*</span>' : '' ?>
                                </label>
                                <div class="options-grid">
                                    <?php foreach (explode(',', $field['options']) as $optIndex => $opt): 
                                        $opt = trim($opt); 
                                        $optionId = $fieldId . '_opt_' . $optIndex; // ID Unique
                                    ?>
                                        <label class="custom-option" for="<?= $optionId ?>">
                                            <input 
                                                class="visually-hidden" 
                                                type="radio" 
                                                id="<?= $optionId ?>"
                                                name="<?= $fieldId ?>" 
                                                value="<?= htmlspecialchars($opt) ?>" 
                                                <?= $isRequired ? 'required' : '' ?>
                                            >
                                            <div class="option-card">
                                                <div class="indicator radio-indicator"></div>
                                                <span><?= htmlspecialchars($opt) ?></span>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <?php break;

                            case 'checkbox': ?>
                                <label class="main-label"><?= $label ?></label>
                                <div class="options-grid">
                                    <?php foreach (explode(',', $field['options']) as $optIndex => $opt): 
                                        $opt = trim($opt);
                                        $optionId = $fieldId . '_opt_' . $optIndex; // ID Unique
                                    ?>
                                        <label class="custom-option" for="<?= $optionId ?>">
                                            <input 
                                                class="visually-hidden" 
                                                type="checkbox" 
                                                id="<?= $optionId ?>"
                                                name="<?= $fieldId ?>[]" 
                                                value="<?= htmlspecialchars($opt) ?>"
                                            >
                                            <div class="option-card">
                                                <div class="indicator"></div>
                                                <span><?= htmlspecialchars($opt) ?></span>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <?php break;
                                
                        endswitch; ?>
                    </div>

                <?php endforeach; ?>

                <button type="submit" class="btn-submit">
                    <span>Valider mon inscription</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>